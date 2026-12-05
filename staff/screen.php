<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';

requireRole(['ward_nurse', 'doctor', 'coordinator', 'hospital_admin']);

$pageTitle = t('scr.title');
$bodyClass = 'page-er-screen';

require __DIR__ . '/../includes/header.php';
?>

<main
    class="scr-board"
    id="scr-board"
    data-incoming-api="/bedlink/api/incoming.php"
>
    <header class="scr-head">
        <div>
            <p class="scr-eyebrow"><?= e(t('scr.eyebrow')) ?></p>
            <h1 class="scr-title"><?= e(t('scr.title')) ?></h1>
        </div>
        <div class="scr-meta">
            <span class="scr-live-pill" id="scr-status"><?= e(t('scr.live')) ?></span>
            <time class="scr-clock" id="scr-clock" aria-live="off"></time>
        </div>
    </header>

    <section class="scr-summary" aria-label="<?= e(t('scr.summary_label')) ?>">
        <div class="scr-stat">
            <span class="scr-stat__value" id="scr-count-total">0</span>
            <span class="scr-stat__label"><?= e(t('scr.total_inbound')) ?></span>
        </div>
        <div class="scr-stat">
            <span class="scr-stat__value" id="scr-count-pending">0</span>
            <span class="scr-stat__label"><?= e(t('stage.pending')) ?></span>
        </div>
        <div class="scr-stat">
            <span class="scr-stat__value" id="scr-count-accepted">0</span>
            <span class="scr-stat__label"><?= e(t('stage.accepted')) ?></span>
        </div>
    </section>

    <section class="scr-panel" aria-labelledby="scr-list-heading">
        <div class="scr-panel__head">
            <h2 class="scr-panel__title" id="scr-list-heading"><?= e(t('scr.inbound_heading')) ?></h2>
            <span class="scr-panel__note" id="scr-updated-at"></span>
        </div>

        <p class="scr-empty" id="scr-empty" hidden><?= e(t('scr.empty')) ?></p>

        <div class="scr-grid" id="scr-grid" aria-live="polite"></div>
    </section>
</main>

<script>
(() => {
    'use strict';

    const POLL_MS = 5000;
    const board = document.getElementById('scr-board');
    const apiUrl = board?.dataset.incomingApi || '/bedlink/api/incoming.php';

    function formatEta(min) {
        if (min === null || min === undefined || min === '') return '—';
        return typeof t === 'function' ? t('inc.eta_minutes', { min }) : `${min} min`;
    }

    function updateClock() {
        const clockEl = document.getElementById('scr-clock');
        if (!clockEl) return;
        const now = new Date();
        clockEl.textContent = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    }

    function renderScreen(items) {
        const grid = document.getElementById('scr-grid');
        const empty = document.getElementById('scr-empty');
        const totalEl = document.getElementById('scr-count-total');
        const pendingEl = document.getElementById('scr-count-pending');
        const acceptedEl = document.getElementById('scr-count-accepted');
        const updatedEl = document.getElementById('scr-updated-at');

        if (!grid) return;

        const list = Array.isArray(items) ? items : [];
        const acceptedCount = list.filter((x) => x.stage === 'accepted' || x.stage === 'in_transit').length;
        const pendingCount = list.length - acceptedCount;

        if (totalEl) totalEl.textContent = String(list.length);
        if (pendingEl) pendingEl.textContent = String(pendingCount);
        if (acceptedEl) acceptedEl.textContent = String(acceptedCount);
        if (updatedEl) {
            updatedEl.textContent = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        }

        grid.textContent = '';

        if (list.length === 0) {
            if (empty) empty.hidden = false;
            return;
        }
        if (empty) empty.hidden = true;

        list.forEach((item) => {
            const card = document.createElement('article');
            card.className = 'scr-card' + (item.alarm ? ' is-alarm' : '');

            const top = document.createElement('div');
            top.className = 'scr-card__top';

            const unit = document.createElement('h3');
            unit.className = 'scr-card__unit';
            unit.textContent = (item.alarm ? '⚠ ' : '') + (item.unit || `Transfer #${item.transfer_id}`);

            const eta = document.createElement('span');
            eta.className = 'scr-card__eta';
            eta.textContent = formatEta(item.eta_min);

            top.appendChild(unit);
            top.appendChild(eta);

            const details = document.createElement('p');
            details.className = 'scr-card__details';
            details.textContent = item.details || item.triage || item.treatment || '—';

            const foot = document.createElement('div');
            foot.className = 'scr-card__foot';

            const bed = document.createElement('span');
            bed.className = 'scr-card__bed';
            bed.textContent = item.bed_label ? `Bed ${item.bed_label}` : '—';

            const stage = document.createElement('span');
            stage.className = 'scr-card__stage is-' + (item.stage || 'pending');
            stage.textContent = item.stage || 'pending';

            foot.appendChild(bed);
            foot.appendChild(stage);

            card.appendChild(top);
            card.appendChild(details);
            card.appendChild(foot);
            grid.appendChild(card);
        });
    }

    async function refreshScreen() {
        try {
            const res = await api(apiUrl);
            if (res && res.ok && res.data) {
                renderScreen(res.data.incoming);
            }
        } catch (_) {
            // keep last rendered board state on transient network hiccup
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateClock();
        window.setInterval(updateClock, 1000);
        refreshScreen();
        window.setInterval(() => {
            if (!document.hidden) refreshScreen();
        }, POLL_MS);
    });
})();
</script>

<?php require __DIR__ . '/../includes/footer.php'; ?>