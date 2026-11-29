<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
requireRole(['dispatcher']);

$pageTitle = t('placeholder.dispatch');
$bodyClass = '';
require __DIR__ . '/../includes/header.php';
?>
<main class="container">
    <h1><?= e(t('placeholder.dispatch')) ?></h1>
    <p><?= e(t('placeholder.soon')) ?></p>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>