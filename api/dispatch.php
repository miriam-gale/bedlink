<?php
// api/dispatch.php (Mimi): the dispatcher's Calls list.
// GET  → every open call (with the nearest free crews) + the calls closed today (dispatch.js asks every 10 s)
// POST {"action":"send","id":12,"crew_id":22}           → sends that crew to the call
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
$in     = jsonInput();
$action = $in['action'] ?? '';
$id     = (int)($in['id'] ?? 0);

if ($action === 'send') {
    $result = Dispatch::send($pdo, $id, (int)($in['crew_id'] ?? 0));
    if (!$result['ok']) fail(409, t($result['error']));
    respond(200, ['ref' => $result['ref'],
                  'message' => t('dsp.sent_ok', ['ref' => $result['ref'], 'crew' => $result['crew']])]);
}

if ($action === 'close') {
    $result = Dispatch::close($pdo, $id, (string)($in['reason'] ?? ''));
    if (!$result['ok']) fail($result['error'] === 'dsp.err.gone' ? 409 : 422, t($result['error']));
    respond(200, ['ref' => $result['ref'], 'message' => t('dsp.closed_ok', ['ref' => $result['ref']])]);
}

fail(400, 'Unknown action');
