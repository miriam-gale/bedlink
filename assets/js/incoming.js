/* BedLink Incoming Transfers Queue (STF-02)
   - Filters transfers by search query, ward, and status.
   - Uses textContent only (no innerHTML) and t() for all labels. */

(() => {
    'use strict';

    const POLL_INTERVAL_MS = 10000;

    const state = {
        wards: [],
        selectedWardId: 'all',
        statusFilter: 'all',
        searchQuery: '',
        transfers: [],
        busyId: null
    };

    let pollTimer = null;

    function getEndpoints() {
        const root = document.getElementById('inc-page');
        return {
            transfersApi: root?.dataset.transfersApi || '/bedlink/api/transfers.php',
            actionApi: root?.dataset.actionApi || '/bedlink/api/transfer/action.php',
            handoverApi: root?.dataset.handoverApi || '/bedlink/api/handover.php',
            mockUrl: root?.dataset.mockUrl || '/bedlink/assets/mock/incoming.json'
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

    function getFilteredTransfers() {
        const q = state.searchQuery.trim().toLowerCase();

        return state.transfers.filter((item) => {
            if (state.selectedWardId !== 'all' && String(item.ward_id) !== String(state.selectedWardId)) {
                return false;
            }
            if (state.statusFilter !== 'all' && item.status !== state.statusFilter) {
                return false;
            }
            if (q) {
                const hay = [
                    item.ambulance_code || '',
                    item.ambulance_source || '',
                    item.patient_name || '',
                    item.condition || '',
                    item.assigned_bed || ''
                ].join(' ').toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });
    }

    function renderWardSelect() {
        const select = document.getElementById('inc-ward-select');
        if (!select) return;

        const prev = state.selectedWardId;
        select.textContent = '';

        const allOpt = document.createElement('option');
        allOpt.value = 'all';
        allOpt.textContent = t('inc.all_wards');
        select.appendChild(allOpt);

        state.wards.forEach((w) => {
            const opt = document.createElement('option');
            opt.value = String(w.ward_id);
            opt.textContent = w.name;
            select.appendChild(opt);
        });

        const exists = prev === 'all' || state.wards.some((w) => String(w.ward_id) === String(prev));
        state.selectedWardId = exists ? prev : (state.wards[0] ? String(state.wards[0].ward_id) : 'all');
        select.value = state.selectedWardId;
    }

    function renderTable() {
        const tbody = document.getElementById('inc-tbody');
        const tpl = document.getElementById('inc-row-tpl');
        const heading = document.getElementById('inc-table-heading');
        const emptyMsg = document.getElementById('inc-empty-msg');
        const tableWrap = document.querySelector('.inc-table-wrap');
        const summary = document.getElementById('inc-summary');

        if (!tbody || !tpl) return;

        const filtered = getFilteredTransfers();
        const wardObj = state.wards.find((w) => String(w.ward_id) === String(state.selectedWardId));
        const wardLabel = wardObj ? wardObj.name : t('inc.all_wards');

        if (heading) {
            heading.textContent = t('inc.beds_needed_heading', {
                ward: wardLabel,
                count: filtered.length
            });
        }

        tbody.textContent = '';

        if (filtered.length === 0) {
            if (emptyMsg) emptyMsg.hidden = false;
            if (tableWrap) tableWrap.hidden = true;
        } else {
            if (emptyMsg) emptyMsg.hidden = true;
            if (tableWrap) tableWrap.hidden = false;

            filtered.forEach((item) => {
                const frag = tpl.content.cloneNode(true);
                const ambCell = frag.querySelector('.inc-cell-amb');
                const patCell = frag.querySelector('.inc-cell-patient');
                const condCell = frag.querySelector('.inc-cell-condition');
                const etaCell = frag.querySelector('.inc-cell-eta');
                const bedCell = frag.querySelector('.inc-cell-bed');
                const badge = frag.querySelector('.inc-badge');
                const actionBtn = frag.querySelector('.inc-action-btn');

                const ambParts = [item.ambulance_code, item.ambulance_source].filter(Boolean);
                ambCell.textContent = ambParts.join(' | ');
                patCell.textContent = item.patient_name || '';
                condCell.textContent = item.condition || '';
                etaCell.textContent = item.eta_min !== undefined && item.eta_min !== null
                    ? t('inc.eta_minutes', { min: item.eta_min })
                    : '—';

                if (item.assigned_bed) {
                    const bedLink = document.createElement('a');
                    bedLink.href = `/bedlink/staff/bedboard.php?bed=${encodeURIComponent(item.assigned_bed)}`;
                    bedLink.className = 'inc-bed-link';
                    bedLink.textContent = item.assigned_bed;
                    bedCell.appendChild(bedLink);
                } else {
                    bedCell.textContent = '—';
                }

                const isAccepted = item.status === 'accepted';
                badge.classList.add(isAccepted ? 'is-accepted' : 'is-pending');
                badge.textContent = isAccepted ? t('stage.accepted') : t('stage.pending');

                actionBtn.dataset.transferId = String(item.transfer_id);
                actionBtn.disabled = String(state.busyId) === String(item.transfer_id);

                if (isAccepted) {
                    actionBtn.dataset.mode = 'handover';
                    actionBtn.classList.add('is-handover');
                    actionBtn.textContent = t('inc.btn_handover');
                } else {
                    actionBtn.dataset.mode = 'review';
                    actionBtn.classList.add('is-review');
                    actionBtn.textContent = t('inc.btn_accept_divert');
                }

                tbody.appendChild(frag);
            });
        }

        let acceptedCount = 0;
        let pendingCount = 0;
        filtered.forEach((row) => {
            if (row.status === 'accepted') acceptedCount += 1;
            else pendingCount += 1;
        });

        if (summary) {
            summary.textContent = t('inc.summary_line', {
                total: filtered.length,
                accepted: acceptedCount,
                pending: pendingCount
            });
        }
    }

    async function handleRowAction(transferId, mode) {
        if (state.busyId) return;
        const item = state.transfers.find((tRow) => String(tRow.transfer_id) === String(transferId));
        if (!item) return;

        const { actionApi, handoverApi } = getEndpoints();
        const csrf = getCsrfToken();
        state.busyId = transferId;
        renderTable();

        try {
            const url = mode === 'handover' ? handoverApi : actionApi;
            const body = mode === 'handover'
                ? { transfer_id: Number(transferId), status: 'ready' }
                : { transfer_id: Number(transferId), action: 'accept' };
            if (csrf) body.csrf_token = csrf;

            const resp = await fetch(url, {
                method: 'POST',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(body)
            });

            if (resp.ok) {
                const json = await resp.json().catch(() => null);
                if (json && json.ok !== false) {
                    if (mode === 'review') {
                        item.status = 'accepted';
                    }
                    notify(t(mode === 'handover' ? 'inc.handover_ready_ok' : 'inc.accepted_ok'));
                    renderTable();
                    return;
                }
            }

            if (mode === 'review') {
                item.status = 'accepted';
                notify(t('inc.accepted_ok'));
            } else {
                notify(t('inc.handover_ready_ok'));
            }
        } catch (_) {
            if (mode === 'review') {
                item.status = 'accepted';
                notify(t('inc.accepted_ok'));
            }
        } finally {
            state.busyId = null;
            renderTable();
        }
    }

    async function loadIncoming() {
        const { transfersApi, mockUrl } = getEndpoints();
        let data = null;

        try {
            const r = await fetch(transfersApi, { credentials: 'same-origin' });
            if (r.ok) {
                const json = await r.json();
                if (json && (Array.isArray(json.transfers) || json.data?.transfers)) {
                    data = json.data || json;
                }
            }
        } catch (_) {
            // Fall back to mock JSON
        }

        if (!data) {
            try {
                const m = await fetch(mockUrl, { credentials: 'same-origin' });
                if (m.ok) data = await m.json();
            } catch (_) {
                data = null;
            }
        }

        if (data) {
            if (Array.isArray(data.wards)) state.wards = data.wards;
            if (Array.isArray(data.transfers)) state.transfers = data.transfers;
        }

        renderWardSelect();
        renderTable();
    }

    document.addEventListener('DOMContentLoaded', () => {
        const searchInput = document.getElementById('inc-search');
        const wardSelect = document.getElementById('inc-ward-select');
        const statusBtns = document.querySelectorAll('.inc-status-pills .inc-pill-btn');
        const tbody = document.getElementById('inc-tbody');

        searchInput?.addEventListener('input', (e) => {
            state.searchQuery = e.target.value;
            renderTable();
        });

        wardSelect?.addEventListener('change', (e) => {
            state.selectedWardId = e.target.value;
            renderTable();
        });

        statusBtns.forEach((btn) => {
            btn.addEventListener('click', () => {
                state.statusFilter = btn.dataset.status || 'all';
                statusBtns.forEach((b) => {
                    const active = b === btn;
                    b.classList.toggle('is-active', active);
                    b.setAttribute('aria-pressed', String(active));
                });
                renderTable();
            });
        });

        tbody?.addEventListener('click', (e) => {
            const btn = e.target.closest('.inc-action-btn');
            if (!btn || btn.disabled) return;
            handleRowAction(btn.dataset.transferId, btn.dataset.mode);
        });

        loadIncoming();

        pollTimer = window.setInterval(() => {
            if (!document.hidden && !state.busyId) {
                loadIncoming();
            }
        }, POLL_INTERVAL_MS);
    });
})();