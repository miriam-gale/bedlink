<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
requireRole(['registered_user']);

$pageTitle = t('placeholder.account');
$bodyClass = '';
require __DIR__ . '/../includes/header.php';
?>
<main class="container">
    <h1><?= e(t('placeholder.account')) ?></h1>
    <p><?= e(t('placeholder.soon')) ?></p>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>