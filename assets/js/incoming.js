/* BedLink Incoming Transfers Queue (STF-02) */

(() => {
    'use strict';

    const POLL_INTERVAL_MS = 10000;

    const state = {
        statusFilter: 'all',
        searchQuery: '',
        incoming: [],
        rejectingTransferId: null,
        busyId: null
    };

    let pollTimer = null;
    let countdownTimer = null;

    function getEndpoints() {
        const root = document.getElementById('inc-page');
        return {
            transfersApi: root?.dataset.transfersApi || '/bedlink/api/incoming.php',
            actionApi: root?.dataset.actionApi || '/bedlink/api/transfer.php'
        };
    }

    function notify(msg) {
        if (typeof toast === 'function') toast(msg);
    }

    function closeRejectBox() {
        state.rejectingTransferId = null;
        const rejectBox = document.getElementById('inc-reject-box');
        const rejectInput = document.getElementById('inc-reject-reason');
        if (rejectBox) rejectBox.hidden = true;
        if (rejectInput) rejectInput.value = '';
    }

    function getFilteredIncoming() {
        const q = state.searchQuery.trim().toLowerCase();

        return state.incoming.filter((item) => {
            if (state.statusFilter !== 'all' && item.stage !== state.statusFilter) {
                return false;
            }
            if (q) {
                const hay = [
                    item.unit || '',
                    item.triage || '',
                    item.treatment || '',
                    item.details || '',
                    item.bed_label || '',
                    item.claimed_by_name || ''
                ].join(' ').toLowerCase();
                if (!hay.includes(q)) return false;
            }
            return true;
        });
    }

    function renderTable() {
        const tbody = document.getElementById('inc-tbody');
        const tpl = document.getElementById('inc-row-tpl');
        const heading = document.getElementById('inc-table-heading');
        const emptyMsg = document.getElementById('inc-empty-msg');
        const tableWrap = document.querySelector('.inc-table-wrap');
        const summary = document.getElementById('inc-summary');

        if (!tbody || !tpl) return;

        if (state.rejectingTransferId !== null) {
            const activeTarget = state.incoming.find(
                (it) => String(it.transfer_id) === String(state.rejectingTransferId)
            );
            if (!activeTarget || activeTarget.stage !== 'pending') {
                closeRejectBox();
            }
        }

        const filtered = getFilteredIncoming();

        if (heading) {
            heading.textContent = t('inc.beds_needed_heading', {
                ward: t('inc.all_wards'),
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
                const row = frag.querySelector('.inc-row');
                const ambCell = frag.querySelector('.inc-cell-amb');
                const patCell = frag.querySelector('.inc-cell-patient');
                const condCell = frag.querySelector('.inc-cell-condition');
                const etaCell = frag.querySelector('.inc-cell-eta');
                const bedCell = frag.querySelector('.inc-cell-bed');
                const badge = frag.querySelector('.inc-badge');
                const acceptBtn = frag.querySelector('.inc-accept-btn');
                const rejectBtn = frag.querySelector('.inc-reject-btn');

                if (row) {
                    row.dataset.transferId = String(item.transfer_id);
                }

                const distPart = item.distance_km !== undefined && item.distance_km !== null
                    ? `${item.distance_km} km`
                    : '';
                const alarmPrefix = item.alarm ? '⚠ ' : '';
                ambCell.textContent = alarmPrefix + [item.unit || '', distPart].filter(Boolean).join(' · ');
                patCell.textContent = item.details || item.triage || '';
                condCell.textContent = item.triage || item.treatment || '';
                etaCell.textContent = item.eta_min !== undefined && item.eta_min !== null
                    ? t('inc.eta_minutes', { min: item.eta_min })
                    : '—';

                if (item.bed_label) {
                    const bedLink = document.createElement('a');
                    bedLink.href = `/bedlink/staff/bedboard.php?bed=${encodeURIComponent(item.bed_label)}`;
                    bedLink.className = 'inc-bed-link';
                    bedLink.textContent = item.bed_label;
                    bedCell.appendChild(bedLink);
                } else {
                    bedCell.textContent = '—';
                }

                const isAccepted = item.stage === 'accepted' || item.stage === 'in_transit';
                badge.classList.remove('is-accepted', 'is-pending');
                badge.classList.add(isAccepted ? 'is-accepted' : 'is-pending');
                badge.textContent = isAccepted ? t('stage.accepted') : t('stage.pending');

                const isBusy = String(state.busyId) === String(item.transfer_id);

                acceptBtn.dataset.transferId = String(item.transfer_id);
                acceptBtn.disabled = isBusy || isAccepted;
                acceptBtn.classList.add('is-handover');
                acceptBtn.textContent = isAccepted ? t('stage.accepted') : t('inc.btn_accept');

                const secLeft = Math.max(0, Number(item.seconds_to_reject ?? 0));
                rejectBtn.dataset.transferId = String(item.transfer_id);
                if (secLeft > 0 && item.stage === 'pending') {
                    rejectBtn.hidden = false;
                    rejectBtn.disabled = isBusy;
                    rejectBtn.textContent = `${t('inc.btn_reject')} (${secLeft}s)`;
                } else {
                    rejectBtn.hidden = true;
                    rejectBtn.disabled = true;
                }

                tbody.appendChild(frag);
            });
        }

        let acceptedCount = 0;
        let pendingCount = 0;
        filtered.forEach((row) => {
            if (row.stage === 'accepted' || row.stage === 'in_transit') acceptedCount += 1;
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

    function tickRejectCountdownsInPlace() {
        let shouldCloseReject = false;

        state.incoming.forEach((item) => {
            if (item.stage !== 'pending') return;
            const sec = Math.max(0, Number(item.seconds_to_reject ?? 0));
            const nextSec = sec > 0 ? sec - 1 : 0;
            item.seconds_to_reject = nextSec;

            const btn = document.querySelector(`.inc-reject-btn[data-transfer-id="${item.transfer_id}"]`);
            if (!btn) return;

            if (nextSec > 0) {
                btn.hidden = false;
                btn.textContent = `${t('inc.btn_reject')} (${nextSec}s)`;
            } else {
                btn.hidden = true;
                btn.disabled = true;
                if (String(state.rejectingTransferId) === String(item.transfer_id)) {
                    shouldCloseReject = true;
                }
            }
        });

        if (shouldCloseReject) {
            closeRejectBox();
        }
    }

    async function sendTransferAction(transferId, action, reason = '') {
        if (state.busyId) return;
        const { actionApi } = getEndpoints();
        state.busyId = transferId;
        renderTable();

        try {
            const payload = {
                transfer_id: Number(transferId),
                action
            };
            if (action === 'reject') {
                payload.reason = reason;
            }

            const res = await api(actionApi, {
                method: 'POST',
                body: payload
            });

            if (res && res.ok) {
                closeRejectBox();
                notify(t(action === 'accept' ? 'inc.accepted_ok' : 'inc.rejected_ok'));
                await loadIncoming();
            } else {
                notify((res && res.error) || t('bb.save_failed'));
            }
        } catch (_) {
            notify(t('bb.save_failed'));
        } finally {
            state.busyId = null;
            renderTable();
        }
    }

    async function loadIncoming() {
        const { transfersApi } = getEndpoints();
        const res = await api(transfersApi);
        if (!res || !res.ok || !res.data) {
            throw new Error((res && res.error) || t('bb.save_failed'));
        }

        state.incoming = Array.isArray(res.data.incoming) ? res.data.incoming : [];
        renderTable();
    }

    document.addEventListener('DOMContentLoaded', async () => {
        const searchInput = document.getElementById('inc-search');
        const statusBtns = document.querySelectorAll('.inc-status-pills .inc-pill-btn');
        const tbody = document.getElementById('inc-tbody');
        const rejectBox = document.getElementById('inc-reject-box');
        const rejectInput = document.getElementById('inc-reject-reason');
        const rejectConfirm = document.getElementById('inc-reject-confirm');
        const rejectCancel = document.getElementById('inc-reject-cancel');

        searchInput?.addEventListener('input', (e) => {
            state.searchQuery = e.target.value;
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
            const acceptBtn = e.target.closest('.inc-accept-btn');
            if (acceptBtn && !acceptBtn.disabled) {
                sendTransferAction(acceptBtn.dataset.transferId, 'accept');
                return;
            }

            const rejectBtn = e.target.closest('.inc-reject-btn');
            if (rejectBtn && !rejectBtn.disabled) {
                state.rejectingTransferId = rejectBtn.dataset.transferId;
                if (rejectBox) rejectBox.hidden = false;
                if (rejectInput) {
                    rejectInput.value = '';
                    rejectInput.focus();
                }
            }
        });

        rejectConfirm?.addEventListener('click', () => {
            if (!state.rejectingTransferId) return;
            const reason = (rejectInput?.value || '').trim();
            if (!reason) {
                notify(t('inc.reject_reason_required'));
                rejectInput?.focus();
                return;
            }
            sendTransferAction(state.rejectingTransferId, 'reject', reason);
        });

        rejectCancel?.addEventListener('click', closeRejectBox);

        try {
            await loadIncoming();
        } catch (_) {
            notify(t('bb.save_failed'));
        }

        countdownTimer = window.setInterval(tickRejectCountdownsInPlace, 1000);

        pollTimer = window.setInterval(() => {
            if (!document.hidden && !state.busyId && !state.rejectingTransferId) {
                loadIncoming().catch(() => {});
            }
        }, POLL_INTERVAL_MS);
    });
})();