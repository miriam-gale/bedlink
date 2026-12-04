/* BedLink Hospital Staff Bed Board (STF-01)
   - Only shows "Saved ✓" after api/beds.php confirms ok: true; keeps old status & shows error on failure.
   - Undo button disappears automatically after 5 seconds.
   - Uses textContent only (no innerHTML) and t() for all labels. */

(() => {
    'use strict';

    const STATUS_KEYS = {
        free: 'bed.free',
        occupied: 'bed.occupied',
        cleaning: 'bed.cleaning',
        held: 'bed.held'
    };

    const UNDO_TIMEOUT_MS = 5000;
    const POLL_INTERVAL_MS = 10000;

    const state = {
        hospitalName: '',
        staffRole: '',
        wards: [],
        selectedWardId: 'all',
        beds: [],
        selectedBedId: null,
        diverting: false,
        lastSyncedAt: null,
        feedback: null,   // { bedId, type: 'saved' | 'error', text }
        undoData: null,   // { bedId, previousStatus, logId }
        busy: false
    };

    let undoTimer = null;
    let pollTimer = null;

    function getEndpoints() {
        const root = document.getElementById('bb-page');
        return {
            bedsApi: root?.dataset.bedsApi || '/bedlink/api/beds.php',
            divertApi: root?.dataset.divertApi || '/bedlink/api/divert.php',
            undoApi: root?.dataset.undoApi || '/bedlink/api/audit/undo.php',
            mockUrl: root?.dataset.mockUrl || '/bedlink/assets/mock/beds.json'
        };
    }

    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta && meta.content) return meta.content;

        const input = document.querySelector('input[name="csrf_token"], input[name="_csrf"]');
        return input ? input.value : '';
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

    function clearUndoTimer() {
        if (undoTimer) {
            window.clearTimeout(undoTimer);
            undoTimer = null;
        }
    }

    function scheduleUndoExpiry() {
        clearUndoTimer();
        undoTimer = window.setTimeout(() => {
            state.undoData = null;
            renderInspector();
        }, UNDO_TIMEOUT_MS);
    }

    function getFilteredBeds() {
        if (state.selectedWardId === 'all') {
            return state.beds;
        }
        return state.beds.filter((b) => String(b.ward_id) === String(state.selectedWardId));
    }

    function getSelectedBed() {
        if (!state.selectedBedId) return null;
        return state.beds.find((b) => String(b.bed_id) === String(state.selectedBedId)) || null;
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

        const previous = state.selectedWardId;
        select.textContent = '';

        const allOption = document.createElement('option');
        allOption.value = 'all';
        allOption.textContent = t('bb.all_wards', { count: state.beds.length });
        select.appendChild(allOption);

        state.wards.forEach((w) => {
            const count = state.beds.filter((b) => String(b.ward_id) === String(w.ward_id)).length;
            const opt = document.createElement('option');
            opt.value = String(w.ward_id);
            opt.textContent = t('bb.ward_option', { name: w.name, count });
            select.appendChild(opt);
        });

        const hasPrev = previous === 'all' || state.wards.some((w) => String(w.ward_id) === String(previous));
        state.selectedWardId = hasPrev ? previous : (state.wards[0] ? String(state.wards[0].ward_id) : 'all');
        select.value = state.selectedWardId;
    }

    function renderSummaryCounters(beds) {
        let free = 0;
        let occupied = 0;
        let cleaning = 0;
        let held = 0;

        beds.forEach((b) => {
            if (b.status === 'free') free += 1;
            else if (b.status === 'occupied') occupied += 1;
            else if (b.status === 'cleaning') cleaning += 1;
            else if (b.status === 'held') held += 1;
        });

        setText('bb-count-free', free);
        setText('bb-count-occupied', occupied);
        setText('bb-count-cleaning', cleaning);
        setText('bb-count-held', held);
    }

    function renderWardHeading(beds) {
        const wardObj = state.wards.find((w) => String(w.ward_id) === String(state.selectedWardId));
        const wardName = wardObj ? wardObj.name : t('bb.all_wards_name');
        setText('bb-ward-heading', t('bb.beds_heading', { ward: wardName, count: beds.length }));
    }

    function renderBedGrid() {
        const grid = document.getElementById('bb-bed-grid');
        const tpl = document.getElementById('bb-bed-tile-tpl');
        const emptyMsg = document.getElementById('bb-empty-msg');

        if (!grid || !tpl) return;

        const visibleBeds = getFilteredBeds();
        renderSummaryCounters(visibleBeds);
        renderWardHeading(visibleBeds);

        grid.textContent = '';

        if (visibleBeds.length === 0) {
            if (emptyMsg) emptyMsg.hidden = false;
            return;
        }
        if (emptyMsg) emptyMsg.hidden = true;

        visibleBeds.forEach((bed) => {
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
            pillEl.classList.add(`bb-${status}`);
            pillTextEl.textContent = t(STATUS_KEYS[status] || STATUS_KEYS.free);

            if (status === 'held') {
                if (lockEl) lockEl.hidden = false;
                if (subEl && (bed.held_for || bed.eta_min !== undefined)) {
                    subEl.hidden = false;
                    subEl.textContent = t('bb.held_meta', {
                        unit: bed.held_for || '',
                        min: bed.eta_min ?? ''
                    });
                }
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
        const hasUndoForBed = state.undoData && String(state.undoData.bedId) === String(bed.bed_id);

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

        if (undoBtn) {
            undoBtn.hidden = !hasUndoForBed;
            undoBtn.disabled = state.busy;
        }
    }

    function applyBedsPayload(raw) {
        if (!raw || typeof raw !== 'object') return;
        const d = raw.data && typeof raw.data === 'object' ? raw.data : raw;

        state.hospitalName = d.hospital_name || state.hospitalName;
        state.staffRole = d.staff_role || state.staffRole;
        state.diverting = Boolean(d.is_diverting ?? d.diverting ?? state.diverting);

        if (Array.isArray(d.beds)) {
            state.beds = d.beds;
        }

        if (Array.isArray(d.wards) && d.wards.length > 0) {
            state.wards = d.wards;
        } else if (state.beds.length > 0) {
            const map = new Map();
            state.beds.forEach((b) => {
                if (b.ward_id && !map.has(String(b.ward_id))) {
                    map.set(String(b.ward_id), {
                        ward_id: b.ward_id,
                        name: b.ward_name || ''
                    });
                }
            });
            state.wards = Array.from(map.values());
        }

        if (!state.selectedBedId && state.beds.length > 0) {
            state.selectedBedId = state.beds[0].bed_id;
        }

        state.lastSyncedAt = new Date();

        renderHeaderAndSync();
        renderDivertToggle();
        renderWardDropdown();
        renderBedGrid();
        renderInspector();
    }

    async function fetchBedsData() {
        const { bedsApi, mockUrl } = getEndpoints();

        if (typeof api === 'function') {
            try {
                const res = await api(bedsApi);
                if (res && res.ok) return res;
            } catch (_) {
                // Fall back to mock JSON if API is unavailable
            }
        } else {
            try {
                const r = await fetch(bedsApi, { credentials: 'same-origin' });
                if (r.ok) {
                    const json = await r.json();
                    if (json && json.ok) return json;
                }
            } catch (_) {
                // Fall back to mock JSON
            }
        }

        const mock = await fetch(mockUrl, { credentials: 'same-origin' });
        return mock.json();
    }

    async function postJson(url, bodyObj) {
        const csrf = getCsrfToken();
        const payload = { ...bodyObj };
        if (csrf) payload.csrf_token = csrf;

        if (typeof api === 'function') {
            return api(url, {
                method: 'POST',
                body: JSON.stringify(payload)
            });
        }

        const headers = {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        };
        if (csrf) headers['X-CSRF-Token'] = csrf;

        const resp = await fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers,
            body: JSON.stringify(payload)
        });

        const json = await resp.json().catch(() => null);
        if (!resp.ok) {
            return { ok: false, error: (json && json.error) || t('bb.save_failed') };
        }
        return json || { ok: false, error: t('bb.save_failed') };
    }

    // 1. Only mark saved after api/beds.php returns ok: true; keep old status & show error on failure.
    // 2. Keep Undo visible for 5 seconds, then auto-hide.
    async function updateBedStatus(nextStatus) {
        const bed = getSelectedBed();
        if (!bed || state.busy) return;
        if (bed.status === 'held' || bed.status === nextStatus) return;

        const { bedsApi } = getEndpoints();
        const previousStatus = bed.status;

        state.busy = true;
        renderInspector();

        try {
            const res = await postJson(bedsApi, {
                bed_id: Number(bed.bed_id),
                status: nextStatus
            });

            if (res && res.ok) {
                bed.status = nextStatus;
                state.lastSyncedAt = new Date();
                state.feedback = {
                    bedId: bed.bed_id,
                    type: 'saved',
                    text: t('bb.saved_at', { time: formatTimeNow(state.lastSyncedAt) })
                };
                state.undoData = {
                    bedId: bed.bed_id,
                    previousStatus,
                    logId: res.data?.log_id ?? res.data?.audit_id ?? null
                };
                scheduleUndoExpiry();
                renderHeaderAndSync();
                renderBedGrid();
                renderInspector();
                return;
            }

            // API returned ok: false — keep old status and show error
            clearUndoTimer();
            state.undoData = null;
            state.feedback = {
                bedId: bed.bed_id,
                type: 'error',
                text: (res && res.error) || t('bb.save_failed')
            };
            notifyUser(state.feedback.text);
        } catch (_) {
            // Network/server error — keep old status and show error
            clearUndoTimer();
            state.undoData = null;
            state.feedback = {
                bedId: bed.bed_id,
                type: 'error',
                text: t('bb.save_failed')
            };
            notifyUser(state.feedback.text);
        } finally {
            state.busy = false;
            renderBedGrid();
            renderInspector();
        }
    }

    async function handleUndo() {
        const undo = state.undoData;
        if (!undo || state.busy) return;

        const bed = state.beds.find((b) => String(b.bed_id) === String(undo.bedId));
        if (!bed) return;

        const { bedsApi, undoApi } = getEndpoints();
        state.busy = true;
        renderInspector();

        try {
            const endpoint = undo.logId ? undoApi : bedsApi;
            const payload = undo.logId
                ? { log_id: undo.logId, bed_id: Number(bed.bed_id) }
                : { bed_id: Number(bed.bed_id), status: undo.previousStatus, is_undo: true };

            const res = await postJson(endpoint, payload);

            if (res && res.ok) {
                clearUndoTimer();
                bed.status = undo.previousStatus;
                state.undoData = null;
                state.lastSyncedAt = new Date();
                state.feedback = {
                    bedId: bed.bed_id,
                    type: 'saved',
                    text: t('bb.undone_ok')
                };
                renderHeaderAndSync();
                renderBedGrid();
                renderInspector();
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
        const nextDivert = !state.diverting;

        if (nextDivert && typeof confirmDialog === 'function') {
            const confirmed = await confirmDialog(t('bb.confirm_divert'));
            if (!confirmed) return;
        }

        state.busy = true;
        try {
            const res = await postJson(divertApi, {
                is_diverting: nextDivert ? 1 : 0
            });

            if (res && res.ok) {
                state.diverting = nextDivert;
                renderDivertToggle();
                notifyUser(t(nextDivert ? 'bb.divert_on_ok' : 'bb.divert_off_ok'));
            } else {
                notifyUser((res && res.error) || t('err.server'));
            }
        } catch (_) {
            notifyUser(t('err.server'));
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

        if (match.ward_id && state.selectedWardId !== 'all') {
            state.selectedWardId = String(match.ward_id);
            const select = document.getElementById('bb-ward-select');
            if (select) select.value = state.selectedWardId;
        }

        state.selectedBedId = match.bed_id;
        renderBedGrid();
        renderInspector();
        return true;
    }

    function startPolling() {
        if (pollTimer) window.clearInterval(pollTimer);

        const refresh = async () => {
            if (document.hidden || state.busy) return;
            try {
                const payload = await fetchBedsData();
                applyBedsPayload(payload);
            } catch (_) {
                // Keep existing state on temporary network blip
            }
        };

        if (typeof poll === 'function') {
            poll(refresh, POLL_INTERVAL_MS);
        } else {
            pollTimer = window.setInterval(refresh, POLL_INTERVAL_MS);
        }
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
        const undoBtn = document.getElementById('bb-undo-btn');

        const scanQrBtn = document.getElementById('bb-scan-qr-btn');
        const qrDialog = document.getElementById('bb-qr-dialog');
        const qrCancel = document.getElementById('bb-qr-cancel');
        const qrForm = document.getElementById('bb-qr-form');
        const qrInput = document.getElementById('bb-qr-input');
        const qrError = document.getElementById('bb-qr-error');

        wardSelect?.addEventListener('change', (e) => {
            state.selectedWardId = e.target.value;
            const visible = getFilteredBeds();
            if (visible.length > 0 && !visible.some((b) => String(b.bed_id) === String(state.selectedBedId))) {
                state.selectedBedId = visible[0].bed_id;
            }
            renderBedGrid();
            renderInspector();
        });

        divertInfo?.addEventListener('click', () => {
            if (!divertTip) return;
            const nextHidden = !divertTip.hidden;
            divertTip.hidden = nextHidden;
            divertInfo.setAttribute('aria-expanded', String(!nextHidden));
        });

        divertSwitch?.addEventListener('click', handleDivertToggle);

        refreshBtn?.addEventListener('click', async () => {
            refreshBtn.disabled = true;
            try {
                const payload = await fetchBedsData();
                applyBedsPayload(payload);
            } finally {
                refreshBtn.disabled = false;
            }
        });

        grid?.addEventListener('click', (e) => {
            const tile = e.target.closest('.bb-bed');
            if (!tile) return;
            state.selectedBedId = tile.dataset.bedId;
            renderBedGrid();
            renderInspector();
        });

        inspActions?.addEventListener('click', (e) => {
            const btn = e.target.closest('.bb-choice');
            if (!btn || btn.disabled) return;
            updateBedStatus(btn.dataset.status);
        });

        inspClose?.addEventListener('click', () => {
            state.selectedBedId = null;
            renderBedGrid();
            renderInspector();
        });

        undoBtn?.addEventListener('click', handleUndo);

        scanQrBtn?.addEventListener('click', () => {
            if (qrError) qrError.hidden = true;
            if (qrDialog && typeof qrDialog.showModal === 'function') {
                qrDialog.showModal();
                qrInput?.focus();
            }
        });

        qrCancel?.addEventListener('click', () => {
            qrDialog?.close();
        });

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

        const urlQr = new URLSearchParams(window.location.search).get('qr');

        try {
            const initial = await fetchBedsData();
            applyBedsPayload(initial);
            if (urlQr) {
                selectBedByQrOrLabel(urlQr);
            }
        } catch (_) {
            notifyUser(t('err.server'));
        }

        startPolling();
    });
})();