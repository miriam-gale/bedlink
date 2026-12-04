<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
requireRole(['ambulance_crew', 'doctor', 'midwife', 'coordinator']);   // same roles as api/trip.php

$pageTitle = t('ho.title');
$bodyClass = 'dark';

require __DIR__ . '/../includes/header.php';
?>

<main class="container amb-handover" id="ho-page">

    <!-- Page Header -->
    <header class="amb-ho-header">
        <div class="amb-ho-header__icon" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                <path d="M11 17a1 1 0 0 1 2 0c0 .5-.34 3-.5 4.5a.5.5 0 0 1-1 0c-.16-1.5-.5-4-.5-4.5Z"/>
                <path d="M14 14.176a2 2 0 1 1-2.828 2.828l-3.6-3.6a2 2 0 1 1 2.828-2.828l3.6 3.6Z"/>
                <path d="m15 6 2-2a2.83 2.83 0 0 1 4 4l-7 7"/>
                <path d="M9 6 7 4a2.83 2.83 0 0 0-4 4l3.5 3.5"/>
                <path d="m12 6 3 3"/>
            </svg>
        </div>
        <div class="amb-ho-header__divider" aria-hidden="true"></div>
        <div class="amb-ho-header__text">
            <h1><?= e(t('ho.title')) ?></h1>
            <p><?= e(t('ho.subtitle')) ?></p>
        </div>
    </header>

    <!-- Green Success Banner -->
    <section class="amb-ho-banner" role="status" aria-live="polite">
        <div class="amb-ho-banner__left">
            <span class="amb-ho-check-badge" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </span>
            <div>
                <h2 class="amb-ho-banner__title"><?= e(t('ho.held_title')) ?></h2>
                <p class="amb-ho-banner__sub"><?= e(t('ho.held_sub')) ?></p>
            </div>
        </div>
        <div class="amb-ho-banner__ref">
            <?= e(t('ho.reference')) ?>: <strong id="ho-trip-ref"></strong>
        </div>
    </section>

    <!-- Two-Column Details Grid -->
    <section class="amb-ho-grid" aria-label="<?= e(t('ho.transfer_details')) ?>">

        <!-- Left Card: Hospital Details -->
        <article class="amb-ho-card">
            <div class="amb-ho-card__head">
                <span class="amb-ho-card__head-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 21h18"/>
                        <path d="M5 21V7l8-4v18"/>
                        <path d="M19 21V11l-6-4"/>
                        <path d="M9 9v.01"/><path d="M9 12v.01"/><path d="M9 15v.01"/><path d="M9 18v.01"/>
                    </svg>
                </span>
                <h3><?= e(t('ho.hospital_details')) ?></h3>
            </div>

            <div class="amb-ho-hospital">
                <img
                    class="amb-ho-hospital__img"
                    src="/bedlink/assets/img/hospitals/hospital-placeholder.jpg"
                    alt="<?= e(t('ho.hospital_img_alt')) ?>"
                >
                <div class="amb-ho-hospital__info">
                    <h4 id="ho-trip-hospital" class="amb-ho-hospital__name"></h4>
                    <p class="amb-ho-hospital__town">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/>
                        </svg>
                        <span id="ho-trip-town"></span>
                    </p>

                    <div class="amb-ho-hospital__stats">
                        <div class="amb-ho-stat">
                            <span class="amb-ho-stat__icon amb-ho-stat__icon--bed" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/>
                                </svg>
                            </span>
                            <div>
                                <span class="amb-ho-stat__label"><?= e(t('ho.beds_reserved')) ?></span>
                                <strong id="ho-trip-bed" class="amb-ho-stat__value"><?= e(t('bed.held')) ?></strong>
                            </div>
                        </div>

                        <div class="amb-ho-stat">
                            <span class="amb-ho-stat__icon amb-ho-stat__icon--blood" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/>
                                </svg>
                            </span>
                            <div>
                                <span class="amb-ho-stat__label"><?= e(t('ho.blood_reserved')) ?></span>
                                <strong id="ho-trip-blood" class="amb-ho-stat__value"><?= e(t('amb.no_blood')) ?></strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </article>

        <!-- Right Card: Patient Details -->
        <article class="amb-ho-card">
            <div class="amb-ho-card__head">
                <span class="amb-ho-card__head-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 12a5 5 0 1 0-5-5 5 5 0 0 0 5 5zm0 2c-4.33 0-8 2.17-8 5v1h16v-1c0-2.83-3.67-5-8-5z"/>
                    </svg>
                </span>
                <h3><?= e(t('ho.patient_details')) ?></h3>
            </div>

            <dl class="amb-ho-patient-list">
                <div class="amb-ho-patient-row">
                    <dt>
                        <span class="amb-ho-row-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12zm0 2c-3.89 0-7 1.95-7 4.5V20h14v-1.5c0-2.55-3.11-4.5-7-4.5z"/>
                            </svg>
                        </span>
                        <?= e(t('ho.patient_id')) ?>
                    </dt>
                    <dd id="ho-patient-id"></dd>
                </div>

                <div class="amb-ho-patient-row">
                    <dt>
                        <span class="amb-ho-row-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/>
                            </svg>
                        </span>
                        <?= e(t('bed.ward')) ?>
                    </dt>
                    <dd id="ho-trip-ward"><?= e(t('ward.emergency')) ?></dd>
                </div>

                <div class="amb-ho-patient-row">
                    <dt>
                        <span class="amb-ho-row-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2a10 10 0 1 0 10 10A10 10 0 0 0 12 2zm5 11h-4v4h-2v-4H7v-2h4V7h2v4h4z"/>
                            </svg>
                        </span>
                        <?= e(t('ho.services')) ?>
                    </dt>
                    <dd id="ho-trip-services"><?= e(t('svc.ct_scan')) ?>, <?= e(t('svc.trauma_surgery')) ?></dd>
                </div>

                <div class="amb-ho-patient-row">
                    <dt>
                        <span class="amb-ho-row-icon amb-ho-row-icon--blood" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/>
                            </svg>
                        </span>
                        <?= e(t('amb.blood_type')) ?>
                    </dt>
                    <dd id="ho-blood-type"><?= e(t('amb.no_blood')) ?></dd>
                </div>
            </dl>
        </article>

    </section>

    <!-- Bottom Three-Column Status Strip -->
    <section class="amb-ho-strip" aria-label="<?= e(t('ho.summary_status')) ?>">
        <div class="amb-ho-strip__item">
            <span class="amb-ho-strip__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <polyline points="12 7 12 12 15 14"/>
                </svg>
            </span>
            <div>
                <span class="amb-ho-strip__label"><?= e(t('ho.handover_time')) ?></span>
                <strong id="ho-handover-time" class="amb-ho-strip__value"><?= e(t('ho.eta_live')) ?></strong>
                <span id="ho-trip-eta" class="amb-ho-strip__sub"></span>
            </div>
        </div>

        <div class="amb-ho-strip__item">
            <span class="amb-ho-check-badge amb-ho-check-badge--sm" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </span>
            <div>
                <span class="amb-ho-strip__label"><?= e(t('ho.status_label')) ?></span>
                <span id="ho-trip-status" class="amb-ho-status-pill"><?= e(t('stage.accepted')) ?></span>
            </div>
        </div>

        <div class="amb-ho-strip__item">
            <span class="amb-ho-strip__icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 18v-6a9 9 0 0 1 18 0v6"/>
                    <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/>
                </svg>
            </span>
            <div>
                <span class="amb-ho-strip__label"><?= e(t('ho.coordinator_alert')) ?></span>
                <strong id="ho-coordinator-alert" class="amb-ho-strip__value"><?= e(t('tick.sent')) ?></strong>
            </div>
        </div>
    </section>

    <!-- Send the clinical handover. Shown only while the trip is still on its way:
         api/handover.php refuses it after arrival. handover.js un-hides this card. -->
    <p id="ho-last-sent" class="amb-ho-hint"></p>

    <section class="amb-ho-card amb-ho-form-card" id="ho-send-card" hidden>
        <div class="amb-ho-card__head">
            <h3><?= e(t('ho.form_title')) ?></h3>
        </div>
        <p class="amb-ho-hint"><?= e(t('ho.no_names')) ?></p>

        <form id="ho-form" class="amb-ho-form" novalidate>
            <input type="hidden" id="ho-ward">
            <input type="hidden" id="ho-blood">
            <input type="hidden" id="ho-eta">

            <div class="amb-ho-form__row">
                <label class="amb-ho-field">
                    <span><?= e(t('ho.age')) ?></span>
                    <input type="number" id="ho-age" min="0" max="120" inputmode="numeric">
                </label>
                <label class="amb-ho-field">
                    <span><?= e(t('ho.sex')) ?></span>
                    <select id="ho-sex">
                        <option value="unknown"><?= e(t('ho.sex_unknown')) ?></option>
                        <option value="female"><?= e(t('ho.sex_female')) ?></option>
                        <option value="male"><?= e(t('ho.sex_male')) ?></option>
                    </select>
                </label>
            </div>

            <label class="amb-ho-field">
                <span><?= e(t('ho.complaint')) ?></span>
                <textarea id="ho-complaint" rows="3" maxlength="1500"></textarea>
            </label>

            <fieldset class="amb-ho-triage">
                <legend><?= e(t('ho.triage')) ?> <span id="ho-triage-preview" class="amb-ho-status-pill"></span></legend>
                <?php foreach (['red', 'yellow', 'green'] as $lvl): ?>
                    <label class="amb-ho-triage__opt amb-ho-triage__opt--<?= $lvl ?>">
                        <input type="radio" name="triage_level" value="<?= $lvl ?>">
                        <span><?= e(t('triage.' . $lvl)) ?></span>
                    </label>
                <?php endforeach; ?>
            </fieldset>

            <fieldset class="amb-ho-vitals">
                <legend><?= e(t('ho.vitals')) ?></legend>
                <label class="amb-ho-field"><span><?= e(t('ho.pulse')) ?></span><input type="number" id="ho-pulse" min="20" max="250" inputmode="numeric"></label>
                <label class="amb-ho-field"><span><?= e(t('ho.bp')) ?></span><input type="text" id="ho-bp" placeholder="120/80" inputmode="numeric" maxlength="9"></label>
                <label class="amb-ho-field"><span><?= e(t('ho.resp')) ?></span><input type="number" id="ho-resp" min="4" max="80" inputmode="numeric"></label>
                <label class="amb-ho-field"><span><?= e(t('ho.spo2')) ?></span><input type="number" id="ho-spo2" min="40" max="100" inputmode="numeric"></label>
                <label class="amb-ho-field"><span><?= e(t('ho.temp')) ?></span><input type="number" id="ho-temp" min="25" max="45" step="0.1" inputmode="decimal"></label>
                <label class="amb-ho-field"><span><?= e(t('ho.gcs')) ?></span><input type="number" id="ho-gcs" min="3" max="15" inputmode="numeric"></label>
            </fieldset>

            <label class="amb-ho-field">
                <span><?= e(t('ho.treatment')) ?></span>
                <input type="text" id="ho-treatments" maxlength="255">
            </label>

            <p id="ho-draft-status" class="amb-ho-draft" hidden></p>

            <div class="amb-ho-form__actions">
                <a href="#" id="ho-back-trip" class="amb-ho-btn amb-ho-btn--secondary" hidden><?= e(t('ho.back_to_trip')) ?></a>
                <button type="button" id="ho-retry-draft" class="amb-ho-btn amb-ho-btn--secondary" hidden><?= e(t('ho.retry_send')) ?></button>
                <button type="button" id="ho-send-btn" class="amb-ho-btn amb-ho-btn--primary"><?= e(t('ho.send')) ?></button>
            </div>
        </form>
    </section>

    <!-- Bottom Action Buttons -->
    <div class="amb-ho-actions">
        <button type="button" class="amb-ho-btn amb-ho-btn--arrived" id="ho-arrive-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
            <span><?= e(t('trip.arrived')) ?></span>
        </button>

        <button type="button" class="amb-ho-btn amb-ho-btn--cancel" id="ho-cancel-btn">
            <span><?= e(t('trip.cancel')) ?></span>
        </button>

        <button type="button" class="amb-ho-btn amb-ho-btn--secondary" id="ho-print-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="6 9 6 2 18 2 18 9"/>
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                <rect x="6" y="14" width="12" height="8"/>
            </svg>
            <span><?= e(t('ho.print_summary')) ?></span>
        </button>

        <a href="/bedlink/ambulance/index.php" class="amb-ho-btn amb-ho-btn--primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polyline points="20 6 9 17 4 12"/>
            </svg>
            <span><?= e(t('ho.return_dashboard')) ?></span>
        </a>
    </div>

</main>

<script src="/bedlink/assets/js/handover.js" defer></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>