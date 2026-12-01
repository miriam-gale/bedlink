<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
requireRole(['community_driver']);

$pageTitle = t('placeholder.driver');
$bodyClass = '';
require __DIR__ . '/../includes/header.php';
?>
<main class="container">
    <h1><?= e(t('placeholder.driver')) ?></h1>
    <p><?= e(t('placeholder.soon')) ?></p>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>