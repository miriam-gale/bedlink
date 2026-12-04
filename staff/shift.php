<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
requireRole(['ward_nurse', 'doctor', 'midwife', 'hospital_admin']);

$pageTitle = t('shf.title');
$bodyClass = 'page-shift';

require __DIR__ . '/../includes/header.php';
?>

<main
    class="shf-page"
    id="shf-page"
    data-shifts-api="/bedlink/api/shifts.php"
    data-shift-request-api="/bedlink/api/shift/request.php"
    data-mock-url="/bedlink/assets/mock/shifts.json"
>

    <!-- Page Header -->
    <header class="shf-head">
        <div>
            <h1 class="shf-title"><?= e(t('shf.title')) ?></h1>
            <p class="shf-subtitle"><?= e(t('shf.subtitle')) ?></p>
        </div>

        <button type="button" id="shf-time-off-btn" class="shf-btn-primary">
            <?= e(t('shf.request_time_off')) ?>
        </button>
    </header>

    <!-- Main Shift Workspace -->
    <div class="shf-layout">

        <!-- Left Column: Current Shift Team -->
        <section class="shf-card shf-current-card" aria-labelledby="shf-current-title">
            <h2 class="shf-card-title" id="shf-current-title"></h2>
            <ul class="shf-member-list" id="shf-current-list"></ul>
        </section>

        <!-- Right Column: Upcoming Shift + Schedule Calendar -->
        <div class="shf-right-col">
            <section class="shf-card shf-upcoming-card" aria-labelledby="shf-upcoming-title">
                <h2 class="shf-card-title" id="shf-upcoming-title"></h2>
                <ul class="shf-member-list" id="shf-upcoming-list"></ul>
            </section>

            <section class="shf-card shf-cal-card" aria-labelledby="shf-cal-title">
                <div class="shf-cal-top">
                    <div class="shf-cal-intro">
                        <h2 class="shf-card-title" id="shf-cal-title"><?= e(t('shf.calendar_title')) ?></h2>
                        <p class="shf-cal-desc" id="shf-cal-desc"><?= e(t('shf.calendar_desc')) ?></p>
                    </div>

                    <div class="shf-cal-actions">
                        <button type="button" id="shf-change-btn" class="shf-btn-primary">
                            <?= e(t('shf.request_shift_change')) ?>
                        </button>
                        <button type="button" id="shf-swap-btn" class="shf-btn-primary">
                            <?= e(t('shf.swap_colleague')) ?>
                        </button>
                    </div>
                </div>

                <div class="shf-cal-grid" id="shf-cal-grid" role="grid" aria-label="<?= e(t('shf.calendar_title')) ?>"></div>
            </section>
        </div>

    </div>

    <!-- Shift Request Dialog -->
    <dialog class="shf-dialog" id="shf-dialog">
        <form method="dialog" class="shf-dialog-form" id="shf-dialog-form">
            <h2 id="shf-dialog-title"></h2>

            <label for="shf-dialog-day" class="shf-label"><?= e(t('shf.field_day')) ?></label>
            <select id="shf-dialog-day" class="shf-select"></select>

            <label for="shf-dialog-note" class="shf-label"><?= e(t('shf.field_note')) ?></label>
            <input type="text" id="shf-dialog-note" class="shf-input" autocomplete="off">

            <div class="shf-dialog-actions">
                <button type="button" id="shf-dialog-cancel" class="shf-btn-secondary"><?= e(t('ui.close')) ?></button>
                <button type="submit" class="shf-btn-primary"><?= e(t('shf.submit_request')) ?></button>
            </div>
        </form>
    </dialog>

    <!-- Member Item Template -->
    <template id="shf-member-tpl">
        <li class="shf-member-item">
            <span class="shf-avatar" aria-hidden="true">👤</span>
            <span class="shf-member-info">
                <span class="shf-member-name"></span>
            </span>
            <span class="shf-presence">
                <span class="shf-presence-dot" aria-hidden="true"></span>
                <span class="shf-presence-text"></span>
            </span>
        </li>
    </template>

</main>

<script src="/bedlink/assets/js/shift.js" defer></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>