
(() => {
    'use strict';

    const page = document.getElementById('trip-page');
    if (!page) return;

    const TRIP_API = page.dataset.tripApi;
    const TRANSFER_API = page.dataset.transferApi;
    const HOLD_API = page.dataset.holdApi;
    const LOCATION_API = page.dataset.locationApi;
    // Where to go when the trip ends: crews go back to the ambulance page, community drivers to theirs
    const HOME = page.dataset.home || '/bedlink/ambulance/index.php';
    const IS_DRIVER = page.dataset.driver === '1';

    const POLL_MS = 5000;
    const GPS_MS = 15000;
    const LOW_TIME_SECONDS = 300;

    const STAGES = [
        'pending',
        'accepted',
        'in_transit',
        'arrived'
    ];

    const ENDED_STAGES = [
        'expired',
        'cancelled',
        'turned_away'
    ];

    const state = {
        transferId: Number(page.dataset.transferId),
        stage: 'pending',
        hospitalName: '',
        hospitalPhone: '',
        hospitalLat: null,
        hospitalLng: null,
        bedLabel: '',
        wardType: '',
        bloodType: null,
        bloodUnits: 0,

        position: null,
        watchId: null,

        expiresAt: null,
        secondsLeft: 0,

        ticks: {
            sent: false,
            seen: false,
            ready: false
        },

        alert: null,
        busy: false,
        started: false,
        arrived: false
    };

    let pollTimer = null;
    let countdownTimer = null;
    let gpsSendTimer = null;
    let loading = false;

    const $ = (id) => document.getElementById(id);

    function text(id, value) {
        const el = $(id);
        if (el && value !== undefined && value !== null) {
            el.textContent = String(value);
        }
    }

    function message(value, type = '') {
        const el = $('trip-message');
        if (!el) return;

        el.textContent = value || '';
        el.dataset.type = type;
    }

    function translate(key, params = {}) {
        if (typeof t === 'function') {
            return t(key, params);
        }

        return key;
    }

    function notify(value, type = '') {
        if (typeof toast === 'function') {
            toast(value, type);
        } else {
            message(value, type);
        }
    }

    function formatTime(seconds) {
        const safe = Math.max(0, Math.floor(seconds));
        const minutes = Math.floor(safe / 60);
        const secs = safe % 60;

        return String(minutes).padStart(2, '0') +
            ':' +
            String(secs).padStart(2, '0');
    }

    function updateCountdown() {
        if (state.expiresAt) {
            state.secondsLeft = Math.max(
                0,
                Math.floor((state.expiresAt - Date.now()) / 1000)
            );
        }

        text('trip-countdown', formatTime(state.secondsLeft));

        const timer = $('trip-timer-box');
        if (timer) {
            timer.classList.toggle(
                'is-urgent',
                state.secondsLeft <= LOW_TIME_SECONDS
            );
        }
    }

    function renderStages() {
        const current = STAGES.indexOf(state.stage);

        document
            .querySelectorAll('#trip-stages .amb-trip__stage')
            .forEach((item, index) => {
                item.classList.remove(
                    'is-done',
                    'is-current',
                    'is-upcoming'
                );

                if (index < current) {
                    item.classList.add('is-done');
                } else if (index === current) {
                    item.classList.add('is-current');
                } else {
                    item.classList.add('is-upcoming');
                }
            });
    }

    function renderTicks() {
        document
            .querySelectorAll('#trip-handover-ticks .amb-trip__tick')
            .forEach((item) => {
                const key = item.dataset.tick;
                const done = Boolean(state.ticks[key]);

                item.classList.toggle('is-done', done);
                item.classList.toggle('is-pending', !done);

                const mark = item.querySelector(
                    '.amb-trip__tick-mark'
                );

                if (mark) {
                    mark.textContent = done ? '✓' : '';
                }
            });
    }

    function renderButtons() {
        const start = $('trip-start-btn');
        const arrived = $('trip-arrived-btn');
        const handover = $('trip-handover-link');

        if (start) {
            start.hidden = state.stage === 'in_transit' ||
                state.stage === 'arrived';

            start.disabled = state.busy ||
                state.stage === 'in_transit' ||
                state.stage === 'arrived';
        }

        if (arrived) {
            arrived.hidden = state.stage !== 'in_transit';
            arrived.disabled = state.busy;
        }

        if (handover) {
            handover.hidden = state.stage !== 'arrived';
        }

        const cancel = $('trip-cancel-btn');
        if (cancel) {
            cancel.disabled = state.busy ||
                state.stage === 'arrived';
        }

        const hold = $('trip-hold-instead-btn');
        if (hold) {
            hold.disabled = state.busy;
        }
    }

    function renderAlert() {
        const box = $('trip-alert-box');
        const label = $('trip-alert-text');
        const hold = $('trip-hold-instead-btn');
        const holdLabel = $('trip-hold-instead-label');

        if (!box || !label) return;

        const alert = state.alert;

        if (!alert) {
            box.hidden = true;
            if (hold) hold.hidden = true;
            return;
        }

        box.hidden = false;
        box.classList.toggle(
            'is-diverting',
            alert.type === 'diverting'
        );

        if (alert.type === 'diverting') {
            label.textContent = translate('trip.diverting');
        } else {
            label.textContent = translate('trip.rejected', {
                reason: alert.message || ''
            });
        }

        const next = alert.next_best;

        if (hold && holdLabel && next && next.name) {
            hold.hidden = false;
            holdLabel.textContent = translate(
                'trip.hold_instead',
                {
                    name: next.name,
                    min: next.eta_min || ''
                }
            );
        } else if (hold) {
            hold.hidden = true;
        }
    }

    function renderHospital() {
        text('trip-hospital-name', state.hospitalName);

        text(
            'trip-bed-label',
            translate('trip.bed_code', {
                code: state.bedLabel
            })
        );

        const navigate = $('trip-navigate-link');

        if (navigate) {
            const destination =
                state.hospitalLat !== null &&
                state.hospitalLng !== null
                    ? `${state.hospitalLat},${state.hospitalLng}`
                    : state.hospitalName;

            navigate.href =
                'https://www.google.com/maps/dir/?api=1&destination=' +
                encodeURIComponent(destination);
        }

        const call = $('trip-call-link');
        if (call) {
            call.href = state.hospitalPhone
                ? `tel:${state.hospitalPhone}`
                : 'tel:112';
        }

        const handover = $('trip-handover-link');
        if (handover) {
            handover.href =
                '/bedlink/ambulance/handover.php?transfer_id=' +
                encodeURIComponent(state.transferId);
        }
    }

    function renderAll() {
        renderHospital();
        renderStages();
        renderTicks();
        renderAlert();
        renderButtons();
        updateCountdown();
        renderJourney();
    }

    function applyTripData(data) {
        if (!data || !data.hospital) return;

        state.transferId = Number(data.transfer_id);
        state.stage = data.stage || state.stage;

        state.hospitalName = data.hospital.name || '';
        state.hospitalPhone = data.hospital.phone || '';

        state.hospitalLat =
            data.hospital.lat === null ||
            data.hospital.lat === undefined
                ? null
                : Number(data.hospital.lat);

        state.hospitalLng =
            data.hospital.lng === null ||
            data.hospital.lng === undefined
                ? null
                : Number(data.hospital.lng);

        state.bedLabel = data.bed_label || '';
        state.wardType = data.ward_type || '';

        state.bloodType = data.blood_type || null;
        state.bloodUnits = Number(data.blood_units || 0);

        const ticks = data.ticks || {};

        state.ticks = {
            sent: Boolean(ticks.sent),
            seen: Boolean(ticks.seen),
            ready: Boolean(ticks.team_ready)
        };

        const serverSeconds = Math.max(
            0,
            Number(data.seconds_left || 0)
        );

        state.secondsLeft = serverSeconds;
        state.expiresAt = Date.now() + serverSeconds * 1000;

        state.alert = data.alert || null;

        if (state.stage === 'in_transit') {
            state.started = true;
        }

        if (state.stage === 'arrived') {
            state.arrived = true;
            stopGps();
        }

        renderAll();
    }

    async function loadTrip() {
        if (loading || !state.transferId) return;

        loading = true;

        try {
            const res = await api(
                `${TRIP_API}?transfer_id=${encodeURIComponent(state.transferId)}`
            );

            if (!res.ok) {
                if (res.status === 404) {
                    window.location.replace(HOME);
                }

                return;
            }

            const data = res.data;

            if (ENDED_STAGES.includes(data.stage)) {
                stopLoops();

                notify(
                    translate('trip.ended'),
                    'error'
                );

                window.setTimeout(() => {
                    window.location.replace(HOME);
                }, 1500);

                return;
            }

            applyTripData(data);
        } catch (error) {
            message(translate('err.server'), 'error');
        } finally {
            loading = false;
        }
    }

    function setBusy(value) {
        state.busy = value;
        renderButtons();
    }

    async function transferAction(action, reason = '') {
        return api(TRANSFER_API, {
            method: 'POST',
            body: {
                transfer_id: state.transferId,
                action,
                reason
            }
        });
    }

    async function startTrip() {
        if (state.busy || state.started || state.arrived) {
            return;
        }

        setBusy(true);
        message('');

        try {
            const res = await transferAction('in_transit');

            if (!res.ok) {
                notify(
                    res.error || translate('err.server'),
                    'error'
                );
                return;
            }

            state.stage = 'in_transit';
            state.started = true;

            renderAll();

            startGps();
            startGpsSending();

            notify(translate('trip.started'));

            await loadTrip();
        } catch (error) {
            notify(translate('err.server'), 'error');
        } finally {
            setBusy(false);
        }
    }

    async function markArrived() {
        if (state.busy || state.stage !== 'in_transit') {
            return;
        }

        const ok = typeof confirmDialog === 'function'
            ? await confirmDialog(translate('trip.confirm_arrived'))
            : window.confirm(translate('trip.confirm_arrived'));

        if (!ok) return;

        setBusy(true);

        try {
            const res = await transferAction('arrived');

            if (!res.ok) {
                notify(
                    res.error || translate('err.server'),
                    'error'
                );
                return;
            }

            state.stage = 'arrived';
            state.arrived = true;

            stopGps();
            renderAll();

            // Drivers have no medical handover: back to their page with a "well done" message
            if (IS_DRIVER) {
                window.location.assign(HOME + '?arrived=1');
                return;
            }

            window.location.assign(
                '/bedlink/ambulance/handover.php?transfer_id=' +
                encodeURIComponent(state.transferId)
            );
        } catch (error) {
            notify(translate('err.server'), 'error');
        } finally {
            setBusy(false);
        }
    }

    async function cancelTrip() {
        if (state.busy || state.arrived) return;

        const ok = typeof confirmDialog === 'function'
            ? await confirmDialog(translate('trip.confirm_cancel'))
            : window.confirm(translate('trip.confirm_cancel'));

        if (!ok) return;

        setBusy(true);

        try {
            const res = await transferAction(
                'cancel',
                translate('trip.cancel_reason')
            );

            if (!res.ok) {
                notify(
                    res.error || translate('err.server'),
                    'error'
                );
                return;
            }

            stopLoops();

            window.location.assign(HOME);
        } catch (error) {
            notify(translate('err.server'), 'error');
        } finally {
            setBusy(false);
        }
    }

    async function holdInstead() {
        const alert = state.alert;
        const next = alert && alert.next_best;

        if (state.busy || !next) return;

        setBusy(true);

        const position = state.position || {
            lat: state.hospitalLat,
            lng: state.hospitalLng
        };

        try {
            const res = await api(HOLD_API, {
                method: 'POST',
                body: {
                    hospital_id: next.hospital_id,
                    ward_type: next.ward_type || state.wardType,
                    blood_type: state.bloodUnits > 0
                        ? state.bloodType
                        : null,
                    blood_units: state.bloodUnits,
                    lat: position.lat,
                    lng: position.lng,
                    replaces_transfer_id: state.transferId
                }
            });

            if (
                res.ok &&
                res.data &&
                res.data.transfer_id
            ) {
                window.location.assign(
                    '/bedlink/ambulance/trip.php?transfer_id=' +
                    encodeURIComponent(res.data.transfer_id)
                );
                return;
            }

            notify(
                res.error || translate('err.server'),
                'error'
            );
        } catch (error) {
            notify(translate('err.server'), 'error');
        } finally {
            setBusy(false);
        }
    }

    function distanceKm(lat1, lng1, lat2, lng2) {
        const rad = (value) => value * Math.PI / 180;

        const dLat = rad(lat2 - lat1);
        const dLng = rad(lng2 - lng1);

        const a =
            Math.sin(dLat / 2) ** 2 +
            Math.cos(rad(lat1)) *
            Math.cos(rad(lat2)) *
            Math.sin(dLng / 2) ** 2;

        return 6371 * 2 * Math.atan2(
            Math.sqrt(a),
            Math.sqrt(1 - a)
        );
    }

    function renderJourney() {
        if (!state.position) {
            text(
                'trip-current-location',
                translate('trip.waiting_for_gps')
            );

            text('trip-distance', '--');
            text('trip-local-eta', '--');

            return;
        }

        const pos = state.position;

        text(
            'trip-current-location',
            `${pos.lat.toFixed(5)}, ${pos.lng.toFixed(5)}`
        );

        text(
            'trip-gps-status',
            translate('trip.gps_active')
        );

        if (
            state.hospitalLat === null ||
            state.hospitalLng === null
        ) {
            text('trip-distance', '--');
            text('trip-local-eta', '--');
            return;
        }

        const km = distanceKm(
            pos.lat,
            pos.lng,
            state.hospitalLat,
            state.hospitalLng
        );

        text('trip-distance', `${km.toFixed(1)} km`);

        // Rough local estimate only, not traffic-aware.
        const estimatedMinutes = Math.ceil(km * 2.4);

        text(
            'trip-local-eta',
            translate('trip.approx_minutes', {
                min: estimatedMinutes
            })
        );
    }

    function startGps() {
        if (!navigator.geolocation || state.watchId !== null) {
            return;
        }

        state.watchId = navigator.geolocation.watchPosition(
            (position) => {
                state.position = {
                    lat: position.coords.latitude,
                    lng: position.coords.longitude,
                    accuracy: position.coords.accuracy
                };

                renderJourney();
            },
            () => {
                text(
                    'trip-gps-status',
                    translate('trip.gps_unavailable')
                );
            },
            {
                enableHighAccuracy: true,
                maximumAge: 10000,
                timeout: 15000
            }
        );
    }

    async function sendGps() {
        if (
            !state.position ||
            document.hidden ||
            state.stage !== 'in_transit'
        ) {
            return;
        }

        try {
            const res = await api(LOCATION_API, {
                method: 'POST',
                body: {
                    lat: state.position.lat,
                    lng: state.position.lng,
                    accuracy: Math.round(
                        state.position.accuracy || 0
                    )
                }
            });

            if (res.ok) {
                await loadTrip();
            }
        } catch (error) {
            // GPS transmission can retry on the next interval.
        }
    }

    function startGpsSending() {
        if (gpsSendTimer) {
            window.clearInterval(gpsSendTimer);
        }

        gpsSendTimer = window.setInterval(
            sendGps,
            GPS_MS
        );

        sendGps();
    }

    function stopGps() {
        if (state.watchId !== null) {
            navigator.geolocation.clearWatch(state.watchId);
            state.watchId = null;
        }

        if (gpsSendTimer) {
            window.clearInterval(gpsSendTimer);
            gpsSendTimer = null;
        }
    }

    function stopLoops() {
        if (pollTimer) window.clearInterval(pollTimer);
        if (countdownTimer) window.clearInterval(countdownTimer);

        pollTimer = null;
        countdownTimer = null;

        stopGps();
    }

    function startLoops() {
        pollTimer = window.setInterval(() => {
            if (!document.hidden && !state.busy) {
                loadTrip();
            }
        }, POLL_MS);

        countdownTimer = window.setInterval(
            updateCountdown,
            1000
        );
    }

    document.addEventListener('DOMContentLoaded', async () => {
        $('trip-start-btn')?.addEventListener(
            'click',
            startTrip
        );

        $('trip-arrived-btn')?.addEventListener(
            'click',
            markArrived
        );

        $('trip-cancel-btn')?.addEventListener(
            'click',
            cancelTrip
        );

        $('trip-hold-instead-btn')?.addEventListener(
            'click',
            holdInstead
        );

        await loadTrip();

        if (state.stage === 'in_transit') {
            state.started = true;
            startGps();
            startGpsSending();
        }

        startLoops();
    });

    document.addEventListener('visibilitychange', () => {
        if (!document.hidden && !state.busy) {
            loadTrip();
        }
    });
})();
