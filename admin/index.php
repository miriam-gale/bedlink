<?php
// admin/index.php (Mimi): the admin home just opens the Approvals page
require_once __DIR__ . '/../includes/auth.php';
requireRole(['system_admin']);

header('Location: /bedlink/admin/approvals.php');
exit;