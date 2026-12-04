<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
requireRole(['ambulance_crew', 'doctor', 'midwife', 'coordinator']);   // same roles as api/trip.php and api/transfer.php

$pageTitle = t('trip.title');
$bodyClass = 'dark';

require __DIR__ . '/../includes/header.php';
?>

<main
    class="container amb-trip"
    id="trip-page"
    data-trip-api="/bedlink/api/trip.php"
    data-transfer-api="/bedlink/api/transfer.php"
    data-hold-api="/bedlink/api/hold.php"
    data-handover-api="/bedlink/api/handover.php"
>

    <!-- Held Hospital & Bed Card -->
    <section class="amb-trip__card amb-trip__hospital-card" aria-label="<?= e(t('trip.held_for')) ?>">
        <div class="amb-trip__hospital-left">
            <span class="amb-trip__hospital-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 21h18"/>
                    <path d="M5 21V7l8-4v18"/>
                    <path d="M19 21V11l-6-4"/>
                    <path d="M12 7v4"/><path d="M10 9h4"/>
                </svg>
            </span>
            <div>
                <h1 class="amb-trip__hospital-name" id="trip-hospital-name"></h1>
                <p class="amb-trip__bed-line">
                    <span class="amb-trip__bed-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/>
                        </svg>
                    </span>
                    <span id="trip-bed-label"></span>
                </p>
            </div>
        </div>

        <img
            src="/bedlink/assets/img/hospital-korle-bu.png"
            alt=""
            aria-hidden="true"
            class="amb-trip__decor-img amb-trip__decor-img--hospital"
        >
    </section>

    <!-- Hold Countdown & Trip Stage Tracker -->
    <section class="amb-trip__card amb-trip__progress-card" aria-label="<?= e(t('trip.progress_label')) ?>">
        <div class="amb-trip__timer-box" id="trip-timer-box">
            <span class="amb-trip__timer-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="13" r="8"/>
                    <path d="M12 9v4l2.5 1.5"/>
                    <path d="M9.5 2h5"/>
                </svg>
            </span>
            <div>
                <span class="amb-trip__timer-caption" id="trip-timer-caption"></span>
                <strong class="amb-trip__countdown" id="trip-countdown"></strong>
            </div>
        </div>

        <ol class="amb-trip__stages" id="trip-stages">
            <li class="amb-trip__stage" data-stage="pending">
                <span class="amb-trip__stage-dot" aria-hidden="true">✓</span>
                <span class="amb-trip__stage-text"><?= e(t('stage.pending')) ?></span>
            </li>
            <li class="amb-trip__stage" data-stage="accepted">
                <span class="amb-trip__stage-dot" aria-hidden="true">✓</span>
                <span class="amb-trip__stage-text"><?= e(t('stage.accepted')) ?></span>
            </li>
            <li class="amb-trip__stage" data-stage="in_transit">
                <span class="amb-trip__stage-dot" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M3 16v-5l2-5h10l2 3h4v7h-2a2.5 2.5 0 0 1-5 0H9a2.5 2.5 0 0 1-5 0H3z"/>
                    </svg>
                </span>
                <span class="amb-trip__stage-text"><?= e(t('stage.in_transit')) ?></span>
            </li>
            <li class="amb-trip__stage" data-stage="arrived">
                <span class="amb-trip__stage-dot" aria-hidden="true">⚑</span>
                <span class="amb-trip__stage-text"><?= e(t('stage.arrived')) ?></span>
            </li>
        </ol>
    </section>

    <!-- Handover Status Strip -->
    <section class="amb-trip__card amb-trip__handover-card" aria-label="<?= e(t('trip.handover_status')) ?>">
        <div class="amb-trip__handover-heading">
            <span class="amb-trip__handover-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="4" y="4" width="16" height="16" rx="2"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
            </span>
            <h2 class="amb-trip__section-title"><?= e(t('trip.handover_status')) ?></h2>
        </div>

        <ul class="amb-trip__ticks" id="trip-handover-ticks">
            <li class="amb-trip__tick" data-tick="sent">
                <span class="amb-trip__tick-mark" aria-hidden="true">✓</span>
                <span class="amb-trip__tick-label"><?= e(t('tick.sent')) ?></span>
            </li>
            <li class="amb-trip__tick" data-tick="seen">
                <span class="amb-trip__tick-mark" aria-hidden="true">✓</span>
                <span class="amb-trip__tick-label"><?= e(t('tick.seen')) ?></span>
            </li>
            <li class="amb-trip__tick" data-tick="ready">
                <span class="amb-trip__tick-mark" aria-hidden="true"></span>
                <span class="amb-trip__tick-label"><?= e(t('tick.ready')) ?></span>
            </li>
        </ul>
    </section>

    <!-- Live Status / Diversion / Hold-Instead Alert Banner -->
    <section class="amb-trip__alert" id="trip-alert-box" role="alert" aria-live="polite" hidden>
        <div class="amb-trip__alert-body">
            <span class="amb-trip__alert-icon" aria-hidden="true">!</span>
            <p class="amb-trip__alert-text" id="trip-alert-text"></p>
        </div>
        <button type="button" class="amb-trip__hold-instead" id="trip-hold-instead-btn" hidden>
            <span id="trip-hold-instead-label"></span>
            <span aria-hidden="true">&gt;</span>
        </button>
    </section>

    <!-- Action Buttons: Desktop & Mobile 3-Row Layout -->
    <section class="amb-trip__actions" aria-label="<?= e(t('trip.actions_label')) ?>">
        <div class="amb-trip__actions-row amb-trip__actions-row--top">
            <a href="#" id="trip-navigate-link" class="amb-trip__btn amb-trip__btn--nav" target="_blank" rel="noopener">
                <span class="amb-trip__btn-icon" aria-hidden="true">➤</span>
                <span id="trip-navigate-label"><?= e(t('trip.navigate')) ?></span>
            </a>

            <a href="#" id="trip-call-link" class="amb-trip__btn amb-trip__btn--call">
                <span class="amb-trip__btn-icon" aria-hidden="true">☎</span>
                <span id="trip-call-label"><?= e(t('trip.call_hospital')) ?></span>
            </a>

            <button type="button" id="trip-arrived-btn" class="amb-trip__btn amb-trip__btn--arrived">
                <span class="amb-trip__btn-icon" aria-hidden="true">⚑</span>
                <span id="trip-arrived-label"><?= e(t('trip.arrived')) ?></span>
            </button>
        </div>

        <div class="amb-trip__actions-row amb-trip__actions-row--cancel">
            <a href="#" id="trip-handover-link" class="amb-trip__btn amb-trip__btn--call">
                <span class="amb-trip__btn-icon" aria-hidden="true">✚</span>
                <span><?= e(t('trip.send_handover')) ?></span>
            </a>

            <button type="button" id="trip-cancel-btn" class="amb-trip__btn amb-trip__btn--cancel">
                <span class="amb-trip__btn-icon" aria-hidden="true">✕</span>
                <span id="trip-cancel-label"><?= e(t('trip.cancel')) ?></span>
            </button>
        </div>
    </section>

    <img
        src="/bedlink/assets/img/ambulance-road.png"
        alt=""
        aria-hidden="true"
        class="amb-trip__decor-img amb-trip__decor-img--road"
    >

</main>

<script src="/bedlink/assets/js/trip.js" defer></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>