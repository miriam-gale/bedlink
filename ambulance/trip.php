<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';

requireRole([
    'ambulance_crew',
    'doctor',
    'midwife',
    'coordinator',
    'community_driver'
]);

// Community drivers use the same trip page, without the medical handover (they are not trained for it)
$isDriver = ($_SESSION['role'] ?? '') === 'community_driver';
$homeUrl  = $isDriver ? '/bedlink/driver/' : '/bedlink/ambulance/index.php';

$pageTitle = t('trip.title');
$bodyClass = 'dark';

$transferId = filter_input(
    INPUT_GET,
    'transfer_id',
    FILTER_VALIDATE_INT
);

if (!$transferId || $transferId < 1) {
    header('Location: ' . $homeUrl);
    exit;
}

function tripEscape($value): string
{
    return htmlspecialchars(
        (string) $value,
        ENT_QUOTES,
        'UTF-8'
    );
}

require_once __DIR__ . '/../includes/header.php';
?>

<main
    class="container amb-trip"
    id="trip-page"
    data-transfer-id="<?= tripEscape($transferId) ?>"
    data-trip-api="/bedlink/api/trip.php"
    data-transfer-api="/bedlink/api/transfer.php"
    data-hold-api="/bedlink/api/hold.php"
    data-location-api="/bedlink/api/location.php"
    data-home="<?= tripEscape($homeUrl) ?>"
    data-driver="<?= $isDriver ? '1' : '0' ?>"
>
    <header class="amb-trip__header">
        <div>
            <p class="amb-trip__eyebrow">
                <?= t('trip.title') ?>
            </p>

            <h1>
                <?= t('trip.held_for') ?>
            </h1>
        </div>

        <div
            class="amb-trip__timer"
            id="trip-timer-box"
        >
            <span id="trip-timer-caption">
                <?= t('trip.held_for') ?>
            </span>

            <strong id="trip-countdown">
                --:--
            </strong>
        </div>
    </header>

    <section
        class="amb-trip__hospital"
        aria-labelledby="trip-hospital-name"
    >
        <p>
            <?= t('trip.hospital') ?>
        </p>

        <h2 id="trip-hospital-name">
            <?= t('trip.loading') ?>
        </h2>

        <p id="trip-bed-label">
            <?= t('trip.loading') ?>
        </p>

        <div class="amb-trip__actions">
            <a
                class="amb-trip__button"
                id="trip-navigate-link"
                href="#"
                target="_blank"
                rel="noopener"
            >
                <?= t('trip.navigate') ?>
            </a>

            <a
                class="amb-trip__button"
                id="trip-call-link"
                href="tel:112"
            >
                <?= t('trip.call_hospital') ?>
            </a>
        </div>
    </section>

    <section
        class="amb-trip__journey"
        aria-labelledby="trip-journey-title"
    >
        <h2 id="trip-journey-title">
            <?= t('trip.live_journey') ?>
        </h2>

        <div class="amb-trip__journey-status">
            <span id="trip-gps-status">
                <?= t('trip.waiting_for_gps') ?>
            </span>
        </div>

        <div class="amb-trip__journey-details">
            <div>
                <span><?= t('trip.current_location') ?></span>
                <strong id="trip-current-location">
                    --
                </strong>
            </div>

            <div>
                <span><?= t('trip.distance_remaining') ?></span>
                <strong id="trip-distance">
                    --
                </strong>
            </div>

            <div>
                <span><?= t('trip.estimated_arrival') ?></span>
                <strong id="trip-local-eta">
                    --
                </strong>
            </div>
        </div>

        <p id="trip-location-note">
            <?= t('trip.location_note') ?>
        </p>
    </section>

    <section class="amb-trip__progress">
        <h2>
            <?= t('trip.progress') ?>
        </h2>

        <ol id="trip-stages">
            <li class="amb-trip__stage">
                <?= t('trip.stage_pending') ?>
            </li>

            <li class="amb-trip__stage">
                <?= t('trip.stage_accepted') ?>
            </li>

            <li class="amb-trip__stage">
                <?= t('trip.stage_in_transit') ?>
            </li>

            <li class="amb-trip__stage">
                <?= t('trip.stage_arrived') ?>
            </li>
        </ol>
    </section>

    <section
        class="amb-trip__alert"
        id="trip-alert-box"
        hidden
    >
        <p id="trip-alert-text"></p>

        <button
            type="button"
            id="trip-hold-instead-btn"
            hidden
        >
            <span id="trip-hold-instead-label"></span>
        </button>
    </section>

    <?php if (!$isDriver): ?>
    <section class="amb-trip__handover">
        <h2>
            <?= t('trip.handover_status') ?>
        </h2>

        <ul id="trip-handover-ticks">
            <li
                class="amb-trip__tick is-pending"
                data-tick="sent"
            >
                <span class="amb-trip__tick-mark"></span>
                <?= t('trip.tick_sent') ?>
            </li>

            <li
                class="amb-trip__tick is-pending"
                data-tick="seen"
            >
                <span class="amb-trip__tick-mark"></span>
                <?= t('trip.tick_seen') ?>
            </li>

            <li
                class="amb-trip__tick is-pending"
                data-tick="ready"
            >
                <span class="amb-trip__tick-mark"></span>
                <?= t('trip.tick_ready') ?>
            </li>
        </ul>
    </section>
    <?php endif; ?>

    <section class="amb-trip__controls">
        <button
            type="button"
            class="amb-trip__button amb-trip__button--primary"
            id="trip-start-btn"
        >
            <?= t('trip.start_trip') ?>
        </button>

        <button
            type="button"
            class="amb-trip__button"
            id="trip-arrived-btn"
            hidden
        >
            <?= t('trip.mark_arrived') ?>
        </button>

<?php if (!$isDriver): ?>
        <a
            class="amb-trip__button"
            id="trip-handover-link"
            href="/bedlink/ambulance/handover.php?transfer_id=<?= tripEscape($transferId) ?>"
            hidden
        >
            <?= t('trip.go_handover') ?>
        </a>
        <?php endif; ?>

        <button
            type="button"
            class="amb-trip__button amb-trip__button--danger"
            id="trip-cancel-btn"
        >
            <?= t('trip.cancel_trip') ?>
        </button>
    </section>

    <p
        class="amb-trip__message"
        id="trip-message"
        role="status"
        aria-live="polite"
    ></p>
</main>

<script src="/bedlink/assets/js/trip.js" defer></script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>