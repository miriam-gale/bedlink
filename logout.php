<?php
// logout.php: only the Logout button (POST + CSRF token) can log you out.
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: /bedlink/');
    exit;
}

// An old tab can carry an old token (you logged in again in another tab, or the session ran out).
// Instead of showing raw JSON, send the person somewhere sensible. We do NOT log out here,
// so another website still can't log you out without the real token.
$sent = $_POST['csrf'] ?? '';
if (!is_string($sent) || !hash_equals($_SESSION['csrf'], $sent)) {
    header('Location: ' . (empty($_SESSION['user_id']) ? '/bedlink/login.php' : '/bedlink/'));
    exit;
}

logoutUser();
header('Location: /bedlink/login.php');
exit;