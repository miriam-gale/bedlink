/* BedLink Active Ambulance Trip Controller
   - Polls api/trip.php every 5s and ticks countdown every 1s.
   - Handles alert text, 00:00 hold expiry, and confirmDialog() before cancelling. */

(() => {
    'use strict';

    const POLL_MS = 5000;
    const STAGE_ORDER = ['pending', 'accepted', 'in_transit', 'arrived'];

    const state = {
        transferId: null,
        stage: 'pending',
        secondsLeft: 0,
        hospital: null,
        bedLabel: '',
        ticks: { sent: false, seen: false, team_ready: false },
        alert: null,
        busy: false
    };

    let pollTimer = null;
    let tickTimer = null;
    let expiredSyncTriggered = false;

    function getTransferId() {
        const params = new URLSearchParams(window.location.search);
        const fromQuery = Number(params.get('transfer_id') || 0);
        if (fromQuery > 0) return fromQuery;

        const root = document.getElementById('trip-page');
        const fromData = Number(root?.dataset.transferId || 0);
        return fromData > 0 ? fromData : null;
    }

    function getEndpoints() {
        const root = document.getElementById('trip-page');
        return {
            tripApi: root?.dataset.tripApi || '/bedlink/api/trip.php',
            transferApi: root?.dataset.transferApi || '/bedlink/api/transfer.php',
            holdApi: root?.dataset.holdApi || '/bedlink/api/hold.php'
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

    async function askConfirm(message) {
        if (typeof confirmDialog === 'function') {
            return Boolean(await confirmDialog(message));
        }
        return window.confirm(message);
    }

    function formatCountdown(totalSec) {
        const safe = Math.max(0, Math.floor(Number(totalSec) || 0));
        const mins = Math.floor(safe / 60);
        const secs = safe % 60;
        return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
    }

    function setHospitalImage(hospital) {
        const img = document.getElementById('trip-hospital-img');
        if (!img || !hospital) return;
        const mapById = {
            1: '/bedlink/assets/img/hospital-korle-bu.png',
            2: '/bedlink/assets/img/hospital-ridge.png',
            3: '/bedlink/assets/img/hospital-military.png'
        };
        img.src = hospital.image || mapById[Number(hospital.hospital_id)] || '/bedlink/assets/img/hospital-korle-bu.png';
    }

    function renderCountdown() {
        const countdownEl = document.getElementById('trip-countdown');
        const captionEl = document.getElementById('trip-timer-caption');
        const timerBox = document.getElementById('trip-timer-box');
        const expiredNote = document.getElementById('trip-expired-note');

        const isExpired = state.secondsLeft <= 0;
        if (countdownEl) {
            countdownEl.textContent = formatCountdown(state.secondsLeft);
        }
        if (captionEl) {
            captionEl.textContent = isExpired ? t('trip.hold_expired_short') : t('trip.hold_timer_label');
        }
        if (timerBox) {
            timerBox.classList.toggle('is-urgent', isExpired || state.secondsLeft <= 120);
        }
        if (expiredNote) {
            expiredNote.hidden = !isExpired;
            expiredNote.textContent = isExpired ? t('trip.hold_expired') : '';
        }
    }

    function renderStages() {
        const items = document.querySelectorAll('#trip-stages .amb-trip__stage');
        const currentIdx = STAGE_ORDER.indexOf(state.stage);

        items.forEach((li) => {
            const stg = li.dataset.stage;
            const idx = STAGE_ORDER.indexOf(stg);
            const isDone = currentIdx > idx || (state.stage === 'arrived' && idx === currentIdx);
            const isCurrent = currentIdx === idx && state.stage !== 'arrived';

            li.classList.toggle('is-done', isDone);
            li.classList.toggle('is-current', isCurrent);
        });
    }

    function renderTicks() {
        const mapping = {
            sent: Boolean(state.ticks?.sent),
            seen: Boolean(state.ticks?.seen),
            ready: Boolean(state.ticks?.team_ready)
        };

        document.querySelectorAll('#trip-handover-ticks .amb-trip__tick').forEach((li) => {
            const key = li.dataset.tick;
            const done = Boolean(mapping[key]);
            li.classList.toggle('is-done', done);
            const mark = li.querySelector('.amb-trip__tick-mark');
            if (mark) mark.textContent = done ? '✓' : '';
        });
    }

    function renderAlert() {
        const alertBox = document.getElementById('trip-alert-box');
        const alertText = document.getElementById('trip-alert-text');
        const holdBtn = document.getElementById('trip-hold-instead-btn');
        const holdLabel = document.getElementById('trip-hold-instead-label');

        if (!alertBox || !alertText) return;

        if (!state.alert) {
            alertBox.hidden = true;
            alertText.textContent = '';
            if (holdBtn) holdBtn.hidden = true;
            return;
        }

        alertBox.hidden = false;
        const customMsg = typeof state.alert.message === 'string' ? state.alert.message.trim() : '';
        if (customMsg) {
            alertText.textContent = customMsg;
        } else if (state.alert.type === 'rejected') {
            alertText.textContent = t('trip.alert_rejected');
        } else {
            alertText.textContent = t('trip.alert_diverting');
        }

        const nextBest = state.alert.next_best;
        if (holdBtn && holdLabel) {
            if (nextBest && nextBest.name) {
                holdBtn.hidden = false;
                holdBtn.dataset.hospitalId = String(nextBest.hospital_id || '');
                holdLabel.textContent = nextBest.eta_min !== undefined
                    ? t('trip.hold_instead_eta', { name: nextBest.name, eta: nextBest.eta_min })
                    : t('trip.hold_instead_name', { name: nextBest.name });
            } else {
                holdBtn.hidden = true;
            }
        }
    }

    function renderAll() {
        const hospName = document.getElementById('trip-hospital-name');
        const bedLabel = document.getElementById('trip-bed-label');
        const navLink = document.getElementById('trip-navigate-link');
        const callLink = document.getElementById('trip-call-link');
        const arrivedBtn = document.getElementById('trip-arrived-btn');
        const cancelBtn = document.getElementById('trip-cancel-btn');

        if (hospName) hospName.textContent = state.hospital?.name || '';
        if (bedLabel) {
            bedLabel.textContent = state.bedLabel
                ? t('trip.bed_assigned', { bed: state.bedLabel })
                : '';
        }

        setHospitalImage(state.hospital);

        if (navLink && state.hospital?.lat && state.hospital?.lng) {
            navLink.href = `https://www.google.com/maps/dir/?api=1&destination=${encodeURIComponent(`${state.hospital.lat},${state.hospital.lng}`)}`;
        }
        if (callLink && state.hospital?.phone) {
            callLink.href = `tel:${state.hospital.phone.replace(/[^+\d]/g, '')}`;
        }

        const terminal = ['arrived', 'cancelled', 'rejected', 'expired'].includes(state.stage);
        if (arrivedBtn) arrivedBtn.disabled = state.busy || terminal || state.stage === 'arrived';
        if (cancelBtn) cancelBtn.disabled = state.busy || terminal;

        renderCountdown();
        renderStages();
        renderTicks();
        renderAlert();
    }

    function applyTripPayload(raw) {
        if (!raw || typeof raw !== 'object') return;
        const d = raw.data && typeof raw.data === 'object' ? raw.data : raw;

        const prevSeconds = state.secondsLeft;
        state.transferId = d.transfer_id ?? state.transferId;
        state.stage = d.stage || state.stage;
        state.secondsLeft = Math.max(0, Number(d.seconds_left ?? state.secondsLeft ?? 0));
        state.hospital = d.hospital || state.hospital;
        state.bedLabel = d.bed_label ?? state.bedLabel;
        state.ticks = d.ticks || state.ticks;
        state.alert = d.alert || null;

        if (state.secondsLeft > 0) {
            expiredSyncTriggered = false;
        } else if (prevSeconds > 0 && state.secondsLeft === 0) {
            expiredSyncTriggered = true;
        }

        renderAll();
    }

    async function fetchTrip() {
        if (!state.transferId) return;
        const { tripApi } = getEndpoints();
        const url = `${tripApi}?transfer_id=${encodeURIComponent(state.transferId)}`;

        if (typeof api === 'function') {
            const res = await api(url);
            if (res && (res.ok || res.transfer_id)) {
                applyTripPayload(res);
            }
            return;
        }

        const r = await fetch(url, { credentials: 'same-origin' });
        if (!r.ok) return;
        const json = await r.json();
        applyTripPayload(json);
    }

    async function postAction(url, bodyObj) {
        const csrf = getCsrfToken();
        const payload = { ...bodyObj };
        if (csrf) payload.csrf_token = csrf;

        if (typeof api === 'function') {
            return api(url, {
                method: 'POST',
                body: JSON.stringify(payload)
            });
        }

        const r = await fetch(url, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        return r.json().catch(() => ({ ok: r.ok }));
    }

    async function handleArrived() {
        if (state.busy || !state.transferId) return;
        const { transferApi } = getEndpoints();
        state.busy = true;
        renderAll();

        try {
            const res = await postAction(transferApi, {
                transfer_id: Number(state.transferId),
                stage: 'arrived'
            });
            if (res && res.ok !== false) {
                state.stage = 'arrived';
                notify(t('trip.arrived_ok'));
            }
        } finally {
            state.busy = false;
            renderAll();
        }
    }

    async function handleCancel() {
        if (state.busy || !state.transferId) return;

        const confirmed = await askConfirm(t('trip.confirm_cancel'));
        if (!confirmed) return;

        const { transferApi } = getEndpoints();
        state.busy = true;
        renderAll();

        try {
            const res = await postAction(transferApi, {
                transfer_id: Number(state.transferId),
                stage: 'cancelled'
            });
            if (res && res.ok !== false) {
                state.stage = 'cancelled';
                notify(t('trip.cancelled_ok'));
            }
        } finally {
            state.busy = false;
            renderAll();
        }
    }

    async function handleHoldInstead(hospitalId) {
        if (state.busy || !hospitalId) return;
        const { holdApi } = getEndpoints();
        state.busy = true;
        renderAll();

        try {
            const res = await postAction(holdApi, {
                hospital_id: Number(hospitalId),
                from_transfer_id: Number(state.transferId || 0)
            });
            if (res && res.ok && res.data?.transfer_id) {
                window.location.href = `/bedlink/ambulance/trip.php?transfer_id=${encodeURIComponent(res.data.transfer_id)}`;
                return;
            }
            notify(t('trip.hold_switched_ok'));
        } finally {
            state.busy = false;
            renderAll();
        }
    }

    document.addEventListener('DOMContentLoaded', async () => {
        state.transferId = getTransferId();

        document.getElementById('trip-arrived-btn')?.addEventListener('click', handleArrived);
        document.getElementById('trip-cancel-btn')?.addEventListener('click', handleCancel);
        document.getElementById('trip-hold-instead-btn')?.addEventListener('click', (e) => {
            const hid = e.currentTarget.dataset.hospitalId;
            handleHoldInstead(hid);
        });

        await fetchTrip();

        tickTimer = window.setInterval(() => {
            if (state.secondsLeft > 0) {
                state.secondsLeft -= 1;
                renderCountdown();
                if (state.secondsLeft === 0 && !expiredSyncTriggered) {
                    expiredSyncTriggered = true;
                    fetchTrip().catch(() => {});
                }
            }
        }, 1000);

        pollTimer = window.setInterval(() => {
            if (!document.hidden && !state.busy) {
                fetchTrip().catch(() => {});
            }
        }, POLL_MS);
    });
})();