<?php
// api/dispatch.php (Mimi): the dispatcher's Calls list.
// GET  → every open call + the calls closed today (dispatch.js asks every 10 seconds)
// POST {"action":"close","id":12,"reason":"false_alarm"} → closes the call
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Dispatch.php';

requireRole(['dispatcher']);

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    respond(200, [
        'calls'          => Dispatch::openCalls($pdo),
        'closed'         => Dispatch::closedToday($pdo),
        'late_after_sec' => Dispatch::LATE_AFTER_SEC,
    ]);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail(405, 'Method not allowed');
checkCsrf();
$in = jsonInput();

if (($in['action'] ?? '') === 'close') {
    $result = Dispatch::close($pdo, (int)($in['id'] ?? 0), (string)($in['reason'] ?? ''));
    if (!$result['ok']) fail($result['error'] === 'dsp.err.gone' ? 409 : 422, t($result['error']));
    respond(200, ['ref' => $result['ref'], 'message' => t('dsp.closed_ok', ['ref' => $result['ref']])]);
}

fail(400, 'Unknown action');
