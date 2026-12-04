/* BedLink Ambulance Handover — Clinical pre-arrival payload, draft queue & theme sync. */

(() => {
    'use strict';

    const THEME_STORAGE_KEY = 'bedlink-theme';
    const DRAFT_STORAGE_PREFIX = 'bedlink-handover-draft:';

    const ENDPOINTS = {
        send: '/bedlink/api/handover.php',     // crew sends triage / vitals / treatment (one per trip)
        transfer: '/bedlink/api/transfer.php', // arrived / cancel
        trip: '/bedlink/api/trip.php'          // read the trip: hospital, bed, stage, ticks
    };

    const TRIAGE_KEYS = {
        red: 'triage.red',
        orange: 'triage.orange',
        yellow: 'triage.yellow',
        green: 'triage.green'
    };

    /* ==========================================================
       1. FULL-BODY LIGHT / DARK THEME TOGGLE
    ========================================================== */

    function initThemeSync() {
        const body = document.body;
        const root = document.documentElement;
        const page = document.querySelector('.amb-handover');
        const toggles = document.querySelectorAll(
            '.theme-toggle, #theme-toggle, #amb-theme-toggle, [data-theme-toggle]'
        );

        function applyTheme(theme) {
            const isDark = theme === 'dark';

            body.classList.toggle('dark', isDark);
            root.classList.toggle('dark', isDark);
            body.dataset.theme = isDark ? 'dark' : 'light';
            root.dataset.theme = isDark ? 'dark' : 'light';

            if (page) {
                page.classList.toggle('is-dark', isDark);
                page.dataset.theme = isDark ? 'dark' : 'light';
            }

            toggles.forEach((btn) => {
                btn.setAttribute('aria-pressed', String(isDark));
                btn.setAttribute(
                    'aria-label',
                    t(isDark ? 'ui.theme_light' : 'ui.theme_dark')
                );

                const labelEl = btn.querySelector('#amb-theme-label, [data-theme-label]');
                if (labelEl) {
                    labelEl.textContent = t(isDark ? 'ui.theme_light' : 'ui.theme_dark');
                }

                const iconEl = btn.querySelector('#amb-theme-icon, [data-theme-icon]');
                if (iconEl) {
                    iconEl.textContent = isDark ? '☀' : '☾';
                }
            });
        }

        const stored = localStorage.getItem(THEME_STORAGE_KEY);
        const prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        applyTheme(stored === 'dark' || stored === 'light' ? stored : (prefersDark ? 'dark' : 'light'));

        toggles.forEach((btn) => {
            if (btn.dataset.handoverThemeBound === 'true') return;
            btn.dataset.handoverThemeBound = 'true';

            btn.addEventListener('click', (e) => {
                e.preventDefault();
                const next = body.classList.contains('dark') ? 'light' : 'dark';
                localStorage.setItem(THEME_STORAGE_KEY, next);
                applyTheme(next);
            });
        });

        window.addEventListener('storage', (e) => {
            if (e.key === THEME_STORAGE_KEY && (e.newValue === 'dark' || e.newValue === 'light')) {
                applyTheme(e.newValue);
            }
        });
    }

    /* ==========================================================
       2. HELPERS: CSRF, NOTIFICATIONS & TRIP CONTEXT
    ========================================================== */

    function getCsrfToken() {
        const formToken = document.querySelector('input[name="csrf_token"], input[name="_csrf"]');
        if (formToken && formToken.value) return formToken.value;

        const metaToken = document.querySelector('meta[name="csrf-token"]');
        if (metaToken && metaToken.content) return metaToken.content;

        const container = document.querySelector('.amb-handover');
        return container?.dataset.csrf || '';
    }

    function notify(message, type = 'info') {
        if (typeof toast === 'function') {
            toast(message);
            return;
        }

        const statusBar = document.getElementById('ho-status-banner');
        if (statusBar) {
            statusBar.hidden = false;
            statusBar.textContent = message;
            statusBar.dataset.state = type;
        }
    }

    async function askConfirm(message) {
        if (typeof confirmDialog === 'function') {
            return Boolean(await confirmDialog(message));
        }
        return window.confirm(message);
    }

    function getTripContext() {
        const container = document.querySelector('.amb-handover');
        const params = new URLSearchParams(window.location.search);

        let datasetTrip = {};
        if (container?.dataset.trip) {
            try {
                datasetTrip = JSON.parse(container.dataset.trip);
            } catch (_) {
                datasetTrip = {};
            }
        }

        return {
            tripId: params.get('transfer_id') || params.get('trip_id') || datasetTrip.trip_id || datasetTrip.tripId || '',
            reference: params.get('ref') || datasetTrip.reference || '',
            patientId: params.get('patient_id') || datasetTrip.patient_id || datasetTrip.patientId || '',
            hospital: params.get('hospital') || datasetTrip.hospital || '',
            town: params.get('town') || datasetTrip.town || '',
            ward: params.get('ward') || datasetTrip.ward || '',
            bedHeld: params.get('bed') || datasetTrip.bed_held || datasetTrip.bedHeld || '',
            etaMin: Number(params.get('eta') || datasetTrip.eta_min || datasetTrip.etaMin || 0),
            bloodHeld: params.get('blood') || datasetTrip.blood_held || datasetTrip.bloodHeld || '',
            status: datasetTrip.status || 'on_trip'
        };
    }

    function draftStorageKey(trip) {
        return `${DRAFT_STORAGE_PREFIX}${trip.tripId || trip.reference}`;
    }

    function setText(id, value) {
        const el = document.getElementById(id);
        if (el && value !== undefined && value !== null && value !== '') {
            el.textContent = value;
        }
    }

    function setValue(id, value) {
        const el = document.getElementById(id);
        if (el && value !== undefined && value !== null) {
            el.value = value;
        }
    }

    function getValue(id) {
        const el = document.getElementById(id);
        return el ? el.value.trim() : '';
    }

    /* ==========================================================
       3. CLINICAL PAYLOAD & LOCAL DRAFT QUEUE (POOR NETWORK)
    ========================================================== */

    function getSelectedTriage() {
        const checked = document.querySelector('input[name="triage_level"]:checked');
        if (checked) return checked.value.toLowerCase();

        const select = document.getElementById('ho-triage');
        return select ? select.value.toLowerCase() : 'red';
    }

    function setSelectedTriage(level) {
        const normalized = (level || 'red').toLowerCase();
        const radio = document.querySelector(`input[name="triage_level"][value="${normalized}"]`);
        if (radio) radio.checked = true;

        const select = document.getElementById('ho-triage');
        if (select) select.value = normalized;

        updateTriagePreview(normalized);
    }

    function updateTriagePreview(level) {
        const key = TRIAGE_KEYS[level] || TRIAGE_KEYS.red;
        const badge = document.getElementById('ho-triage-preview');
        if (badge) {
            badge.textContent = t(key);
            badge.dataset.triage = level;
        }
    }

    function collectHandoverPayload(trip) {
        const approxAgeRaw = getValue('ho-age');
        const pulseRaw = getValue('ho-pulse');
        const respRaw = getValue('ho-resp');
        const spo2Raw = getValue('ho-spo2');
        const tempRaw = getValue('ho-temp');
        const gcsRaw = getValue('ho-gcs');
        const etaRaw = getValue('ho-eta');

        return {
            trip_id: trip.tripId,
            reference: trip.reference,
            hospital: trip.hospital,
            ward: getValue('ho-ward') || trip.ward,
            bed_held: trip.bedHeld,
            eta_min: etaRaw !== '' ? Number(etaRaw) : trip.etaMin,
            patient: {
                approx_age: approxAgeRaw !== '' ? Number(approxAgeRaw) : null,
                sex: getValue('ho-sex') || 'unknown',
                chief_complaint: getValue('ho-complaint')
            },
            triage_level: getSelectedTriage(),
            vitals: {
                pulse_bpm: pulseRaw !== '' ? Number(pulseRaw) : null,
                blood_pressure: getValue('ho-bp') || null,
                resp_rate: respRaw !== '' ? Number(respRaw) : null,
                spo2_pct: spo2Raw !== '' ? Number(spo2Raw) : null,
                temp_c: tempRaw !== '' ? Number(tempRaw) : null,
                gcs: gcsRaw !== '' ? Number(gcsRaw) : null
            },
            treatments_given: getValue('ho-treatments'),
            blood_on_the_way: {
                type_and_units: getValue('ho-blood') || trip.bloodHeld
            },
            updated_at: new Date().toISOString()
        };
    }

    function saveDraft(trip, payload) {
        const record = {
            payload,
            pendingSync: true,
            savedAt: new Date().toISOString()
        };
        try {
            localStorage.setItem(draftStorageKey(trip), JSON.stringify(record));
        } catch (_) {
            // Ignore storage quota errors
        }
        renderDraftStatus(record);
    }

    function loadDraft(trip) {
        try {
            const raw = localStorage.getItem(draftStorageKey(trip));
            return raw ? JSON.parse(raw) : null;
        } catch (_) {
            return null;
        }
    }

    function clearDraft(trip) {
        try {
            localStorage.removeItem(draftStorageKey(trip));
        } catch (_) {
            // Ignore storage errors
        }
        renderDraftStatus(null);
    }

    function renderDraftStatus(record) {
        const box = document.getElementById('ho-draft-status');
        const retryBtn = document.getElementById('ho-retry-draft');
        if (!box) return;

        if (!record || !record.pendingSync) {
            box.hidden = true;
            box.textContent = '';
            if (retryBtn) retryBtn.hidden = true;
            return;
        }

        const timeLabel = new Date(record.savedAt).toLocaleTimeString([], {
            hour: '2-digit',
            minute: '2-digit'
        });
        box.hidden = false;
        box.textContent = t('ho.draft_saved', { time: timeLabel });
        if (retryBtn) retryBtn.hidden = false;
    }

    function hydrateFormFromDraft(draft) {
        if (!draft || !draft.payload) return;
        const p = draft.payload;

        setValue('ho-ward', p.ward);
        setValue('ho-eta', p.eta_min);
        setValue('ho-age', p.patient?.approx_age);
        setValue('ho-sex', p.patient?.sex);
        setValue('ho-complaint', p.patient?.chief_complaint);
        setSelectedTriage(p.triage_level || 'red');

        setValue('ho-pulse', p.vitals?.pulse_bpm);
        setValue('ho-bp', p.vitals?.blood_pressure);
        setValue('ho-resp', p.vitals?.resp_rate);
        setValue('ho-spo2', p.vitals?.spo2_pct);
        setValue('ho-temp', p.vitals?.temp_c);
        setValue('ho-gcs', p.vitals?.gcs);

        setValue('ho-treatments', p.treatments_given);
        setValue('ho-blood', p.blood_on_the_way?.type_and_units);
    }

    /* ==========================================================
       4. NETWORK POSTS (SEND / UPDATE, ARRIVE, CANCEL)
    ========================================================== */

    // Uses api() from app.js: it adds the CSRF header and never throws.
    async function postJson(url, bodyObj) {
        const res = await api(url, { method: 'POST', body: bodyObj });
        if (!res.ok) {
            const err = new Error(res.error || t('err.server'));
            err.status = res.status;
            err.code = res.code;
            throw err;
        }
        return res;
    }

    // The form's fields -> what api/handover.php accepts (red/yellow/green, vitals as numbers, clinical text only).
    function toApiPayload(p, trip) {
        const num = (v) => (v === null || v === undefined || v === '' || Number.isNaN(Number(v))) ? null : Number(v);
        const triage = ['red', 'yellow', 'green'].includes(p.triage_level) ? p.triage_level : 'red';   // orange -> red
        const bp = String(p.vitals.blood_pressure || '').match(/(\d{2,3})\s*[\/\\-]\s*(\d{2,3})/);
        const vitals = {
            pulse: num(p.vitals.pulse_bpm),
            bp_sys: bp ? Number(bp[1]) : null,
            bp_dia: bp ? Number(bp[2]) : null,
            spo2: num(p.vitals.spo2_pct),
            resp: num(p.vitals.resp_rate),
            gcs: num(p.vitals.gcs)
        };
        const extra = [];
        if (p.patient.approx_age !== null) extra.push('Age about ' + p.patient.approx_age);
        if (p.patient.sex && p.patient.sex !== 'unknown') extra.push('Sex: ' + p.patient.sex);
        if (p.vitals.temp_c !== null) extra.push('Temp ' + p.vitals.temp_c + ' C');
        const details = [p.patient.chief_complaint, extra.join(', ')].filter(Boolean).join('. ');
        return {
            transfer_id: Number(trip.tripId),
            triage,
            vitals,
            treatment_given: (p.treatments_given || '').slice(0, 255) || t('ho.none'),
            details: details.slice(0, 2000)       // clinical only: no names (golden rule 4)
        };
    }

    async function moveTrip(trip, action, reason) {
        return postJson(ENDPOINTS.transfer, { transfer_id: Number(trip.tripId), action, reason });
    }

    // A trip still "pending" must go in_transit first: the state machine has no pending -> arrived.
    async function arriveTrip(trip) {
        if (trip.stage === 'pending') {
            try { await moveTrip(trip, 'in_transit'); } catch (e) { if (e.code !== 'ILLEGAL_STAGE') throw e; }
        }
        return moveTrip(trip, 'arrived');
    }

    async function sendHandoverUpdate(trip, isUpdate = false) {
        const payload = collectHandoverPayload(trip);

        if (!payload.patient.chief_complaint) {
            notify(t('ho.need_complaint'), 'warn');
            document.getElementById('ho-complaint')?.focus();
            return false;
        }

        if (!document.querySelector('input[name="triage_level"]:checked')) {
            notify(t('ho.need_triage'), 'warn');
            return false;
        }

        saveDraft(trip, payload);

        const sendBtn = document.getElementById('ho-send-btn');
        const updateBtn = document.getElementById('ho-update-btn');
        if (sendBtn) sendBtn.disabled = true;
        if (updateBtn) updateBtn.disabled = true;

        try {
            if (!navigator.onLine) {
                throw new Error('offline');
            }

            await postJson(ENDPOINTS.send, toApiPayload(payload, trip));

            clearDraft(trip);
            const nowStr = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            setText('ho-last-sent', t('ho.sent_at', { time: nowStr }));
            notify(t(isUpdate ? 'ho.updated_ok' : 'ho.sent_ok'), 'success');
            document.getElementById('ho-send-card')?.setAttribute('hidden', '');
            return true;
        } catch (err) {
            if (err.code === 'ALREADY_SENT') {          // the API keeps one handover per trip
                clearDraft(trip);
                notify(t('ho.already_sent'), 'info');
                document.getElementById('ho-send-card')?.setAttribute('hidden', '');
                return true;
            }
            if (err.status && err.status < 500) {        // the server said no (e.g. a vital out of range)
                notify(err.message, 'warn');
                return false;
            }
            saveDraft(trip, payload);
            notify(t('ho.offline_saved'), 'warn');
            return false;
        } finally {
            if (sendBtn) sendBtn.disabled = false;
            if (updateBtn) updateBtn.disabled = false;
        }
    }

    async function loadTripFromServer(trip) {
        if (!trip.tripId) return;
        const res = await api(ENDPOINTS.trip + '?transfer_id=' + encodeURIComponent(trip.tripId));
        if (!res.ok) {
            if (res.status === 404) window.location.href = '/bedlink/ambulance/index.php';   // not this crew's trip
            return;
        }
        const d = res.data;
        trip.stage = d.stage;
        const ward = (window.L && window.L['ward.' + d.ward_type]) ? t('ward.' + d.ward_type) : d.ward_type;
        setText('ho-trip-ref', 'BL-' + String(d.transfer_id).padStart(5, '0'));
        setText('ho-trip-hospital', d.hospital.name);
        const hospImg = document.querySelector('.amb-ho-hospital__img');
if (hospImg && typeof getHospitalImage === 'function') hospImg.src = getHospitalImage(d.hospital.name);
        setText('ho-trip-ward', ward);
        setValue('ho-ward', ward);
        setText('ho-trip-bed', d.bed_label);
        if (window.L && window.L['stage.' + d.stage]) setText('ho-trip-status', t('stage.' + d.stage));
        // Handover Time = when the handover was sent. ETA = from the crew's latest GPS point.
        if (d.handover_sent_at) {
            setText('ho-handover-time', t('ho.sent_at', { time: String(d.handover_sent_at).slice(11, 16) }));
        } else {
            setText('ho-handover-time', t('tick.none'));
        }
        const onTheWay = ['pending', 'accepted', 'in_transit'].includes(d.stage);
        if (onTheWay && d.eta_min != null) {
            trip.etaMin = d.eta_min;
            setText('ho-trip-eta', t('amb.eta', { min: d.eta_min }));
            setValue('ho-eta', d.eta_min);
        } else {
            setText('ho-trip-eta', '');
        }
        if (d.blood_units > 0) {
            const blood = d.blood_units + ' x ' + d.blood_type;
            setText('ho-trip-blood', blood);
            setText('ho-blood-type', blood);
            setValue('ho-blood', blood);
        }
        // The form is only useful while the trip is on its way and nothing has been sent yet.
        const active = ['pending', 'accepted', 'in_transit'].includes(d.stage);
        const card = document.getElementById('ho-send-card');
        if (card) card.hidden = !(active && !d.ticks.sent);
        if (d.ticks.sent) setText('ho-last-sent', t('ho.already_sent'));
        else if (!active) setText('ho-last-sent', t('ho.too_late'));
        const back = document.getElementById('ho-back-trip');
        if (back) {
            back.href = '/bedlink/ambulance/trip.php?transfer_id=' + encodeURIComponent(trip.tripId);
            back.hidden = !active;
        }
        const tick = d.ticks.team_ready ? 'tick.ready' : (d.ticks.seen ? 'tick.seen' : 'tick.sent');
        setText('ho-coordinator-alert', t(tick));
    }

    function lockTripControls(statusKey) {
        setText('ho-trip-status', t(statusKey));
        document.querySelectorAll('#ho-form input, #ho-form select, #ho-form textarea, #ho-send-btn, #ho-update-btn, #ho-cancel-btn, #ho-arrive-btn')
            .forEach((el) => {
                el.disabled = true;
            });
    }

    /* ==========================================================
       5. INITIALIZATION
    ========================================================== */

    document.addEventListener('DOMContentLoaded', () => {
       // initThemeSync();

        const trip = getTripContext();
        loadTripFromServer(trip);
        document.getElementById('ho-print-btn')?.addEventListener('click', () => window.print());

        setText('ho-trip-hospital', trip.hospital);
        setText('ho-trip-town', trip.town);
        setText('ho-trip-ward', trip.ward);
        setText('ho-trip-bed', trip.bedHeld);
        setText('ho-trip-eta', trip.etaMin ? t('amb.eta', { min: trip.etaMin }) : '');
        setText('ho-trip-ref', trip.reference);
        setText('ho-patient-id', trip.patientId);
        setText('ho-trip-blood', trip.bloodHeld);
        setText('ho-blood-type', trip.bloodHeld);
        setValue('ho-ward', trip.ward);
        setValue('ho-eta', trip.etaMin);
        setValue('ho-blood', trip.bloodHeld);

        const existingDraft = loadDraft(trip);
        if (existingDraft && existingDraft.pendingSync) {
            hydrateFormFromDraft(existingDraft);
            renderDraftStatus(existingDraft);
        } else {
            updateTriagePreview(getSelectedTriage());
        }

        document.querySelectorAll('input[name="triage_level"]').forEach((radio) => {
            radio.addEventListener('change', () => updateTriagePreview(radio.value));
        });
        document.getElementById('ho-triage')?.addEventListener('change', (e) => {
            updateTriagePreview(e.target.value);
        });

        const form = document.getElementById('ho-form');
        let autosaveTimer = null;
        form?.addEventListener('input', () => {
            window.clearTimeout(autosaveTimer);
            autosaveTimer = window.setTimeout(() => {
                saveDraft(trip, collectHandoverPayload(trip));
            }, 400);
        });

        document.getElementById('ho-send-btn')?.addEventListener('click', async (e) => {
            e.preventDefault();
            await sendHandoverUpdate(trip, false);
        });

        document.getElementById('ho-update-btn')?.addEventListener('click', async (e) => {
            e.preventDefault();
            await sendHandoverUpdate(trip, true);
        });

        document.getElementById('ho-retry-draft')?.addEventListener('click', async (e) => {
            e.preventDefault();
            await sendHandoverUpdate(trip, true);
        });

        window.addEventListener('online', async () => {
            const pending = loadDraft(trip);
            if (pending && pending.pendingSync) {
                await sendHandoverUpdate(trip, true);
            }
        });

        document.getElementById('ho-arrive-btn')?.addEventListener('click', async (e) => {
            e.preventDefault();
            const confirmed = await askConfirm(t('ho.confirm_arrive'));
            if (!confirmed) return;

            const payload = collectHandoverPayload(trip);
            try {
                await arriveTrip(trip);
                trip.stage = 'arrived';
                clearDraft(trip);
                setText('ho-trip-bed', t('bed.occupied'));
                setText('ho-trip-eta', '');
                document.getElementById('ho-send-card')?.setAttribute('hidden', '');
                lockTripControls('stage.arrived');
                notify(t('ho.arrived_ok'), 'success');
            } catch (err) {
                if (err.status && err.status < 500) {      // the server said no: show why, it is not a network problem
                    notify(err.message, 'warn');
                    return;
                }
                saveDraft(trip, payload);
                notify(t('ho.offline_saved'), 'warn');
            }
        });

        document.getElementById('ho-cancel-btn')?.addEventListener('click', async (e) => {
            e.preventDefault();
            const confirmed = await askConfirm(t('trip.confirm_cancel'));
            if (!confirmed) return;

            try {
                await moveTrip(trip, 'cancel', t('trip.cancel_reason'));
                trip.stage = 'cancelled';
                clearDraft(trip);
                setText('ho-trip-bed', t('bed.free'));
                setText('ho-trip-eta', '');
                document.getElementById('ho-send-card')?.setAttribute('hidden', '');
                lockTripControls('ho.cancelled');
                notify(t('ho.cancelled_ok'), 'info');
            } catch (err) {
                notify(err.status && err.status < 500 ? err.message : t('err.server'), 'warn');
            }
        });
    });
})();