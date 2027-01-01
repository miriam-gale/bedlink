<?php
// nbs/index.php (Mimi): the NBS (National Blood Service) officer's blood board.
// Every hospital blood bank in Ghana, or one region: units of each blood type, the safety reserve,
// and stale numbers. Problems first. Drawn by assets/js/nbs.js from api/nbs.php, every 60 seconds.
// Part 6A (board), 6B (blood requests from blood banks). (6C adds donor appeals.)
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
require_once __DIR__ . '/../classes/Nbs.php';
requireRole(['nbs_officer']);

$pageTitle = t('nbs.title');
$bodyClass = 'page-nbs';
require __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="/bedlink/assets/css/nbs.css">

<main class="container nbs-page" id="nbs-page"
      data-api="/bedlink/api/nbs.php"
      data-requests-api="/bedlink/api/blood-requests.php"
      data-types="<?= e(implode(',', Nbs::TYPES)) ?>">

    <header class="nbs-head">
        <div>
            <p class="nbs-kicker"><?= e(t('nbs.kicker')) ?></p>
            <h1><?= e(t('nbs.title')) ?></h1>
            <p><?= e(t('nbs.subtitle')) ?></p>
        </div>
        <p class="nbs-live" id="nbs-live" role="status" aria-live="polite">
            <span class="nbs-live__dot" aria-hidden="true"></span>
            <span id="nbs-live-text"><?= e(t('crd.loading')) ?></span>
        </p>
    </header>

    <div class="nbs-picker">
        <label for="nbs-region"><?= e(t('crd.view_region')) ?></label>
        <select id="nbs-region"></select>
    </div>

    <!-- 6B: blood banks asking NBS for blood. Urgent first, then oldest. -->
    <section class="nbs-requests card" id="nbs-requests" aria-labelledby="nbs-req-title">
        <h2 class="nbs-section-title" id="nbs-req-title"><?= e(t('nbs.req_title', ['n' => 0])) ?></h2>
        <p class="nbs-muted" id="nbs-req-none"><?= e(t('nbs.req_none')) ?></p>
        <ul class="nbs-req-list" id="nbs-req-list"></ul>
    </section>

    <!-- Units of each blood type in the area -->
    <section aria-labelledby="nbs-totals-title">
        <h2 class="nbs-section-title" id="nbs-totals-title"><?= e(t('nbs.totals_title')) ?></h2>
        <ul class="nbs-totals" id="nbs-totals"></ul>
        <ul class="nbs-counts" id="nbs-counts"></ul>
        <p class="nbs-note"><?= e(t('nbs.note_usable')) ?></p>
    </section>

    <!-- One card per blood bank -->
    <section aria-labelledby="nbs-banks-title">
        <h2 class="nbs-section-title" id="nbs-banks-title"><?= e(t('nbs.banks_title')) ?></h2>
        <p class="nbs-empty card" id="nbs-empty" hidden><?= e(t('nbs.none')) ?></p>
        <ul class="nbs-list" id="nbs-list"></ul>
    </section>
</main>

<script src="/bedlink/assets/js/nbs.js" defer></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
