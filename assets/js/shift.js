/* BedLink Shift & Team Management (STF-03)
   - Renders current shift team, upcoming shift team, and interactive day schedule grid.
   - Uses textContent only (no innerHTML) and t() for all labels. */

(() => {
    'use strict';

    const DAYS = [
        { key: 'sun', labelKey: 'shf.day_sun' },
        { key: 'mon', labelKey: 'shf.day_mon' },
        { key: 'tue', labelKey: 'shf.day_tue' },
        { key: 'wed', labelKey: 'shf.day_wed' },
        { key: 'thu', labelKey: 'shf.day_thu' }
    ];

    const state = {
        currentWindow: '14:00 - 22:00',
        upcomingWindow: '22:00 - 06:00',
        currentTeam: [],
        upcomingTeam: [],
        selectedDay: 'tue',
        scheduleByDay: {
            sun: 'Night',
            mon: 'Day',
            tue: 'Day',
            wed: 'Evening',
            thu: 'Day'
        },
        requestType: 'time_off'
    };

    function getEndpoints() {
        const root = document.getElementById('shf-page');
        return {
            shiftsApi: root?.dataset.shiftsApi || '/bedlink/api/shifts.php',
            requestApi: root?.dataset.shiftRequestApi || '/bedlink/api/shift/request.php',
            mockUrl: root?.dataset.mockUrl || '/bedlink/assets/mock/shifts.json'
        };
    }

    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta && meta.content) return meta.content;
        const input = document.querySelector('input[name="csrf_token"], input[name="_csrf"]');
        return input ? input.value : '';
    }

    function notify(msg) {
        if (typeof toast === 'function') toast(msg);
    }

    function renderMemberList(listEl, members, showPresence) {
        const tpl = document.getElementById('shf-member-tpl');
        if (!listEl || !tpl) return;

        listEl.textContent = '';

        members.forEach((m) => {
            const frag = tpl.content.cloneNode(true);
            const nameEl = frag.querySelector('.shf-member-name');
            const presenceWrap = frag.querySelector('.shf-presence');
            const dotEl = frag.querySelector('.shf-presence-dot');
            const textEl = frag.querySelector('.shf-presence-text');

            const rolePart = m.role ? ` - ${m.role}` : '';
            nameEl.textContent = `${m.name || ''}${rolePart}`;

            if (showPresence && m.status) {
                const isOnline = m.status === 'online';
                dotEl.classList.add(isOnline ? 'is-online' : 'is-break');
                textEl.textContent = isOnline ? t('shf.status_online') : t('shf.status_on_break');
            } else if (presenceWrap) {
                presenceWrap.remove();
            }

            listEl.appendChild(frag);
        });
    }

    function renderCalendar() {
        const grid = document.getElementById('shf-cal-grid');
        if (!grid) return;

        grid.textContent = '';

        DAYS.forEach((d) => {
            const col = document.createElement('button');
            col.type = 'button';
            col.className = 'shf-cal-col';
            col.dataset.day = d.key;
            col.setAttribute('role', 'gridcell');

            const isSelected = state.selectedDay === d.key;
            col.classList.toggle('is-selected', isSelected);
            col.setAttribute('aria-pressed', String(isSelected));

            const dayLabel = document.createElement('span');
            dayLabel.className = 'shf-cal-day';
            dayLabel.textContent = t(d.labelKey);

            const slotLabel = document.createElement('span');
            slotLabel.className = 'shf-cal-slot';
            slotLabel.textContent = state.scheduleByDay[d.key] || '';

            col.appendChild(dayLabel);
            col.appendChild(slotLabel);
            grid.appendChild(col);
        });
    }

    function renderAll() {
        const curTitle = document.getElementById('shf-current-title');
        const upTitle = document.getElementById('shf-upcoming-title');

        if (curTitle) {
            curTitle.textContent = t('shf.current_shift_heading', { window: state.currentWindow });
        }
        if (upTitle) {
            upTitle.textContent = t('shf.upcoming_shift_heading', { window: state.upcomingWindow });
        }

        renderMemberList(document.getElementById('shf-current-list'), state.currentTeam, true);
        renderMemberList(document.getElementById('shf-upcoming-list'), state.upcomingTeam, false);
        renderCalendar();
    }

    function openRequestModal(type) {
        state.requestType = type;
        const dialog = document.getElementById('shf-dialog');
        const title = document.getElementById('shf-dialog-title');
        const daySelect = document.getElementById('shf-dialog-day');
        const noteInput = document.getElementById('shf-dialog-note');

        if (title) {
            if (type === 'time_off') title.textContent = t('shf.request_time_off');
            else if (type === 'swap') title.textContent = t('shf.swap_colleague');
            else title.textContent = t('shf.request_shift_change');
        }

        if (daySelect) {
            daySelect.textContent = '';
            DAYS.forEach((d) => {
                const opt = document.createElement('option');
                opt.value = d.key;
                opt.textContent = t(d.labelKey);
                if (d.key === state.selectedDay) opt.selected = true;
                daySelect.appendChild(opt);
            });
        }

        if (noteInput) noteInput.value = '';

        if (dialog && typeof dialog.showModal === 'function') {
            dialog.showModal();
            noteInput?.focus();
        }
    }

    async function loadShifts() {
        const { shiftsApi, mockUrl } = getEndpoints();
        let payload = null;

        try {
            const r = await fetch(shiftsApi, { credentials: 'same-origin' });
            if (r.ok) {
                const j = await r.json();
                if (j && (j.current_team || j.data?.current_team)) payload = j.data || j;
            }
        } catch (_) {
            // Fall back to mock JSON
        }

        if (!payload) {
            try {
                const m = await fetch(mockUrl, { credentials: 'same-origin' });
                if (m.ok) payload = await m.json();
            } catch (_) {
                payload = null;
            }
        }

        if (payload) {
            if (payload.current_window) state.currentWindow = payload.current_window;
            if (payload.upcoming_window) state.upcomingWindow = payload.upcoming_window;
            if (Array.isArray(payload.current_team)) state.currentTeam = payload.current_team;
            if (Array.isArray(payload.upcoming_team)) state.upcomingTeam = payload.upcoming_team;
            if (payload.schedule && typeof payload.schedule === 'object') {
                state.scheduleByDay = { ...state.scheduleByDay, ...payload.schedule };
            }
        }

        renderAll();
    }

    document.addEventListener('DOMContentLoaded', () => {
        const timeOffBtn = document.getElementById('shf-time-off-btn');
        const changeBtn = document.getElementById('shf-change-btn');
        const swapBtn = document.getElementById('shf-swap-btn');
        const calGrid = document.getElementById('shf-cal-grid');
        const dialog = document.getElementById('shf-dialog');
        const dialogCancel = document.getElementById('shf-dialog-cancel');
        const dialogForm = document.getElementById('shf-dialog-form');

        timeOffBtn?.addEventListener('click', () => openRequestModal('time_off'));
        changeBtn?.addEventListener('click', () => openRequestModal('shift_change'));
        swapBtn?.addEventListener('click', () => openRequestModal('swap'));

        calGrid?.addEventListener('click', (e) => {
            const col = e.target.closest('.shf-cal-col');
            if (!col) return;
            state.selectedDay = col.dataset.day || 'tue';
            renderCalendar();
        });

        dialogCancel?.addEventListener('click', () => dialog?.close());

        dialogForm?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const dayVal = document.getElementById('shf-dialog-day')?.value || state.selectedDay;
            const noteVal = document.getElementById('shf-dialog-note')?.value || '';
            const { requestApi } = getEndpoints();
            const csrf = getCsrfToken();

            try {
                const body = { type: state.requestType, day: dayVal, note: noteVal };
                if (csrf) body.csrf_token = csrf;
                await fetch(requestApi, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(body)
                });
            } catch (_) {
                // Keep UI responsive even before endpoint is wired
            }

            dialog?.close();
            notify(t('shf.request_submitted'));
        });

        loadShifts();
    });
})();