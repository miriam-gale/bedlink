<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';

requireRole(['ward_nurse', 'doctor', 'coordinator', 'hospital_admin']);

$pageTitle = t('scr.title');
$bodyClass = 'page-er-screen';

require __DIR__ . '/../includes/header.php';
?>

<main
    class="scr-board"
    id="scr-board"
    data-incoming-api="/bedlink/api/incoming.php"
>
    <header class="scr-head">
        <div>
            <p class="scr-eyebrow"><?= e(t('scr.eyebrow')) ?></p>
            <h1 class="scr-title"><?= e(t('scr.title')) ?></h1>
        </div>
        <div class="scr-meta">
            <span class="scr-live-pill" id="scr-status"><?= e(t('scr.live')) ?></span>
            <time class="scr-clock" id="scr-clock" aria-live="off"></time>
        </div>
    </header>

    <section class="scr-summary" aria-label="<?= e(t('scr.summary_label')) ?>">
        <div class="scr-stat">
            <span class="scr-stat__value" id="scr-count-total">0</span>
            <span class="scr-stat__label"><?= e(t('scr.total_inbound')) ?></span>
        </div>
        <div class="scr-stat">
            <span class="scr-stat__value" id="scr-count-pending">0</span>
            <span class="scr-stat__label"><?= e(t('stage.pending')) ?></span>
        </div>
        <div class="scr-stat">
            <span class="scr-stat__value" id="scr-count-accepted">0</span>
            <span class="scr-stat__label"><?= e(t('stage.accepted')) ?></span>
        </div>
    </section>

    <section class="scr-panel" aria-labelledby="scr-list-heading">
        <div class="scr-panel__head">
            <h2 class="scr-panel__title" id="scr-list-heading"><?= e(t('scr.inbound_heading')) ?></h2>
            <span class="scr-panel__note" id="scr-updated-at"></span>
        </div>

        <p class="scr-empty" id="scr-empty" hidden><?= e(t('scr.empty')) ?></p>

        <div class="scr-grid" id="scr-grid" aria-live="polite"></div>
    </section>
</main>

<script src="/bedlink/assets/js/screen.js" defer></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>