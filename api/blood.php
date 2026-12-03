<?php
// api/blood.php (James) GET: stock for one hospital. POST: the blood bank changes its own stock.
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

function level(int $units, int $reserve): string {
    if ($units === 0) return 'none';
    if ($units <= $reserve) return 'critical';
    if ($units <= $reserve + 3) return 'low';
    return 'good';
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $role = $_SESSION['role'] ?? 'guest';
    $insider = in_array($role, ['blood_bank', 'ward_nurse', 'doctor', 'ambulance_crew', 'coordinator', 'nbs_officer'], true);
    $hid = $role === 'blood_bank' ? (int)$_SESSION['hospital_id'] : (int)($_GET['hospital_id'] ?? 0);

    $st = $pdo->prepare("SELECT blood_type, units, reserve_units, updated_at
                        FROM blood_stock WHERE hospital_id = ?
                        ORDER BY FIELD(blood_type, 'A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-')");
    $st->execute([$hid]);

    $stock = [];
    foreach ($st->fetchAll() as $r) {
        $row = ['blood_type' => $r['blood_type'], 'level' => level((int)$r['units'], (int)$r['reserve_units'])];
        if ($insider) $row += ['units' => (int)$r['units'], 'reserve' => (int)$r['reserve_units'], 'updated_at' => $r['updated_at']]; // masking: units are simply not in the reply
        $stock[] = $row;
    }
    respond(200, ['hospital_id' => $hid, 'stock' => $stock]);
}

requireRole(['blood_bank']);
checkCsrf();
$in = jsonInput();
$type = $in['blood_type'] ?? '';
if (!in_array($type, BLOOD_TYPES, true)) fail(422, 'Unknown blood type');
$hid = (int)$_SESSION['hospital_id'];
$change = $in['change'] ?? ''; // '+1', '-1' or 'set'

$pdo->beginTransaction();
$st = $pdo->prepare("SELECT units FROM blood_stock WHERE hospital_id = ? AND blood_type = ? FOR UPDATE");
$st->execute([$hid, $type]);
$old = $st->fetchColumn();
if ($old === false) { // first time for this type: create the row
    $pdo->prepare("INSERT INTO blood_stock (hospital_id, blood_type, units, updated_by) VALUES (?, ?, 0, ?)")
        ->execute([$hid, $type, $_SESSION['user_id']]);
    $old = 0;
}
$new = match ((string)$change) {
    '+1' => $old + 1,
    '-1' => $old - 1,
    'set' => (int)($in['units'] ?? -1),
    default => -1,
};
if ($new < 0 || $new > 999) { $pdo->rollBack(); fail(409, 'Units must stay between 0 and 999'); }

$pdo->prepare("UPDATE blood_stock SET units = ?, updated_by = ? WHERE hospital_id = ? AND blood_type = ?")
    ->execute([$new, $_SESSION['user_id'], $hid, $type]);
logAction($pdo, 'blood_units', 'blood_stock', $hid, "$type:$old", "$type:$new");
$pdo->commit();

respond(200, ['blood_type' => $type, 'units' => $new]);