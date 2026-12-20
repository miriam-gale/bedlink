<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
require_once __DIR__ . '/../config/db.php';

requireRole(['ward_nurse', 'doctor']);

$w = $pdo->prepare("SELECT ward_id, name FROM wards WHERE hospital_id = ? AND is_active = 1 ORDER BY name");
$w->execute([$_SESSION['hospital_id']]);
$wards = $w->fetchAll();

$pageTitle = t('bb.title');
$bodyClass = 'page-bedboard';

require __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="/bedlink/assets/css/bedboard.css">

<main
    class="bb-page"
    id="bb-page"
    data-beds-api="/bedlink/api/beds.php"
    data-divert-api="/bedlink/api/divert.php"
    data-wards="<?= e(json_encode($wards)) ?>"
>

    <!-- Page Header -->
    <header class="bb-head">
        <span class="bb-head-icon" aria-hidden="true">
            <svg class="bb-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M2 4v16"/>
                <path d="M2 8h18a2 2 0 0 1 2 2v10"/>
                <path d="M2 17h20"/>
                <path d="M6 8v9"/>
            </svg>
        </span>
        <div>
            <h1 class="bb-title"><?= e(t('bb.title')) ?></h1>
            <p class="bb-subtitle" id="bb-hospital-subtitle"><?= e(t('bb.subtitle_default')) ?></p>
        </div>
        <span class="bb-role" id="bb-staff-role">
            <span aria-hidden="true">🛡</span>
            <span id="bb-staff-role-text"><?= e(t('bb.role_badge')) ?></span>
        </span>
    </header>

    <!-- Top Control Bar -->
    <section class="bb-toolbar" aria-label="<?= e(t('bb.controls_label')) ?>">
        <div class="bb-field">
            <label for="bb-ward-select" class="bb-label"><?= e(t('bed.ward')) ?></label>
            <select id="bb-ward-select" class="bb-select" aria-label="<?= e(t('bed.ward')) ?>"></select>
        </div>

        <button type="button" id="bb-scan-qr-btn" class="bb-btn-outline">
            <svg class="bb-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="3" width="7" height="7"/>
                <rect x="14" y="3" width="7" height="7"/>
                <rect x="3" y="14" width="7" height="7"/>
                <path d="M14 14h3v3h-3z"/>
                <path d="M17 17h4v4h-4z"/>
            </svg>
            <span><?= e(t('bb.scan_qr')) ?></span>
        </button>

        <div class="bb-divert">
            <span class="bb-label"><?= e(t('bb.divert_label')) ?></span>
            <button
                type="button"
                class="bb-info"
                id="bb-divert-info"
                aria-label="<?= e(t('bb.divert_hint')) ?>"
                aria-expanded="false"
                aria-controls="bb-divert-tip"
            >i</button>
            <button
                type="button"
                role="switch"
                id="bb-divert-switch"
                class="bb-switch"
                aria-checked="false"
                aria-label="<?= e(t('bb.divert_label')) ?>"
            >
                <span class="bb-knob"></span>
            </button>
            <div class="bb-tip" id="bb-divert-tip" role="tooltip" hidden>
                <?= e(t('bb.divert_hint')) ?>
            </div>
        </div>

        <div class="bb-sync">
            <span id="bb-last-synced"></span>
            <button
                type="button"
                id="bb-refresh-btn"
                class="bb-refresh"
                aria-label="<?= e(t('bb.refresh')) ?>"
                title="<?= e(t('bb.refresh')) ?>"
            >
                <svg class="bb-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 12a9 9 0 1 1-3-6.7L21 8"/>
                    <polyline points="21 3 21 8 16 8"/>
                </svg>
            </button>
        </div>
    </section>

    <!-- 4 Status Summary Cards -->
    <section class="bb-stats" aria-label="<?= e(t('bb.summary_label')) ?>">
        <article class="bb-stat bb-free">
            <span class="bb-stat-ico" aria-hidden="true">
                <svg class="bb-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/>
                </svg>
            </span>
            <div>
                <div class="bb-stat-name"><?= e(t('bb.free_beds')) ?></div>
                <div class="bb-stat-num" id="bb-count-free">0</div>
            </div>
        </article>

        <article class="bb-stat bb-occupied">
            <span class="bb-stat-ico" aria-hidden="true">
                <svg class="bb-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/>
                </svg>
            </span>
            <div>
                <div class="bb-stat-name"><?= e(t('bb.occupied_beds')) ?></div>
                <div class="bb-stat-num" id="bb-count-occupied">0</div>
            </div>
        </article>

        <article class="bb-stat bb-cleaning">
            <span class="bb-stat-ico" aria-hidden="true">
                <svg class="bb-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m14 4 6 6"/><path d="M4 20l8-8"/><path d="M11 7l6 6-5 5-6-6z"/>
                </svg>
            </span>
            <div>
                <div class="bb-stat-name"><?= e(t('bed.cleaning')) ?></div>
                <div class="bb-stat-num" id="bb-count-cleaning">0</div>
            </div>
        </article>

        <article class="bb-stat bb-held">
            <span class="bb-stat-ico" aria-hidden="true">
                <svg class="bb-ico" viewBox="0 0 24 24" fill="currentColor">
                    <path d="M3 16v-5l2-5h10l2 3h4v7h-2a2.5 2.5 0 0 1-5 0H9a2.5 2.5 0 0 1-5 0H3z"/>
                </svg>
            </span>
            <div>
                <div class="bb-stat-name"><?= e(t('bb.held_ambulance')) ?></div>
                <div class="bb-stat-num" id="bb-count-held">0</div>
            </div>
        </article>
    </section>

    <!-- Main Workspace: Left Bed Grid + Right Inspector Panel -->
    <div class="bb-layout">

        <!-- Left Card: Ward Heading, Legend, Bed Tiles -->
        <section class="bb-board" aria-labelledby="bb-ward-heading">
            <div class="bb-board-head">
                <h2 class="bb-board-title" id="bb-ward-heading"></h2>
                <ul class="bb-legend" aria-label="<?= e(t('bb.legend_label')) ?>">
                    <li>
                        <span class="bb-dot bb-free" aria-hidden="true"></span>
                        <span><?= e(t('bed.free')) ?></span>
                    </li>
                    <li>
                        <span class="bb-dot bb-occupied" aria-hidden="true"></span>
                        <span><?= e(t('bed.occupied')) ?></span>
                    </li>
                    <li>
                        <span class="bb-dot bb-cleaning" aria-hidden="true"></span>
                        <span><?= e(t('bed.cleaning')) ?></span>
                    </li>
                    <li>
                        <span class="bb-dot bb-held" aria-hidden="true"></span>
                        <span><?= e(t('bb.held_locked')) ?></span>
                    </li>
                </ul>
            </div>

            <p class="bb-message" id="bb-empty-msg" hidden><?= e(t('bb.no_beds')) ?></p>
            <div class="bb-grid" id="bb-bed-grid" role="list"></div>
        </section>

        <!-- Right Card: Selected Bed Inspector -->
        <aside class="bb-panel" id="bb-inspector" aria-label="<?= e(t('bb.inspector_label')) ?>">
            <p class="bb-panel-empty" id="bb-panel-empty" hidden><?= e(t('bb.select_bed_hint')) ?></p>

            <div id="bb-panel-body">
                <div class="bb-panel-head">
                    <h2 id="bb-insp-title"></h2>
                    <button
                        type="button"
                        id="bb-insp-close"
                        class="bb-close"
                        aria-label="<?= e(t('ui.close')) ?>"
                    >&times;</button>
                </div>

                <p class="bb-current">
                    <span><?= e(t('bb.current_status')) ?></span>
                    <span class="bb-pill" id="bb-insp-status-pill"></span>
                </p>

                <p class="bb-locked" id="bb-insp-locked-note" hidden></p>

                <h3 class="bb-update-title">
                    <?= e(t('bb.update_status_main')) ?>
                    <span><?= e(t('bb.update_status_note')) ?></span>
                </h3>

                <div class="bb-choices" id="bb-insp-actions">
                    <button type="button" class="bb-choice bb-free" data-status="free">
                        <svg class="bb-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/>
                        </svg>
                        <span><?= e(t('bed.free')) ?></span>
                    </button>

                    <button type="button" class="bb-choice bb-occupied" data-status="occupied">
                        <svg class="bb-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/>
                        </svg>
                        <span><?= e(t('bed.occupied')) ?></span>
                    </button>

                    <button type="button" class="bb-choice bb-cleaning" data-status="cleaning">
                        <svg class="bb-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="m14 4 6 6"/><path d="M4 20l8-8"/><path d="M11 7l6 6-5 5-6-6z"/>
                        </svg>
                        <span><?= e(t('bed.cleaning')) ?></span>
                    </button>
                </div>

                <!-- Saved / Error Feedback Bar (Undo hidden until api/audit/undo.php exists) -->
                <div class="bb-saved" id="bb-saved-box" role="status" aria-live="polite" hidden>
                    <span class="bb-saved-msg">
                        <span class="bb-saved-badge" id="bb-saved-badge" aria-hidden="true">✓</span>
                        <span id="bb-saved-text"></span>
                    </span>
                    <button type="button" id="bb-undo-btn" class="bb-undo" hidden>
                        <span aria-hidden="true">↺</span>
                        <span><?= e(t('bb.undo')) ?></span>
                    </button>
                </div>
            </div>
        </aside>

    </div>

    <!-- QR Quick Lookup Dialog -->
    <dialog class="bb-qr" id="bb-qr-dialog">
        <form method="dialog" class="bb-qr-form" id="bb-qr-form">
            <h2><?= e(t('bb.scan_qr')) ?></h2>
            <label for="bb-qr-input" class="bb-label"><?= e(t('bb.qr_prompt')) ?></label>
            <input type="text" id="bb-qr-input" class="bb-qr-input" autocomplete="off">
            <p class="bb-qr-error" id="bb-qr-error" hidden><?= e(t('bb.qr_not_found')) ?></p>
            <div class="bb-qr-actions">
                <button type="button" id="bb-qr-cancel" class="bb-btn-outline"><?= e(t('ui.close')) ?></button>
                <button type="submit" class="btn btn--primary"><?= e(t('bb.qr_find')) ?></button>
            </div>
        </form>
    </dialog>

    <!-- Bed Tile Template -->
    <template id="bb-bed-tile-tpl">
        <button type="button" class="bb-bed" role="listitem">
            <svg class="bb-ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2 4v16"/><path d="M2 8h18a2 2 0 0 1 2 2v10"/><path d="M2 17h20"/><path d="M6 8v9"/>
            </svg>
            <span class="bb-bed-body">
                <span class="bb-bed-name"></span>
                <span class="bb-pill">
                    <span class="bb-pill-text"></span>
                    <svg class="bb-lock" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" hidden>
                        <path d="M17 9h-1V7a4 4 0 0 0-8 0v2H7a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2v-8a2 2 0 0 0-2-2zm-7-2a2 2 0 1 1 4 0v2h-4V7z"/>
                    </svg>
                </span>
                <span class="bb-bed-sub" hidden></span>
            </span>
        </button>
    </template>

</main>

<script src="/bedlink/assets/js/bedboard.js" defer></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>