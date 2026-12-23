<?php
// coordinator/index.php (Mimi): the regional coordinator's board.
// Every hospital in the coordinator's region: free beds per kind of ward, Divert, stale bed
// information and ambulances on the way. Problems first. Drawn by assets/js/coord.js from
// api/coordinator.php, every 30 seconds. Part 5A. (5B adds the alerts inbox.)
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
            <h1><?= e(t('crd.title')) ?></h1>
            <p><?= e(t('crd.subtitle')) ?></p>
        </div>
        <p class="crd-live" id="crd-live" role="status" aria-live="polite">
            <span class="crd-live__dot" aria-hidden="true"></span>
            <span id="crd-live-text"><?= e(t('crd.loading')) ?></span>
        </p>
    </header>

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
