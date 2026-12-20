/* BedLink Hospital Staff Bed Board (STF-01) */

(() => {
    'use strict';

    const STATUS_KEYS = {
        free: 'bed.free',
        occupied: 'bed.occupied',
        cleaning: 'bed.cleaning',
        held: 'bed.held'
    };

    const POLL_INTERVAL_MS = 10000;

    const state = {
        hospitalName: '',
        staffRole: '',
        wards: [],
        selectedWardId: null,
        beds: [],
        counts: null,
        selectedBedId: null,
        diverting: false,
        lastSyncedAt: null,
        feedback: null, // { bedId, type: 'saved' | 'error', text }
        busy: false
    };

    let pollTimer = null;

    function getRoot() {
        return document.getElementById('bb-page');
    }

    function getEndpoints() {
        const root = getRoot();
        return {
            bedsApi: root?.dataset.bedsApi || '/bedlink/api/beds.php',
            divertApi: root?.dataset.divertApi || '/bedlink/api/divert.php'
        };
    }

    function loadInitialWards() {
        const root = getRoot();
        if (!root || !root.dataset.wards) return [];
        try {
            const parsed = JSON.parse(root.dataset.wards);
            return Array.isArray(parsed) ? parsed : [];
        } catch (_) {
            return [];
        }
    }

    function setText(id, value) {
        const el = document.getElementById(id);
        if (el && value !== undefined && value !== null) {
            el.textContent = String(value);
        }
    }

    function formatTimeNow(dateObj = new Date()) {
        return dateObj.toLocaleTimeString([], {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
    }

    function formatSyncDate(dateObj = new Date()) {
        const datePart = dateObj.toLocaleDateString([], {
            day: '2-digit',
            month: 'short',
            year: 'numeric'
        });
        return `${datePart}, ${formatTimeNow(dateObj)}`;
    }

    function notifyUser(message) {
        if (typeof toast === 'function') {
            toast(message);
        }
    }

    function getSelectedBed() {
        if (!state.selectedBedId) return null;
        return state.beds.find((b) => String(b.bed_id) === String(state.selectedBedId)) || null;
    }

    function isAllWardsSelected(wardObj) {
        if (String(state.selectedWardId ?? '').toLowerCase() === 'all') {
            return true;
        }
        return Boolean(wardObj && wardObj.is_all === true);
    }

    function renderHeaderAndSync() {
        if (state.hospitalName) {
            setText('bb-hospital-subtitle', t('bb.subtitle_hospital', { name: state.hospitalName }));
        }
        if (state.staffRole) {
            setText('bb-staff-role-text', state.staffRole);
        }
        if (state.lastSyncedAt) {
            setText('bb-last-synced', t('bb.last_synced', { time: formatSyncDate(state.lastSyncedAt) }));
        }
    }

    function renderDivertToggle() {
        const sw = document.getElementById('bb-divert-switch');
        if (!sw) return;
        sw.setAttribute('aria-checked', String(state.diverting));
        sw.classList.toggle('is-on', state.diverting);
    }

    function renderWardDropdown() {
        const select = document.getElementById('bb-ward-select');
        if (!select) return;

        select.textContent = '';

        state.wards.forEach((w) => {
            const opt = document.createElement('option');
            opt.value = String(w.ward_id);
            opt.textContent = w.name || '';
            select.appendChild(opt);
        });

        if (state.selectedWardId !== null && state.selectedWardId !== undefined) {
            select.value = String(state.selectedWardId);
        }
    }

    function renderSummaryCounters(beds) {
        let free = 0;
        let occupied = 0;
        let cleaning = 0;
        let held = 0;

        if (state.counts && typeof state.counts === 'object') {
            free = Number(state.counts.free ?? 0);
            occupied = Number(state.counts.occupied ?? 0);
            cleaning = Number(state.counts.cleaning ?? 0);
            held = Number(state.counts.held ?? 0);
        } else {
            beds.forEach((b) => {
                if (b.status === 'free') free += 1;
                else if (b.status === 'occupied') occupied += 1;
                else if (b.status === 'cleaning') cleaning += 1;
                else if (b.status === 'held') held += 1;
            });
        }

        setText('bb-count-free', free);
        setText('bb-count-occupied', occupied);
        setText('bb-count-cleaning', cleaning);
        setText('bb-count-held', held);
    }

    function renderWardHeading(wardObj, beds) {
        const wardName = (wardObj && wardObj.name) || '';
        setText('bb-ward-heading', t('bb.beds_heading', { ward: wardName, count: beds.length }));
    }

    function renderBedGrid(wardObj) {
        const grid = document.getElementById('bb-bed-grid');
        const tpl = document.getElementById('bb-bed-tile-tpl');
        const emptyMsg = document.getElementById('bb-empty-msg');

        if (!grid || !tpl) return;

        const beds = state.beds;
        const showWardName = isAllWardsSelected(wardObj);
        renderSummaryCounters(beds);
        renderWardHeading(wardObj, beds);

        grid.textContent = '';

        if (beds.length === 0) {
            if (emptyMsg) emptyMsg.hidden = false;
            return;
        }
        if (emptyMsg) emptyMsg.hidden = true;

        beds.forEach((bed) => {
            const frag = tpl.content.cloneNode(true);
            const btn = frag.querySelector('.bb-bed');
            const nameEl = frag.querySelector('.bb-bed-name');
            const pillEl = frag.querySelector('.bb-pill');
            const pillTextEl = frag.querySelector('.bb-pill-text');
            const lockEl = frag.querySelector('.bb-lock');
            const subEl = frag.querySelector('.bb-bed-sub');

            const status = bed.status || 'free';
            const isSelected = String(bed.bed_id) === String(state.selectedBedId);

            btn.dataset.bedId = String(bed.bed_id);
            btn.classList.add(`bb-${status}`);
            if (isSelected) {
                btn.classList.add('is-selected');
                btn.setAttribute('aria-current', 'true');
            }

            nameEl.textContent = bed.label || '';

            if (showWardName && bed.ward_name && nameEl && nameEl.parentNode) {
                const wardEl = document.createElement('span');
                wardEl.className = 'bb-bed-ward';
                wardEl.textContent = bed.ward_name;
                nameEl.insertAdjacentElement('afterend', wardEl);
            }

            pillEl.classList.add(`bb-${status}`);
            pillTextEl.textContent = t(STATUS_KEYS[status] || STATUS_KEYS.free);

            if (status === 'held') {
                if (lockEl) lockEl.removeAttribute('hidden');
                if (subEl && (bed.held_for || bed.eta_min !== undefined)) {
                    subEl.hidden = false;
                    subEl.textContent = t('bb.held_meta', {
                        unit: bed.held_for || '',
                        min: bed.eta_min ?? ''
                    });
                }
            } else if (lockEl) {
                lockEl.setAttribute('hidden', '');
            }

            grid.appendChild(frag);
        });
    }

    function renderInspector() {
        const inspector = document.getElementById('bb-inspector');
        const panelEmpty = document.getElementById('bb-panel-empty');
        const panelBody = document.getElementById('bb-panel-body');
        const titleEl = document.getElementById('bb-insp-title');
        const pillEl = document.getElementById('bb-insp-status-pill');
        const lockedNote = document.getElementById('bb-insp-locked-note');
        const actionButtons = document.querySelectorAll('#bb-insp-actions .bb-choice');
        const savedBox = document.getElementById('bb-saved-box');
        const savedBadge = document.getElementById('bb-saved-badge');
        const savedText = document.getElementById('bb-saved-text');
        const undoBtn = document.getElementById('bb-undo-btn');

        if (!inspector || !panelBody) return;

        const bed = getSelectedBed();
        if (!bed) {
            if (panelEmpty) panelEmpty.hidden = false;
            panelBody.hidden = true;
            return;
        }

        if (panelEmpty) panelEmpty.hidden = true;
        panelBody.hidden = false;

        const status = bed.status || 'free';
        const isHeld = status === 'held';

        if (titleEl) titleEl.textContent = bed.label || '';
        if (pillEl) {
            pillEl.textContent = t(STATUS_KEYS[status] || STATUS_KEYS.free);
            pillEl.className = `bb-pill bb-${status}`;
        }

        if (lockedNote) {
            if (isHeld) {
                lockedNote.hidden = false;
                lockedNote.textContent = t('bb.held_locked_hint', {
                    unit: bed.held_for || '',
                    min: bed.eta_min ?? ''
                });
            } else {
                lockedNote.hidden = true;
                lockedNote.textContent = '';
            }
        }

        actionButtons.forEach((btn) => {
            const tileStatus = btn.dataset.status;
            const isCurrent = tileStatus === status;
            btn.classList.toggle('is-active', isCurrent);
            btn.setAttribute('aria-pressed', String(isCurrent));
            btn.disabled = isHeld || state.busy;
        });

        const hasFeedbackForBed = state.feedback && String(state.feedback.bedId) === String(bed.bed_id);
        if (savedBox && savedText) {
            if (hasFeedbackForBed) {
                const isError = state.feedback.type === 'error';
                savedBox.hidden = false;
                savedBox.classList.toggle('is-error', isError);
                if (savedBadge) {
                    savedBadge.textContent = isError ? '!' : '✓';
                }
                savedText.textContent = state.feedback.text;
            } else {
                savedBox.hidden = true;
                savedBox.classList.remove('is-error');
                savedText.textContent = '';
            }
        }

        // Undo endpoint (api/audit/undo.php) does not exist yet — keep Undo hidden
        if (undoBtn) {
            undoBtn.hidden = true;
        }
    }

    async function loadWardBeds(wardId) {
        if (!wardId) return;
        const { bedsApi } = getEndpoints();
        const url = `${bedsApi}?ward_id=${encodeURIComponent(wardId)}`;

        const res = await api(url);
        if (!res || !res.ok || !res.data) {
            throw new Error((res && res.error) || t('bb.save_failed'));
        }

        const d = res.data;
        const wardObj = d.ward || state.wards.find((w) => String(w.ward_id) === String(wardId)) || { ward_id: wardId, name: '' };

        if (wardObj.hospital_name) state.hospitalName = wardObj.hospital_name;
        if (d.hospital_name) state.hospitalName = d.hospital_name;
        if (d.staff_role) state.staffRole = d.staff_role;

        if (typeof d.divert === 'boolean') {
            state.diverting = d.divert;
        } else if (d.divert && typeof d.divert === 'object') {
            state.diverting = Boolean(d.divert.is_diverting ?? d.divert.on);
        }

        const beds = Array.isArray(d.beds) ? d.beds : [];
        beds.forEach((b) => {
            b.ward_id = b.ward_id ?? wardId;
        });
        beds.sort((a, b) => String(a.label || '').localeCompare(String(b.label || ''), undefined, { numeric: true }));

        state.selectedWardId = String(wardId);
        state.beds = beds;
        state.counts = d.counts || null;
        state.lastSyncedAt = new Date();

        if (!state.selectedBedId || !state.beds.some((b) => String(b.bed_id) === String(state.selectedBedId))) {
            state.selectedBedId = state.beds.length > 0 ? state.beds[0].bed_id : null;
        }

        renderHeaderAndSync();
        renderDivertToggle();
        renderWardDropdown();
        renderBedGrid(wardObj);
        renderInspector();
    }

    async function updateBedStatus(nextStatus) {
        const bed = getSelectedBed();
        if (!bed || state.busy) return;
        if (bed.status === 'held' || bed.status === nextStatus) return;

        const { bedsApi } = getEndpoints();
        state.busy = true;
        renderInspector();

        try {
            const res = await api(bedsApi, {
                method: 'POST',
                body: {
                    bed_id: Number(bed.bed_id),
                    status: nextStatus
                }
            });

            if (res && res.ok) {
                state.feedback = {
                    bedId: bed.bed_id,
                    type: 'saved',
                    text: t('bb.saved_at', { time: formatTimeNow(new Date()) })
                };
                await loadWardBeds(state.selectedWardId);
                return;
            }

            state.feedback = {
                bedId: bed.bed_id,
                type: 'error',
                text: (res && res.error) || t('bb.save_failed')
            };
            notifyUser(state.feedback.text);
        } catch (_) {
            state.feedback = {
                bedId: bed.bed_id,
                type: 'error',
                text: t('bb.save_failed')
            };
            notifyUser(state.feedback.text);
        } finally {
            state.busy = false;
            renderInspector();
        }
    }

    async function handleDivertToggle() {
        if (state.busy) return;
        const { divertApi } = getEndpoints();
        const nextOn = !state.diverting;

        if (nextOn && typeof confirmDialog === 'function') {
            const confirmed = await confirmDialog(t('bb.confirm_divert'));
            if (!confirmed) return;
        }

        state.busy = true;
        try {
            const res = await api(divertApi, {
                method: 'POST',
                body: {
                    on: nextOn,
                    reason: 'full',
                    hours: 2
                }
            });

            if (res && res.ok) {
                state.diverting = nextOn;
                renderDivertToggle();
                notifyUser(t(nextOn ? 'bb.divert_on_ok' : 'bb.divert_off_ok'));
            } else {
                notifyUser((res && res.error) || t('bb.save_failed'));
            }
        } catch (_) {
            notifyUser(t('bb.save_failed'));
        } finally {
            state.busy = false;
        }
    }

    function selectBedByQrOrLabel(queryText) {
        const needle = queryText.trim().toLowerCase();
        if (!needle) return false;

        const match = state.beds.find((b) => {
            const qr = String(b.qr_code || '').toLowerCase();
            const label = String(b.label || '').toLowerCase();
            return qr === needle || label === needle || qr.endsWith(needle);
        });

        if (!match) return false;

        state.selectedBedId = match.bed_id;
        const wardObj = state.wards.find((w) => String(w.ward_id) === String(state.selectedWardId));
        renderBedGrid(wardObj);
        renderInspector();
        return true;
    }

    function startPolling() {
        if (pollTimer) window.clearInterval(pollTimer);
        pollTimer = window.setInterval(async () => {
            if (document.hidden || state.busy || !state.selectedWardId) return;
            try {
                await loadWardBeds(state.selectedWardId);
            } catch (_) {
                // Keep current display on transient poll error
            }
        }, POLL_INTERVAL_MS);
    }

    document.addEventListener('DOMContentLoaded', async () => {
        const wardSelect = document.getElementById('bb-ward-select');
        const divertInfo = document.getElementById('bb-divert-info');
        const divertTip = document.getElementById('bb-divert-tip');
        const divertSwitch = document.getElementById('bb-divert-switch');
        const refreshBtn = document.getElementById('bb-refresh-btn');
        const grid = document.getElementById('bb-bed-grid');
        const inspClose = document.getElementById('bb-insp-close');
        const inspActions = document.getElementById('bb-insp-actions');

        const scanQrBtn = document.getElementById('bb-scan-qr-btn');
        const qrDialog = document.getElementById('bb-qr-dialog');
        const qrCancel = document.getElementById('bb-qr-cancel');
        const qrForm = document.getElementById('bb-qr-form');
        const qrInput = document.getElementById('bb-qr-input');
        const qrError = document.getElementById('bb-qr-error');

        state.wards = loadInitialWards();
        if (state.wards.length > 0) {
            state.selectedWardId = String(state.wards[0].ward_id);
        }
                // A bed's QR sticker opens bedboard.php?ward=…&qr=…: start on that ward
        const urlWard = new URLSearchParams(window.location.search).get('ward');
        if (urlWard && state.wards.some((w) => String(w.ward_id) === urlWard)) {
            state.selectedWardId = urlWard;
        }
        renderWardDropdown();

        wardSelect?.addEventListener('change', async (e) => {
            state.selectedWardId = e.target.value;
            try {
                await loadWardBeds(state.selectedWardId);
            } catch (_) {
                notifyUser(t('bb.save_failed'));
            }
        });

        divertInfo?.addEventListener('click', () => {
            if (!divertTip) return;
            const nextHidden = !divertTip.hidden;
            divertTip.hidden = nextHidden;
            divertInfo.setAttribute('aria-expanded', String(!nextHidden));
        });

        divertSwitch?.addEventListener('click', handleDivertToggle);

        refreshBtn?.addEventListener('click', async () => {
            if (!state.selectedWardId) return;
            refreshBtn.disabled = true;
            try {
                await loadWardBeds(state.selectedWardId);
            } catch (_) {
                notifyUser(t('bb.save_failed'));
            } finally {
                refreshBtn.disabled = false;
            }
        });

        grid?.addEventListener('click', (e) => {
            const tile = e.target.closest('.bb-bed');
            if (!tile) return;
            state.selectedBedId = tile.dataset.bedId;
            const wardObj = state.wards.find((w) => String(w.ward_id) === String(state.selectedWardId));
            renderBedGrid(wardObj);
            renderInspector();
        });

        inspActions?.addEventListener('click', (e) => {
            const btn = e.target.closest('.bb-choice');
            if (!btn || btn.disabled) return;
            updateBedStatus(btn.dataset.status);
        });

        inspClose?.addEventListener('click', () => {
            state.selectedBedId = null;
            const wardObj = state.wards.find((w) => String(w.ward_id) === String(state.selectedWardId));
            renderBedGrid(wardObj);
            renderInspector();
        });

        scanQrBtn?.addEventListener('click', () => {
            if (qrError) qrError.hidden = true;
            if (qrDialog && typeof qrDialog.showModal === 'function') {
                qrDialog.showModal();
                qrInput?.focus();
            }
        });

        qrCancel?.addEventListener('click', () => qrDialog?.close());

        qrForm?.addEventListener('submit', (e) => {
            e.preventDefault();
            if (!qrInput) return;
            const found = selectBedByQrOrLabel(qrInput.value);
            if (found) {
                if (qrError) qrError.hidden = true;
                qrInput.value = '';
                qrDialog?.close();
            } else if (qrError) {
                qrError.hidden = false;
            }
        });

        if (state.selectedWardId) {
            try {
                await loadWardBeds(state.selectedWardId);
                const urlQr = new URLSearchParams(window.location.search).get('qr');
                if (urlQr) selectBedByQrOrLabel(urlQr);
            } catch (_) {
                notifyUser(t('bb.save_failed'));
            }
        }

        startPolling();
    });
})();