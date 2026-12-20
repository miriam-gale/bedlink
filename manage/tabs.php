<?php
// manage/tabs.php (Mimi): the two tabs at the top of every "Manage hospital" page.
// Included by manage/*.php after they set $tab = 'details' or 'wards'. Opening it directly shows nothing.
if (!isset($tab, $hospital)) {
    exit;
}
?>
<header class="mng-head">
    <p class="mng-eyebrow"><?= e(t('mng.eyebrow')) ?></p>
    <h1><?= e($hospital['name']) ?></h1>
    <nav class="mng-tabs" aria-label="<?= e(t('mng.eyebrow')) ?>">
        <a href="/bedlink/manage/" class="mng-tab" <?= $tab === 'details' ? 'aria-current="page"' : '' ?>>
            <?= e(t('mng.tab_details')) ?>
        </a>
        <a href="/bedlink/manage/wards.php" class="mng-tab" <?= $tab === 'wards' ? 'aria-current="page"' : '' ?>>
            <?= e(t('mng.tab_wards')) ?>
        </a>
    </nav>
</header>
