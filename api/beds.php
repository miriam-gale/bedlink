<?php
// api/beds.php (James)
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/state.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    requireRole(['ward_nurse', 'doctor', 'hospital_admin']);
    if(!isset($_GET['ward_id'])){
        //Bed board: all my wards + beds in one reply
        $hid = $_SESSION['hospital_id'];
        $w = $pdo->prepare("SELECT ward_id, name 
                            FROM wards WHERE hospital_id = ? AND is_active = 1 ORDER BY name");
        $w->execute([$hid]);
        $b = $pdo->prepare("SELECT b.bed_id, b.ward_id, w.name AS ward_name, b.label, b.qr_code, b.status, b.is_surge, b.expected_discharge_at, b.updated_at 
                            FROM beds b JOIN wards w ON w.ward_id = b.ward_id WHERE w.hospital_id = ? AND w.is_active = 1 AND b.is_active = 1 ORDER BY b.ward_id, b.bed_id");
        $b->execute([$hid]);
        $h = $pdo->prepare("SELECT name, is_diverting FROM hospitals WHERE hospital_id = ?");
        $h->execute([$hid]);
        $hosp = $h->fetch();
        respond(200, [
            'hospital_name' => $hosp['name'],
            'is_diverting'  => (bool)$hosp['is_diverting'],
            'wards'         => $w->fetchAll(),
            'beds'          => $b->fetchAll(),
        ]);
    }
    // The ward must belong to MY hospital (golden rule 2). Someone else's ward answers 404.
    $w = $pdo->prepare("SELECT ward_id, name FROM wards WHERE ward_id = ? AND hospital_id = ?");
    $w->execute([(int)($_GET['ward_id'] ?? 0), $_SESSION['hospital_id']]);
    $ward = $w->fetch();
    if (!$ward) fail(404, 'Ward not found');

    $b = $pdo->prepare("SELECT bed_id, label, qr_code, status, is_surge, expected_discharge_at, updated_at
                        FROM beds WHERE ward_id = ? AND is_active = 1 ORDER BY bed_id");
    $b->execute([$ward['ward_id']]);
    $beds = $b->fetchAll();

    $counts = ['free' => 0, 'occupied' => 0, 'cleaning' => 0, 'held' => 0];
    foreach ($beds as $bed) $counts[$bed['status']]++; // counted from the rows, never stored (golden rule 1)

    $div = $pdo->prepare("SELECT is_diverting, divert_reason, divert_until FROM hospitals WHERE hospital_id = ?");
    $div->execute([$_SESSION['hospital_id']]);

    respond(200, ['ward' => $ward, 'counts' => $counts, 'beds' => $beds, 'divert' => $div->fetch()]);
}

requireRole(['ward_nurse']);
checkCsrf();
$in = jsonInput();
$bedId = (int)($in['bed_id'] ?? 0);
$to = $in['status'] ?? null;

$pdo->beginTransaction();
$st = $pdo->prepare("SELECT b.bed_id, b.status FROM beds b JOIN wards w ON w.ward_id = b.ward_id
                     WHERE b.bed_id = ? AND w.hospital_id = ? FOR UPDATE");
$st->execute([$bedId, $_SESSION['hospital_id']]);
$bed = $st->fetch();
if (!$bed) { $pdo->rollBack(); fail(404, 'Bed not found'); }

if ($to !== null && $to !== $bed['status']) {
    if (!canMoveBed($bed['status'], $to, 'person')) { // e.g. a held bed: only the hold system may move it
        $pdo->rollBack();
        $why = $bed['status'] === 'held' ? 'This bed is held for an incoming ambulance' : "Cannot change {$bed['status']} to $to";
        fail(409, $why, ['code' => 'ILLEGAL_STATUS']);
    }
    $pdo->prepare("UPDATE beds SET status = ?, updated_by = ? WHERE bed_id = ?")
        ->execute([$to, $_SESSION['user_id'], $bedId]);
    $pdo->prepare("INSERT INTO bed_updates (bed_id, old_status, new_status, source, updated_by) VALUES (?, ?, ?, 'board', ?)")
        ->execute([$bedId, $bed['status'], $to, $_SESSION['user_id']]);
    logAction($pdo, 'bed_status', 'beds', $bedId, $bed['status'], $to);
}

if (array_key_exists('expected_discharge_at', $in)) { // "Discharge expected at" (Should)
    $when = $in['expected_discharge_at'] ? date('Y-m-d H:i:s', strtotime($in['expected_discharge_at'])) : null;
    $pdo->prepare("UPDATE beds SET expected_discharge_at = ?, updated_by = ? WHERE bed_id = ?")
        ->execute([$when, $_SESSION['user_id'], $bedId]);
}

if (isset($in['is_surge'])) { // surge bed switch (Should): seen only by coordinators
    $pdo->prepare("UPDATE beds SET is_surge = ? WHERE bed_id = ?")
        ->execute([$in['is_surge'] ? 1 : 0, $bedId]);
}

$pdo->prepare("UPDATE beds SET updated_at = NOW() WHERE bed_id = ?")
    ->execute([$bedId]); // "I checked" also counts as fresh

$r = $pdo->prepare("SELECT bed_id, label, status, is_surge, expected_discharge_at, updated_at FROM beds WHERE bed_id = ?");
$r->execute([$bedId]);
$pdo->commit();

respond(200, ['bed' => $r->fetch()]);