<?php
// api/blood-requests.php (Mimi): blood requests between hospital blood banks and NBS. Part 6B.
// Blood bank (role blood_bank, its own hospital only):
//   GET                                              → {"requests": [...]} this hospital's requests
//   POST {"action":"create","blood_type":"O-","units":6,"urgency":"urgent","note":"..."}
//   POST {"action":"cancel","id":3}                  (only while open)
//   POST {"action":"received","id":3}                (only while sending: adds the units to stock)
// NBS officer:
//   POST {"action":"send","id":3,"units":6}          (open → sending)
//   POST {"action":"decline","id":3,"reason":"..."}  (open → declined)
//   The NBS list itself comes with the board from api/nbs.php.
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/BloodRequest.php';

requireRole(['blood_bank', 'nbs_officer']);
$role   = $_SESSION['role'];
$userId = (int)$_SESSION['user_id'];
$hid    = (int)($_SESSION['hospital_id'] ?? 0);
if ($role === 'blood_bank' && $hid <= 0) fail(409, t('breq.err.no_hospital'));

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    if ($role !== 'blood_bank') fail(403, 'Forbidden');
    respond(200, ['requests' => BloodRequest::forHospital($pdo, $hid)]);
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail(405, 'Method not allowed');
checkCsrf();
$in     = jsonInput();
$action = (string)($in['action'] ?? '');
$id     = (int)($in['id'] ?? 0);

// Who may do what
$bankActions = ['create', 'cancel', 'received'];
$nbsActions  = ['send', 'decline'];
if (in_array($action, $bankActions, true) && $role !== 'blood_bank')  fail(403, 'Forbidden');
if (in_array($action, $nbsActions, true)  && $role !== 'nbs_officer') fail(403, 'Forbidden');

$r = match ($action) {
    'create'   => BloodRequest::create($pdo, $hid, $userId, $in),
    'cancel'   => BloodRequest::cancel($pdo, $id, $hid),
    'received' => BloodRequest::receive($pdo, $id, $hid, $userId),
    'send'     => BloodRequest::send($pdo, $id, $userId, (int)($in['units'] ?? 0)),
    'decline'  => BloodRequest::decline($pdo, $id, $userId, (string)($in['reason'] ?? '')),
    default    => fail(400, 'Unknown action'),
};
if (!$r['ok']) fail(in_array($r['error'], ['breq.err.gone', 'breq.err.changed', 'breq.err.duplicate'], true) ? 409 : 422, t($r['error']));

$message = match ($action) {
    'create'   => t('breq.ok.create',   ['units' => $r['units'], 'type' => $r['type']]),
    'cancel'   => t('breq.ok.cancel',   ['type' => $r['type']]),
    'received' => t('breq.ok.received', ['units' => $r['units'], 'type' => $r['type'], 'stock' => $r['stock']]),
    'send'     => t('breq.ok.send',     ['units' => (int)$in['units'], 'type' => $r['type']]),
    'decline'  => t('breq.ok.decline',  ['type' => $r['type']]),
};
respond(200, ['message' => $message]);
