/* BedLink active trip screen: countdown, stage & handover ticks, divert / reject reroute, arrival, cancel, live GPS.
   Wired to the real APIs: trip.php (read), transfer.php (arrived / cancel), hold.php (reroute), location.php (GPS). */

(() => {
    'use strict';

    const TRIP_API = '/bedlink/api/trip.php';
    const TRANSFER_API = '/bedlink/api/transfer.php';
    const HOLD_API = '/bedlink/api/hold.php';
    const LOCATION_API = '/bedlink/api/location.php';
    const POLL_INTERVAL_MS = 5000;
    const GPS_INTERVAL_MS = 15000;          // location.php keeps at most one point per 10 s
    const LOW_TIME_SECONDS = 5 * 60;

    const STAGE_ORDER = ['pending', 'accepted', 'in_transit', 'arrived'];
    const ENDED_STAGES = ['expired', 'cancelled', 'turned_away'];

    const state = {
        tripId: null,
        hospitalId: null,
        hospitalName: '',
        wardType: '',
        bedCode: '',
        bloodType: null,
        bloodUnits: 0,
        phone: '',
        lat: null,            // hospital position (for Navigate)
        lng: null,
        pos: null,            // this ambulance's last GPS fix
        stage: 'pending',
        handoverTicks: { sent: false, seen: false, ready: false },
        expiresAtMs: null,
        remainingSeconds: 0,
        expiredChecked: false,
        diverting: false,
        divertReason: '',
        replacementHospital: null,
        busy: false
    };

    const params = new URLSearchParams(window.location.search);
    state.tripId = Number(params.get('transfer_id') || params.get('trip_id')) || null;

    let countdownTimer = null;
    let pollTimer = null;
    let gpsTimer = null;

    function setText(id, text) {
        const el = document.getElementById(id);
        if (el && text !== undefined && text !== null) {
            el.textContent = String(text);
        }
    }

    function say(message, type) {
        if (typeof toast === 'function') toast(message, type);
    }

    function formatCountdown(totalSec) {
        const safe = Math.max(0, Math.floor(totalSec));
        const mins = Math.floor(safe / 60);
        const secs = safe % 60;
        return (mins < 10 ? '0' + mins : String(mins)) + ':' + (secs < 10 ? '0' + secs : String(secs));
    }

    function updateCountdownDisplay() {
        setText('trip-countdown', formatCountdown(state.remainingSeconds));
        setText('trip-timer-caption', t('trip.held_for'));

        const timerBox = document.getElementById('trip-timer-box');
        if (!timerBox) return;
        const isLow = state.remainingSeconds > 0 && state.remainingSeconds < LOW_TIME_SECONDS;
        timerBox.classList.toggle('is-urgent', isLow || state.remainingSeconds <= 0);
    }

    function renderStages() {
        const activeIndex = STAGE_ORDER.indexOf(state.stage);
        document.querySelectorAll('#trip-stages .amb-trip__stage').forEach((li, idx) => {
            li.classList.remove('is-done', 'is-current', 'is-upcoming');
            if (activeIndex === -1) li.classList.add('is-upcoming');
            else if (idx < activeIndex) li.classList.add('is-done');
            else if (idx === activeIndex) li.classList.add('is-current');
            else li.classList.add('is-upcoming');
        });
    }

    function renderHandoverTicks() {
        document.querySelectorAll('#trip-handover-ticks .amb-trip__tick').forEach((li) => {
            const active = Boolean(state.handoverTicks[li.dataset.tick]);
            li.classList.toggle('is-done', active);
            li.classList.toggle('is-pending', !active);
            const mark = li.querySelector('.amb-trip__tick-mark');
            if (mark) mark.textContent = active ? '✓' : '';
        });
    }

    function renderAlertBanner() {
        const box = document.getElementById('trip-alert-box');
        const textEl = document.getElementById('trip-alert-text');
        const holdBtn = document.getElementById('trip-hold-instead-btn');
        const holdLabel = document.getElementById('trip-hold-instead-label');
        if (!box || !textEl) return;

        if (state.diverting || state.divertReason) {
            box.hidden = false;
            box.classList.toggle('is-diverting', state.diverting);
            textEl.textContent = state.diverting
                ? t('trip.diverting')
                : t('trip.rejected', { reason: state.divertReason });

            const alt = state.replacementHospital;
            if (holdBtn && holdLabel && alt && alt.name) {
                holdLabel.textContent = t('trip.hold_instead', { name: alt.name, min: alt.eta_min ?? '' });
                holdBtn.hidden = false;
            } else if (holdBtn) {
                holdBtn.hidden = true;
            }
            return;
        }

        box.hidden = true;
        if (holdBtn) holdBtn.hidden = true;
    }

    function updateLinksAndButtons() {
        const navLink = document.getElementById('trip-navigate-link');
        if (navLink) {
            const hasCoords = state.lat !== null && state.lat !== undefined &&
                state.lng !== null && state.lng !== undefined;
            const dest = hasCoords ? `${state.lat},${state.lng}` : state.hospitalName;
            navLink.href = dest
                ? 'https://www.google.com/maps/dir/?api=1&destination=' + encodeURIComponent(dest)
                : '#';
        }
        const handoverLink = document.getElementById('trip-handover-link');
        if (handoverLink && state.tripId) {
            handoverLink.href = '/bedlink/ambulance/handover.php?transfer_id=' + encodeURIComponent(state.tripId);
        }
        const callLink = document.getElementById('trip-call-link');
        if (callLink) callLink.href = state.phone ? `tel:${state.phone}` : 'tel:112';
    }

    /* ---------- read the trip (api/trip.php) ---------- */
    function applyTripData(d) {
        if (!d || typeof d !== 'object') return;

        const hosp = d.hospital && typeof d.hospital === 'object' ? d.hospital : {};
        const ticks = d.ticks && typeof d.ticks === 'object' ? d.ticks : {};

        state.tripId = d.transfer_id ?? state.tripId;
        state.hospitalId = hosp.hospital_id ?? null;
        state.hospitalName = hosp.name || '';
        state.phone = hosp.phone || '';
        state.lat = hosp.lat ?? null;
        state.lng = hosp.lng ?? null;
        state.bedCode = d.bed_label || '';
        state.wardType = d.ward_type || '';
        state.bloodType = d.blood_type || null;
        state.bloodUnits = Number(d.blood_units) || 0;

        if (STAGE_ORDER.includes(d.stage)) state.stage = d.stage;

        // api/trip.php says { sent, seen, team_ready }; the page's ticks are sent / seen / ready
        state.handoverTicks = {
            sent: !!ticks.sent,
            seen: !!ticks.seen,
            ready: !!ticks.team_ready
        };

        state.remainingSeconds = Math.max(0, Number(d.seconds_left) || 0);
        state.expiresAtMs = state.remainingSeconds > 0 ? Date.now() + state.remainingSeconds * 1000 : null;
        if (state.remainingSeconds > 0) {
            state.expiredChecked = false;
        }

        // alert = null, or { type: 'rejected' | 'diverting', message, next_best }
        const alert = d.alert && typeof d.alert === 'object' ? d.alert : null;
        state.diverting = !!alert && alert.type === 'diverting';
        state.divertReason = alert && alert.type === 'rejected'
            ? (alert.message || t('trip.no_reason'))
            : '';
        state.replacementHospital = alert && alert.next_best && typeof alert.next_best === 'object'
            ? alert.next_best
            : null;

        setText('trip-hospital-name', state.hospitalName);
        setText('trip-bed-label', state.bedCode ? t('trip.bed_code', { code: state.bedCode }) : '');

        renderStages();
        renderHandoverTicks();
        renderAlertBanner();
        updateCountdownDisplay();
        updateLinksAndButtons();
    }

    async function loadTrip() {
        if (!state.tripId) {
            window.location.replace('/bedlink/ambulance/index.php');
            return;
        }

        let res;
        try {
            res = await api(`${TRIP_API}?transfer_id=${encodeURIComponent(state.tripId)}`);
        } catch (_) {
            return; // network blip: keep what is on screen
        }

        if (!res || !res.ok) {
            // not this crew's trip, or it no longer exists
            if (res && res.status === 404) window.location.replace('/bedlink/ambulance/index.php');
            return;
        }

        const d = res.data;
        if (!d) return;

        if (ENDED_STAGES.includes(d.stage)) {           // hold ran out or the trip was closed elsewhere
            say(t('trip.ended'), 'error');
            window.setTimeout(() => window.location.replace('/bedlink/ambulance/index.php'), 1500);
            return;
        }
        applyTripData(d);
    }

    function setMutatingButtonsDisabled(disabled) {
        state.busy = disabled;
        ['trip-arrived-btn', 'trip-cancel-btn', 'trip-hold-instead-btn'].forEach((id) => {
            const btn = document.getElementById(id);
            if (btn) btn.disabled = disabled;
        });
    }

    function failMessage(res) {
        return (res && res.error) || t('err.server');
    }

    /* ---------- actions (api/transfer.php, api/hold.php) ---------- */
    function moveTrip(action, reason) {
        return api(TRANSFER_API, { method: 'POST', body: { transfer_id: state.tripId, action, reason } });
    }

    async function handleArrived() {
        if (state.busy) return;
        setMutatingButtonsDisabled(true);

        // The state machine has no pending -> arrived: a crew that taps Arrived early goes in_transit first.
        if (state.stage === 'pending') {
            const first = await moveTrip('in_transit');
            if (!first || (!first.ok && first.code !== 'ILLEGAL_STAGE')) {
                say(failMessage(first), 'error');
                setMutatingButtonsDisabled(false);
                return;
            }
        }

        const res = await moveTrip('arrived');
        if (res && res.ok) {
            state.stage = 'arrived';
            state.remainingSeconds = 0;
            state.expiresAtMs = null;
            renderStages();
            updateCountdownDisplay();
            say(t('trip.arrived'));
            window.location.assign('/bedlink/ambulance/handover.php?transfer_id=' + encodeURIComponent(state.tripId));
            return;
        }
        say(failMessage(res), 'error');
        setMutatingButtonsDisabled(false);
    }

    async function handleCancelTrip() {
        if (state.busy) return;
        const ok = typeof confirmDialog === 'function'
            ? await confirmDialog(t('trip.confirm_cancel'))
            : window.confirm(t('trip.confirm_cancel'));
        if (!ok) return;

        setMutatingButtonsDisabled(true);
        const res = await moveTrip('cancel', t('trip.cancel_reason'));   // transfer.php wants a reason; it frees the bed

        if (res && res.ok) {
            say(t('trip.cancel'));
            window.location.assign('/bedlink/ambulance/index.php');
            return;
        }
        say(failMessage(res), 'error');
        setMutatingButtonsDisabled(false);
    }

    // Divert or reject: hold a bed at the next best hospital. hold.php frees the old bed itself (replaces_transfer_id).
    async function handleHoldInstead() {
        const alt = state.replacementHospital;
        if (state.busy || !alt || !alt.hospital_id) return;
        setMutatingButtonsDisabled(true);

        const from = state.pos || {
            lat: alt.lat ?? null,
            lng: alt.lng ?? null
        };

        const res = await api(HOLD_API, {
            method: 'POST',
            body: {
                hospital_id: alt.hospital_id,
                ward_type: alt.ward_type || state.wardType,
                blood_type: state.bloodUnits > 0 ? state.bloodType : null,
                blood_units: state.bloodUnits,
                lat: from.lat,
                lng: from.lng,
                replaces_transfer_id: state.tripId
            }
        });

        if (res && res.ok && res.data && res.data.transfer_id) {
            window.location.assign('/bedlink/ambulance/trip.php?transfer_id=' + encodeURIComponent(res.data.transfer_id));
            return;
        }
        say(failMessage(res), 'error');
        setMutatingButtonsDisabled(false);
    }

    /* ---------- live GPS (api/location.php) ---------- */
    function startGps() {
        if (!('geolocation' in navigator)) return;
        navigator.geolocation.watchPosition(
            (p) => { state.pos = { lat: p.coords.latitude, lng: p.coords.longitude, accuracy: p.coords.accuracy }; },
            () => { /* no GPS: the trip still works, the hold just does not auto-extend */ },
            { enableHighAccuracy: true, maximumAge: 10000, timeout: 15000 }
        );

        const send = () => {
            if (!state.pos || document.hidden || state.stage === 'arrived') return;
            // Only crews may post positions: for other roles this answers 403 and is ignored.
            api(LOCATION_API, {
                method: 'POST',
                body: { lat: state.pos.lat, lng: state.pos.lng, accuracy: Math.round(state.pos.accuracy || 0) }
            }).then((res) => {
                if (res && res.ok && res.data && res.data.hold_until) loadTrip();   // moving closer extended the hold
            }).catch(() => {});
        };
        gpsTimer = window.setInterval(send, GPS_INTERVAL_MS);
    }

    /* ---------- loops ---------- */
    function startCountdownLoop() {
        if (countdownTimer) window.clearInterval(countdownTimer);
        countdownTimer = window.setInterval(() => {
            if (state.stage === 'arrived') return;
            if (state.expiresAtMs) {
                state.remainingSeconds = Math.max(0, Math.floor((state.expiresAtMs - Date.now()) / 1000));
            }
            updateCountdownDisplay();

            if (state.remainingSeconds <= 0 && !state.expiredChecked && !state.busy) {
                state.expiredChecked = true;
                loadTrip();
            }
        }, 1000);
    }

    function startPollingLoop() {
        if (pollTimer) window.clearInterval(pollTimer);
        pollTimer = window.setInterval(() => {
            if (document.hidden || state.busy) return;
            loadTrip();
        }, POLL_INTERVAL_MS);
    }

    document.addEventListener('DOMContentLoaded', async () => {
        document.getElementById('trip-arrived-btn')?.addEventListener('click', handleArrived);
        document.getElementById('trip-cancel-btn')?.addEventListener('click', handleCancelTrip);
        document.getElementById('trip-hold-instead-btn')?.addEventListener('click', handleHoldInstead);

        await loadTrip();
        startCountdownLoop();
        startPollingLoop();
        startGps();
    });
})();