<?php
// hospital.php (Mimi) - one hospital's details. Public, no login.
// The page is an empty frame; assets/js/hospital.js fills it with the real data.
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/i18n.php';
$pageTitle = t('hosp.title');
$bodyClass = 'page-hospital';
require __DIR__ . '/includes/header.php';
?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">

<main class="hospital-page">

    <!-- BACK BUTTON -->
    <div class="hospital-back">
        <a href="/bedlink/" class="hospital-back-btn">
            <i class="fas fa-arrow-left" aria-hidden="true"></i>
            <?= e(t('ui.back')) ?>
        </a>
    </div>

    <!-- HOSPITAL HERO -->
    <section class="hospital-hero">

        <div class="hospital-hero-image">
            <img id="h-img" alt="" hidden>
        </div>

        <div class="hospital-hero-info">

            <div class="hospital-title-wrap">
                <span class="hospital-title-accent"></span>
                <h1 id="h-name"></h1>
            </div>

            <div class="hospital-location-info">
                <span class="hospital-distance">
                    <i class="fas fa-map-marker-alt" aria-hidden="true"></i>
                    <span id="h-meta"></span>
                </span>

                <span id="h-fresh" class="hospital-live-status" hidden>
                    <span class="live-dot"></span>
                    <span id="h-fresh-text"></span>
                </span>
            </div>

            <div class="hospital-actions">
                <a id="h-call" class="hospital-call-btn">
                    <i class="fas fa-phone" aria-hidden="true"></i>
                    <?= e(t('ui.call')) ?>
                </a>
                <a id="h-go" class="hospital-directions-btn" target="_blank" rel="noopener noreferrer">
                    <i class="fas fa-map" aria-hidden="true"></i>
                    <?= e(t('ui.directions')) ?>
                </a>
            </div>

        </div>
    </section>

    <!-- AVAILABILITY PANELS -->
    <section class="hospital-availability">

        <!-- FREE BEDS (rows added by hospital.js) -->
        <div class="availability-panel beds-panel">
            <div class="panel-heading">
                <i class="fas fa-bed panel-icon beds-icon" aria-hidden="true"></i>
                <h2><?= e(t('hosp.beds')) ?></h2>
            </div>
            <div id="h-wards" class="bed-list"></div>
        </div>

        <!-- BLOOD (cards added by hospital.js) -->
        <div class="availability-panel blood-panel">
            <div class="panel-heading">
                <i class="fas fa-droplet panel-icon blood-icon" aria-hidden="true"></i>
                <h2><?= e(t('hosp.blood')) ?></h2>
            </div>
            <div id="h-blood" class="blood-grid"></div>
        </div>

    </section>

    <!-- EMERGENCY BANNER -->
    <section class="hospital-emergency">
        <div class="emergency-icon-wrap">
            <i class="fas fa-bell" aria-hidden="true"></i>
        </div>
        <div class="emergency-message">
            <h2><?= e(t('hosp.urgent')) ?></h2>
        </div>
        <a href="tel:112" class="emergency-call-btn">
            <i class="fas fa-phone" aria-hidden="true"></i>
            <?= e(t('pub.urgent.call')) ?>
        </a>
    </section>

</main>
<script src="/bedlink/assets/js/hospital.js" defer></script>
<?php require __DIR__ . '/includes/footer.php'; ?>