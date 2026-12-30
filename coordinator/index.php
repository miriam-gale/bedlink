<?php
// coordinator/index.php (Mimi): the regional coordinator's board.
// Every hospital in the coordinator's region: free beds per kind of ward, Divert, stale bed
// information and ambulances on the way. Problems first. Drawn by assets/js/coord.js from
// api/coordinator.php, every 30 seconds. Part 5A (board), 5B (alerts + view another region).
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
require_once __DIR__ . '/../classes/Coordinator.php';
requireRole(['coordinator']);

$pageTitle = t('crd.title');
$bodyClass = 'page-coord';
require __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="/bedlink/assets/css/coord.css">

<main class="container crd-page" id="crd-page"
      data-api="/bedlink/api/coordinator.php"
      data-wards="<?= e(implode(',', Coordinator::WARDS)) ?>">

    <header class="crd-head">
        <div>
            <p class="crd-region" id="crd-region"><?= e(t('crd.loading')) ?></p>
            <h1 id="crd-h1"><?= e(t('crd.title')) ?></h1>
            <p><?= e(t('crd.subtitle')) ?></p>
        </div>
        <p class="crd-live" id="crd-live" role="status" aria-live="polite">
            <span class="crd-live__dot" aria-hidden="true"></span>
            <span id="crd-live-text"><?= e(t('crd.loading')) ?></span>
        </p>
    </header>

    <!-- Pick a region: their own by default, the others are view-only (5B) -->
    <div class="crd-picker">
        <label for="crd-region-select"><?= e(t('crd.view_region')) ?></label>
        <select id="crd-region-select"></select>
    </div>
    <p class="crd-viewonly" id="crd-viewonly" role="status" hidden></p>

    <!-- Alerts for the coordinator's own region (5B) -->
    <section class="crd-alerts card" id="crd-alerts" aria-labelledby="crd-alerts-title" hidden>
        <div class="crd-alerts__head">
            <h2 class="crd-section-title" id="crd-alerts-title"><?= e(t('crd.alerts_title', ['n' => 0])) ?></h2>
            <button type="button" class="btn" id="crd-seen-all" hidden><?= e(t('crd.seen_all')) ?></button>
        </div>
        <p class="crd-muted" id="crd-alerts-none"><?= e(t('crd.alerts_none')) ?></p>
        <ul class="crd-alert-list" id="crd-alert-list"></ul>
    </section>

    <!-- Region totals: free beds per kind of ward -->
    <section aria-labelledby="crd-totals-title">
        <h2 class="crd-section-title" id="crd-totals-title"><?= e(t('crd.totals_title')) ?></h2>
        <ul class="crd-totals" id="crd-totals"></ul>
        <ul class="crd-counts" id="crd-counts"></ul>
    </section>

    <!-- One card per hospital -->
    <section aria-labelledby="crd-hosp-title">
        <h2 class="crd-section-title" id="crd-hosp-title"><?= e(t('crd.hospitals_title')) ?></h2>
        <p class="crd-empty card" id="crd-empty" hidden><?= e(t('crd.none')) ?></p>
        <ul class="crd-list" id="crd-list"></ul>
    </section>
</main>

<script src="/bedlink/assets/js/coord.js" defer></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
