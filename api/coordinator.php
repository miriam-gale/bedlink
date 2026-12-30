<?php
// api/coordinator.php (Mimi): the regional board for coordinator/index.php (coord.js asks every 30 seconds).
// GET  ?region=2 → {"region":..., "region_id":2, "own_region_id":1, "regions":[...], "hospitals":[...],
//                   "totals":{...}, "counts":{...}, "alerts":[...]}
//      Without ?region it shows the coordinator's own region (users.region_id).
//      Other regions are view-only, and alerts are only sent for the coordinator's own region.
// POST {"action":"seen","id":12} or {"action":"seen_all"} → marks this coordinator's alerts as seen
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/expiry.php';
require_once __DIR__ . '/../classes/Coordinator.php';

requireRole(['coordinator']);
$userId = (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $in = jsonInput();
    $action = $in['action'] ?? '';
    if ($action === 'seen')     respond(200, ['marked' => Coordinator::markSeen($pdo, $userId, (int)($in['id'] ?? 0))]);
    if ($action === 'seen_all') respond(200, ['marked' => Coordinator::markSeen($pdo, $userId, null)]);
    fail(400, 'Unknown action');
}
if ($_SERVER['REQUEST_METHOD'] !== 'GET') fail(405, 'Method not allowed');

$st = $pdo->prepare("SELECT region_id FROM users WHERE user_id = ?");
$st->execute([$userId]);
$ownRegion = (int)$st->fetchColumn();
if ($ownRegion <= 0) fail(409, t('crd.err.no_region'));

// Which region to show: their own, unless they picked another one (it must be a real region)
$regionId = (int)($_GET['region'] ?? 0) ?: $ownRegion;
$name = Coordinator::regionName($pdo, $regionId);
if ($name === null) { $regionId = $ownRegion; $name = Coordinator::regionName($pdo, $regionId); }

runExpiry($pdo);                                 // holds that ran out free their beds first, so the numbers are true

respond(200, [
    'region'        => $name,
    'region_id'     => $regionId,
    'own_region_id' => $ownRegion,
    'regions'       => Coordinator::regions($pdo),
    'alerts'        => Coordinator::alerts($pdo, $userId),
] + Coordinator::board($pdo, $regionId));
