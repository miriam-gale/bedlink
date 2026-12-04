<?php
// staff/index.php (Mimi) — staff home: ward nurses, doctors and hospital admins start on the Bed Board
require_once __DIR__ . '/../includes/auth.php';
requireRole(['ward_nurse', 'doctor', 'hospital_admin']);
header('Location: /bedlink/staff/bedboard.php');
exit;