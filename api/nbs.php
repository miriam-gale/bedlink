<?php
// api/nbs.php (Mimi): the national blood board for nbs/index.php (nbs.js asks every 60 seconds).
// GET          → all of Ghana
// GET ?region=2 → one region
// Answer: {"region_id": 2 or null, "regions": [...], "banks": [...], "totals": {...}, "counts": {...}}
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Nbs.php';

requireRole(['nbs_officer']);
if ($_SERVER['REQUEST_METHOD'] !== 'GET') fail(405, 'Method not allowed');

$regions  = Nbs::regions($pdo);
$regionId = (int)($_GET['region'] ?? 0);
if (!in_array($regionId, array_column($regions, 'id'), true)) $regionId = 0;   // unknown region: show all of Ghana

respond(200, ['region_id' => $regionId ?: null, 'regions' => $regions]
             + Nbs::board($pdo, $regionId ?: null));
