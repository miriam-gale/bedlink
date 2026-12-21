<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
requireRole(['ambulance_crew', 'doctor', 'midwife', 'coordinator', 'community_driver']);   // same roles as api/match.php and api/hold.php

$radius = (int)($_GET['radius'] ?? 10);
if (!in_array($radius, [10, 25, 50], true)) $radius = 10;

$pageTitle = t('amb.results_title');
$bodyClass = 'page-amb-results';
require __DIR__ . '/../includes/header.php';
?>

<main class="container amb-results">

    <header class="amb-results__header">
        <div class="amb-results__title-wrap">
            <img
                class="amb-results__hero-img"
                src="/bedlink/assets/img/ambulance-hero1.png"
                alt="<?= e(t('amb.hero_alt')) ?>"
            >
            <h1><?= e(t('amb.results_title')) ?></h1>
        </div>
        <span class="amb-results__radius">
            <?= e(t('amb.radius_km', ['km' => $radius])) ?>
        </span>
    </header>

    <!-- Hospital cards populated by amb-results.js -->
    <div id="amb-list" class="amb-results__list"></div>

    <!-- Shown only when NO hospital is found -->
    <div id="amb-empty" class="amb-results__empty" hidden>
        <p id="amb-empty-text"></p>
        <p id="amb-coordinator" hidden><?= e(t('amb.coordinator_told')) ?></p>
        <button type="button" id="amb-widen" class="btn"><?= e(t('amb.widen')) ?></button>
    </div>

    <!-- Card template cloned by amb-results.js -->
    <template id="amb-card">
        <article class="amb-card">
            <div class="amb-card__photo-wrap">
                <img
                    class="amb-card__image"
                    src=""
                    alt=""
                    loading="lazy"
                >
            </div>
            <div class="amb-card__body">
                <h2 class="amb-card__name"></h2>
                <p class="amb-card__town"></p>
                <dl class="amb-card__metrics">
                    <div>
                        <dt><?= e(t('amb.eta_label')) ?></dt>
                        <dd class="amb-card__eta"></dd>
                    </div>
                    <div>
                        <dt><?= e(t('amb.beds_label')) ?></dt>
                        <dd class="amb-card__beds"></dd>
                    </div>
                    <div>
                        <dt><?= e(t('amb.updated_label')) ?></dt>
                        <dd class="amb-card__updated"></dd>
                    </div>
                </dl>
            </div>
            <div class="amb-card__actions">
                <button type="button" class="btn btn--primary amb-card__hold"><?= e(t('amb.hold')) ?></button>
                <a class="btn amb-card__call" href="#"><?= e(t('ui.call')) ?></a>
                <a class="btn amb-card__dir" href="#" target="_blank" rel="noopener"><?= e(t('ui.directions')) ?></a>
            </div>
        </article>
    </template>

</main>
<script src="/bedlink/assets/js/amb-results.js" defer></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>