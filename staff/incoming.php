<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
requireRole(['ward_nurse', 'doctor', 'midwife', 'hospital_admin']);

$pageTitle = t('inc.title');
$bodyClass = 'page-incoming';

require __DIR__ . '/../includes/header.php';
?>

<main
    class="inc-page"
    id="inc-page"
    data-transfers-api="/bedlink/api/transfers.php"
    data-action-api="/bedlink/api/transfer/action.php"
    data-handover-api="/bedlink/api/handover.php"
    data-mock-url="/bedlink/assets/mock/incoming.json"
>

    <!-- Page Header -->
    <header class="inc-head">
        <span class="inc-head-icon" aria-hidden="true">
            <svg class="inc-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 4v16"/>
                <path d="M2 8h18a2 2 0 0 1 2 2v10"/>
                <path d="M2 17h20"/>
                <path d="M6 8v9"/>
            </svg>
        </span>
        <div>
            <h1 class="inc-title"><?= e(t('inc.title')) ?></h1>
        </div>
    </header>

    <!-- Search & Filter Bar -->
    <section class="inc-filters" aria-label="<?= e(t('inc.filters_label')) ?>">
        <div class="inc-search-wrap">
            <label for="inc-search" class="sr-only"><?= e(t('inc.search_placeholder')) ?></label>
            <input
                type="search"
                id="inc-search"
                class="inc-search"
                placeholder="<?= e(t('inc.search_placeholder')) ?>"
                autocomplete="off"
            >
        </div>

        <div class="inc-filter-group">
            <label for="inc-ward-select" class="inc-filter-label"><?= e(t('bed.ward')) ?></label>
            <select id="inc-ward-select" class="inc-select"></select>
        </div>

        <div class="inc-status-pills" role="group" aria-label="<?= e(t('inc.status_filter_label')) ?>">
            <span class="inc-filter-label"><?= e(t('inc.status_label')) ?></span>
            <button type="button" class="inc-pill-btn is-active" data-status="all" aria-pressed="true"><?= e(t('inc.status_all')) ?></button>
            <button type="button" class="inc-pill-btn" data-status="pending" aria-pressed="false"><?= e(t('stage.pending')) ?></button>
            <button type="button" class="inc-pill-btn" data-status="accepted" aria-pressed="false"><?= e(t('stage.accepted')) ?></button>
        </div>
    </section>

    <!-- Transfers Table Card -->
    <section class="inc-card" aria-labelledby="inc-table-heading">
        <div class="inc-card-head">
            <h2 class="inc-card-title" id="inc-table-heading"></h2>
        </div>

        <p class="inc-empty" id="inc-empty-msg" hidden><?= e(t('inc.no_transfers')) ?></p>

        <div class="inc-table-wrap">
            <table class="inc-table" id="inc-table">
                <thead>
                    <tr>
                        <th scope="col"><?= e(t('inc.col_ambulance')) ?></th>
                        <th scope="col"><?= e(t('inc.col_patient')) ?></th>
                        <th scope="col"><?= e(t('inc.col_condition')) ?></th>
                        <th scope="col"><?= e(t('inc.col_eta')) ?></th>
                        <th scope="col"><?= e(t('inc.col_bed')) ?></th>
                        <th scope="col"><?= e(t('inc.col_action')) ?></th>
                        <th scope="col" class="inc-col-ops"><span class="sr-only"><?= e(t('inc.col_action')) ?></span></th>
                    </tr>
                </thead>
                <tbody id="inc-tbody"></tbody>
            </table>
        </div>

        <footer class="inc-card-foot" id="inc-summary"></footer>
    </section>

    <!-- Row Template -->
    <template id="inc-row-tpl">
        <tr class="inc-row">
            <td class="inc-cell-amb"></td>
            <td class="inc-cell-patient"></td>
            <td class="inc-cell-condition"></td>
            <td class="inc-cell-eta"></td>
            <td class="inc-cell-bed"></td>
            <td class="inc-cell-status">
                <span class="inc-badge"></span>
            </td>
            <td class="inc-cell-ops">
                <button type="button" class="inc-action-btn"></button>
            </td>
        </tr>
    </template>

</main>

<script src="/bedlink/assets/js/incoming.js" defer></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>