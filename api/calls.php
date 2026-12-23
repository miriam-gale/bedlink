<?php
// api/calls.php (Mimi): a crew's side of a call sent by the dispatcher.
// GET  → {"call": {...}} the call sent to me (waiting for my answer, or accepted), or {"call": null}
// POST {"action":"accept","id":12}, {"action":"decline","id":12} or {"action":"not_there","id":12}
// crew-call.js asks every 10 seconds while the ambulance page (crews) or driver page (community drivers) is open.
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Dispatch.php';

requireRole(['ambulance_crew', 'community_driver']);
$userId = (int)$_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    respond(200, ['call' => Dispatch::forCrew($pdo, $userId)]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail(405, 'Method not allowed');
checkCsrf();
$in     = jsonInput();
$action = (string)($in['action'] ?? '');

$id = (int)($in['id'] ?? 0);

if ($action === 'not_there') {
    $result = Dispatch::crewNotThere($pdo, $id, $userId);
    if (!$result['ok']) fail(409, t($result['error']));
    respond(200, ['message' => t('call.not_there_ok', ['ref' => $result['ref']])]);
}

$result = Dispatch::answer($pdo, $id, $userId, $action);
if (!$result['ok']) fail(409, t($result['error']));
respond(200, ['message' => t($action === 'accept' ? 'call.accepted_ok' : 'call.declined_ok', ['ref' => $result['ref']])]);
