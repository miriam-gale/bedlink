/* BedLink Blood Bank Stock Board */

(() => {
    'use strict';

    const BLOOD_TYPES = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
    const POLL_MS = 10000;

    const root = document.getElementById('bb-page');
    const apiUrl = root?.dataset.api || '/bedlink/api/blood.php';
    const canEdit = root?.dataset.canEdit === '1';
    const defaultHospitalId = Number(root?.dataset.hospitalId || 0) || 0;

    const state = {
        items: BLOOD_TYPES.map((type) => ({
            blood_type: type,
            units: null,
            reserve: null,
            level: 'good',
            updated_at: null
        })),
        busyType: null,
        submitting: false
    };

    function notify(msg, type = 'info') {
        if (typeof toast === 'function') {
            toast(msg, type);
        }
        const statusEl = document.getElementById('bb-status-msg');
        if (statusEl) statusEl.textContent = msg;
    }

    function getTargetHospitalId() {
        if (canEdit) return defaultHospitalId;
        const input = document.getElementById('bb-hospital-id');
        const val = Number(input?.value || defaultHospitalId || 0);
        return Number.isFinite(val) && val > 0 ? Math.floor(val) : 0;
    }

    function normalizeStock(list) {
        const map = new Map();
        if (Array.isArray(list)) {
            list.forEach((r) => {
                const type = String(r.blood_type || '').trim();
                if (!type) return;
                map.set(type, {
                    blood_type: type,
                    units: r.units !== undefined && r.units !== null ? Number(r.units) : null,
                    reserve: r.reserve !== undefined && r.reserve !== null ? Number(r.reserve) : null,
                    level: String(r.level || 'good'),
                    updated_at: r.updated_at || null
                });
            });
        }
        return BLOOD_TYPES.map((type) => map.get(type) || {
            blood_type: type,
            units: null,
            reserve: null,
            level: 'good',
            updated_at: null
        });
    }

    function renderBoard() {
        const grid = document.getElementById('bb-grid');
        const totalEl = document.getElementById('bb-total-units');
        const alertEl = document.getElementById('bb-alert-groups');
        const oUnitsEl = document.getElementById('bb-o-units');
        const updatedEl = document.getElementById('bb-updated');

        if (!grid) return;

        let totalUnits = 0;
        let hasAnyUnits = false;
        let alertGroups = 0;
        let oUnits = 0;

        state.items.forEach((item) => {
            if (typeof item.units === 'number' && Number.isFinite(item.units)) {
                totalUnits += item.units;
                hasAnyUnits = true;
                if (item.blood_type === 'O-' || item.blood_type === 'O+') {
                    oUnits += item.units;
                }
            }
            if (item.level === 'none' || item.level === 'critical' || item.level === 'low') {
                alertGroups += 1;
            }
        });

        if (totalEl) totalEl.textContent = hasAnyUnits ? String(totalUnits) : '—';
        if (alertEl) alertEl.textContent = String(alertGroups);
        if (oUnitsEl) oUnitsEl.textContent = hasAnyUnits ? String(oUnits) : '—';
        if (updatedEl) {
            const time = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            updatedEl.textContent = t('blood.updated_at', { time });
        }

        grid.textContent = '';

        state.items.forEach((item) => {
            const isBusy = state.busyType === item.blood_type;
            const card = document.createElement('article');
            card.className = 'bb-card is-' + item.level;

            const top = document.createElement('div');
            top.className = 'bb-card__top';

            const group = document.createElement('span');
            group.className = 'bb-group';
            group.textContent = item.blood_type;

            const badge = document.createElement('span');
            badge.className = 'bb-badge';
            badge.textContent = t('blood.' + item.level);

            top.appendChild(group);
            top.appendChild(badge);

            const units = document.createElement('div');
            units.className = 'bb-units';
            if (typeof item.units === 'number' && Number.isFinite(item.units)) {
                units.textContent = String(item.units) + ' ';
                const lbl = document.createElement('span');
                lbl.textContent = item.units === 1 ? t('blood.unit_label.one') : t('blood.unit_label.other');
                units.appendChild(lbl);
            } else {
                units.textContent = t('blood.' + item.level);
            }

            const sub = document.createElement('div');
            sub.className = 'bb-submeta';
            if (typeof item.reserve === 'number' && Number.isFinite(item.reserve)) {
                sub.textContent = t('blood.reserve', { n: item.reserve });
            } else {
                sub.textContent = t('blood.status_only');
            }

            card.appendChild(top);
            card.appendChild(units);
            card.appendChild(sub);

            if (canEdit) {
                const controls = document.createElement('div');
                controls.className = 'bb-controls';

                const decBtn = document.createElement('button');
                decBtn.type = 'button';
                decBtn.className = 'bb-step-btn';
                decBtn.textContent = '−';
                decBtn.setAttribute('aria-label', t('blood.decrease', { type: item.blood_type }));
                decBtn.disabled = isBusy || state.submitting || (typeof item.units === 'number' && item.units <= 0);
                decBtn.addEventListener('click', () => sendChange({ blood_type: item.blood_type, change: '-1' }));

                const incBtn = document.createElement('button');
                incBtn.type = 'button';
                incBtn.className = 'bb-step-btn';
                incBtn.textContent = '+';
                incBtn.setAttribute('aria-label', t('blood.increase', { type: item.blood_type }));
                incBtn.disabled = isBusy || state.submitting || (typeof item.units === 'number' && item.units >= 999);
                incBtn.addEventListener('click', () => sendChange({ blood_type: item.blood_type, change: '+1' }));

                controls.appendChild(decBtn);
                controls.appendChild(incBtn);
                card.appendChild(controls);
            }

            grid.appendChild(card);
        });
    }

    async function loadStock() {
        if (typeof api !== 'function') return;
        const hid = getTargetHospitalId();
        const url = (!canEdit && hid > 0)
            ? `${apiUrl}?hospital_id=${encodeURIComponent(hid)}`
            : apiUrl;

        try {
            const res = await api(url);
            if (!res || !res.ok || !res.data) return;
            if (Array.isArray(res.data.stock)) {
                state.items = normalizeStock(res.data.stock);
                renderBoard();
            }
        } catch (_) {
            // keep existing state on transient network error
        }
    }

    async function sendChange(payload) {
        if (!canEdit || typeof api !== 'function' || state.busyType) return;
        state.busyType = payload.blood_type;
        renderBoard();

        try {
            const res = await api(apiUrl, {
                method: 'POST',
                body: payload
            });

            if (res && res.ok) {
                const updatedUnits = res.data?.units;
                notify(t('blood.saved', { type: payload.blood_type, n: updatedUnits ?? '' }), 'success');
                await loadStock();
            } else {
                notify((res && res.error) || t('blood.update_failed'), 'error');
            }
        } catch (_) {
            notify(t('blood.update_failed'), 'error');
        } finally {
            state.busyType = null;
            renderBoard();
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        renderBoard();
        loadStock();

        document.getElementById('bb-refresh-btn')?.addEventListener('click', loadStock);
        document.getElementById('bb-hospital-id')?.addEventListener('change', loadStock);

        document.getElementById('bb-set-form')?.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!canEdit || state.submitting) return;

            const bloodType = document.getElementById('bb-set-group')?.value || 'A+';
            const units = Number(document.getElementById('bb-set-units')?.value);

            if (!Number.isInteger(units) || units < 0 || units > 999) {
                notify(t('blood.units_invalid'), 'error');
                return;
            }

            state.submitting = true;
            renderBoard();
            await sendChange({ blood_type: bloodType, change: 'set', units });
            state.submitting = false;
            renderBoard();
        });

        window.setInterval(() => {
            if (!document.hidden && !state.busyType && !state.submitting) {
                loadStock();
            }
        }, POLL_MS);
    });
})();