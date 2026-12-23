<?php
// api/coordinator.php (Mimi): the regional board for coordinator/index.php (coord.js asks every 30 seconds).
// GET → {"region": "Greater Accra", "hospitals": [...], "totals": {...}, "counts": {...}}
// A coordinator only ever sees their own region (users.region_id).
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/expiry.php';
require_once __DIR__ . '/../classes/Coordinator.php';

requireRole(['coordinator']);
if ($_SERVER['REQUEST_METHOD'] !== 'GET') fail(405, 'Method not allowed');

$st = $pdo->prepare("SELECT region_id FROM users WHERE user_id = ?");
$st->execute([(int)$_SESSION['user_id']]);
$regionId = (int)$st->fetchColumn();
if ($regionId <= 0) fail(409, 'This coordinator account has no region yet. Ask a system admin to set one.');

runExpiry($pdo);                                 // holds that ran out free their beds first, so the numbers are true

respond(200, ['region' => Coordinator::regionName($pdo, $regionId)] + Coordinator::board($pdo, $regionId));
