<?php
// driver/index.php (Mimi): the community driver's page (taxi, okada, tro-tro drivers who bring patients in).
// Same idea as the ambulance page, made simple for someone with no medical training:
//   - "call 112 first" warning      - no blood request (a taxi can't carry blood)
//   - no medical handover           - instead, tick what you can SEE in plain words
// It reuses ambulance.js (GPS + form) -> ambulance/results.php -> api/hold.php -> ambulance/trip.php.
// api/hold.php saves a driver's hold as type 'community_ride' with the ticks in transfers.observations.
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
require_once __DIR__ . '/../config/db.php';
requireRole(['community_driver']);

// Already on a trip? Offer the way back to it instead of starting a second one.
$st = $pdo->prepare("SELECT transfer_id FROM transfers
                     WHERE from_user_id = ? AND stage IN ('pending', 'accepted', 'in_transit')
                     ORDER BY transfer_id DESC LIMIT 1");
$st->execute([(int)$_SESSION['user_id']]);
$activeTrip = (int)$st->fetchColumn();
$arrived    = isset($_GET['arrived']);

// The 8 things a driver can tick (codes in SEEN_CODES, words in lang/*.php as seen.<code>)
$seenIcons = [
    'bleeding'  => '<path d="M12 2s6 7 6 12a6 6 0 0 1-12 0c0-5 6-12 6-12Z"/>',
    'labour'    => '<circle cx="12" cy="5" r="3"/><path d="M8 22v-5a4 4 0 0 1 8 0v5"/><path d="M8 13l4 3 4-3"/>',
    'breathing' => '<path d="M12 4v8M8 8c-3 0-5 3-5 7 0 3 2 5 4 5s3-2 3-4V9M16 8c3 0 5 3 5 7 0 3-2 5-4 5s-3-2-3-4V9"/>',
    'accident'  => '<path d="M5 17h14l-2-6H7l-2 6Z"/><circle cx="8" cy="18" r="2"/><circle cx="16" cy="18" r="2"/><path d="M12 3v4M9 5l1.5 2M15 5l-1.5 2"/>',
    'child'     => '<circle cx="12" cy="6" r="3"/><path d="M7 21v-6a5 5 0 0 1 10 0v6"/>',
    'fever'     => '<path d="M14 14.8V5a2 2 0 0 0-4 0v9.8a4 4 0 1 0 4 0Z"/><path d="M12 9v7"/>',
    'pain'      => '<circle cx="12" cy="12" r="9"/><path d="M8 16s1.5-2 4-2 4 2 4 2M9 9l1 1M15 9l-1 1"/>',
    'very_weak' => '<path d="M3 21h18"/><path d="M5 21v-4h14v4"/><circle cx="8" cy="12" r="2"/><path d="M10 13h8"/>',
];

$pageTitle = t('drv.title');
$bodyClass = 'dark page-driver';
require __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="/bedlink/assets/css/driver.css">

<main class="container amb drv-page">

    <header class="drv-head">
        <h1><?= e(t('drv.title')) ?></h1>
        <p><?= e(t('drv.subtitle')) ?></p>
    </header>

    <?php if ($arrived): ?>
        <p class="banner banner--ok" role="status"><?= e(t('drv.arrived_ok')) ?></p>
    <?php endif; ?>

    <?php if ($activeTrip): ?>
        <p class="banner banner--warn drv-active" role="status">
            <span><?= e(t('drv.active_trip')) ?></span>
            <a class="btn btn--primary" href="/bedlink/ambulance/trip.php?transfer_id=<?= $activeTrip ?>"><?= e(t('drv.back_to_trip')) ?></a>
        </p>
    <?php endif; ?>

    <!-- Safety first: some patients need an ambulance, not a car -->
    <section class="drv-112" role="note" aria-labelledby="drv-112-title">
        <h2 id="drv-112-title"><?= e(t('drv.112_title')) ?></h2>
        <p><?= e(t('drv.112_text')) ?></p>
        <a class="btn drv-112__call" href="tel:112"><?= e(t('help.call112')) ?></a>
    </section>

    <!-- Where you are (filled by ambulance.js) -->
    <p id="gps-line" class="gps" aria-live="polite"><?= e(t('amb.gps_wait')) ?></p>
    <div id="town-box" hidden>
        <label for="town"><?= e(t('amb.choose_town')) ?></label>
        <input id="town" type="text" list="towns" autocomplete="off" placeholder="<?= e(t('amb.town')) ?>">
        <datalist id="towns"></datalist>
    </div>

    <form id="amb-form">
        <input type="hidden" id="lat">
        <input type="hidden" id="lng">

        <!-- 1. What kind of care -->
        <fieldset class="chips amb-ward-chips">
            <legend><?= e(t('drv.ward')) ?></legend>
            <label>
                <input type="radio" name="ward" value="emergency" checked>
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 20V8h3v8h15v4H3Z"/><path d="M7 12h14M7 8h14M12 4h4M14 2v4"/></svg>
                <span><?= e(t('ward.emergency')) ?></span>
            </label>
            <label>
                <input type="radio" name="ward" value="maternity">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="5" r="3"/><path d="M8 22v-5a4 4 0 0 1 8 0v5"/><path d="M8 13l4 3 4-3"/><path d="M17 8c2 0 3 1 3 3"/></svg>
                <span><?= e(t('ward.maternity')) ?></span>
            </label>
            <label>
                <input type="radio" name="ward" value="children">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="8" cy="7" r="3"/><circle cx="17" cy="7" r="3"/><path d="M2 21v-2a6 6 0 0 1 12 0v2"/><path d="M14 14a6 6 0 0 1 8 5v2"/></svg>
                <span><?= e(t('ward.children')) ?></span>
            </label>
        </fieldset>

        <!-- 2. What you can see (optional, plain words, goes to the hospital) -->
        <fieldset class="chips drv-seen-chips">
            <legend><?= e(t('drv.seen')) ?></legend>
            <p class="drv-hint"><?= e(t('drv.seen_hint')) ?></p>
            <?php foreach (SEEN_CODES as $code): ?>
                <label>
                    <input type="checkbox" name="seen" value="<?= e($code) ?>">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><?= $seenIcons[$code] ?? '' ?></svg>
                    <span><?= e(t('seen.' . $code)) ?></span>
                </label>
            <?php endforeach; ?>
        </fieldset>

        <button class="btn btn-big btn--primary" type="submit"><?= e(t('drv.find')) ?></button>
    </form>
</main>

<script src="/bedlink/assets/js/ambulance.js" defer></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
