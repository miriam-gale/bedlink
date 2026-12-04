<?php
// api/shift.php (James)
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/state.php';

requireRole(['ward_nurse']);
checkCsrf();

$in = jsonInput();
$hid = (int)$_SESSION['hospital_id'];
$userId = (int)$_SESSION['user_id'];
$beds = array_values(array_filter($in['beds'] ?? [], fn($b) => isset($b['bed_id'], $b['status'])));
$equipment = $in['equipment'] ?? [];   // [{item:'ct_scan', working:0}]
$specialists = $in['specialists'] ?? []; // [{type:'surgeon', on_duty:1}]

$okItems = ['ct_scan', 'xray', 'ventilator', 'theatre', 'oxygen_plant'];
$okTypes = ['surgeon', 'obstetrician', 'anaesthetist', 'paediatrician'];

// 1. Every bed sent must be in MY hospital: one query, otherwise 403 and nothing is saved
if ($beds) {
    $ids = array_map(fn($b) => (int)$b['bed_id'], $beds);
    $q = $pdo->prepare("SELECT COUNT(*) FROM beds b JOIN wards w ON w.ward_id = b.ward_id
                        WHERE b.bed_id IN (" . implode(',', array_fill(0, count($ids), '?')) . ") AND w.hospital_id = ?");
    $q->execute([...$ids, $hid]);
    if ((int)$q->fetchColumn() !== count(array_unique($ids))) fail(403, 'Some beds are not in your hospital');
}

// 2. Anomaly check (FR-63): 30+ beds turning free at once is held for the system admin, not applied
$freeing = count(array_filter($beds, fn($b) => $b['status'] === 'free'));
if ($freeing >= 30) {
    logAction($pdo, 'shift_submit', 'wards', (int)($in['ward_id'] ?? 0), null, null, $in, 'held');
    respond(202, ['code' => 'HELD_FOR_CHECK', 'message' => 'Held for checking by the system admin']);
}

// 3. One transaction, three parts (Spec Part 2, flow 3)
$result = withRetry($pdo, function () use ($pdo, $hid, $userId, $beds, $equipment, $specialists, $okItems, $okTypes) {
    $pdo->beginTransaction();
    usort($beds, fn($a, $b) => $a['bed_id'] <=> $b['bed_id']); // lock beds in bed_id order: no deadlocks
    $changed = 0;
    $skipped = [];

    $cur = $pdo->prepare("SELECT status FROM beds WHERE bed_id = ? FOR UPDATE");
    $upd = $pdo->prepare("UPDATE beds SET status = ?, updated_by = ? WHERE bed_id = ?");
    $log = $pdo->prepare("INSERT INTO bed_updates (bed_id, old_status, new_status, source, updated_by) VALUES (?, ?, ?, 'shift', ?)");

    foreach ($beds as $b) {
        $cur->execute([$b['bed_id']]);
        $old = $cur->fetchColumn();
        if ($old === $b['status']) continue;
        if ($old === 'held' || !canMoveBed($old, $b['status'], 'person')) {
            $skipped[] = [
                'bed_id' => (int)$b['bed_id'],
                'reason' => $old === 'held' ? 'held for ambulance' : "cannot go $old -> {$b['status']}",
            ];
            continue;
        }
        $upd->execute([$b['status'], $userId, $b['bed_id']]);
        $log->execute([$b['bed_id'], $old, $b['status'], $userId]);
        logAction($pdo, 'bed_status', 'beds', (int)$b['bed_id'], $old, $b['status']);
        $changed++;
    }

    $up = $pdo->prepare("INSERT INTO equipment_status (hospital_id, kind, item, working, updated_by)
                        VALUES (?, ?, ?, ?, ?)
                        ON DUPLICATE KEY UPDATE working = VALUES(working), updated_by = VALUES(updated_by)");
    $eq = 0;
    $sp = 0;

    foreach ($equipment as $e) {
        if (!in_array($e['item'] ?? '', $okItems, true)) continue;
        $up->execute([$hid, 'equipment', $e['item'], !empty($e['working']) ? 1 : 0, $userId]);
        $eq++;
    }

    foreach ($specialists as $s) {
        if (!in_array($s['type'] ?? '', $okTypes, true)) continue;
        $up->execute([$hid, 'specialist', $s['type'], !empty($s['on_duty']) ? 1 : 0, $userId]);
        $sp++;
    }

    $pdo->commit();
    return ['beds_changed' => $changed, 'beds_skipped' => $skipped, 'equipment_changed' => $eq, 'specialists_changed' => $sp];
});

respond(200, $result);