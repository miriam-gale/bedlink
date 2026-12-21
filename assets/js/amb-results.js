/* BedLink ambulance results — wired to api/match.php & api/hold.php (live data only, no mock). */

const MATCH_API = '/bedlink/api/match.php';
const HOLD_API = '/bedlink/api/hold.php';
const THEME_STORAGE_KEY = 'bedlink-theme';

const PLACEHOLDER_HOSPITAL_IMAGE = '/bedlink/assets/img/hospitals/hospital-placeholder.jpg';

(() => {
    'use strict';

    /* ==========================================
       1. FULL-BODY LIGHT / DARK THEME TOGGLE
    ========================================== */

    function initFullBodyThemeToggle() {
        const body = document.body;
        const container = document.querySelector('.amb-results');
        const toggleButtons = document.querySelectorAll(
            '.theme-toggle, #theme-toggle, #amb-theme-toggle, [data-theme-toggle]'
        );

        function applyFullBodyTheme(theme) {
            const isDark = theme === 'dark';

            body.classList.toggle('dark', isDark);
            body.dataset.theme = isDark ? 'dark' : 'light';

            if (container) {
                container.classList.toggle('is-dark', isDark);
                container.dataset.theme = isDark ? 'dark' : 'light';
            }

            toggleButtons.forEach((btn) => {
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

        const savedTheme = localStorage.getItem(THEME_STORAGE_KEY);
        applyFullBodyTheme(savedTheme === 'dark' ? 'dark' : 'light');

        toggleButtons.forEach((btn) => {
            if (btn.dataset.ambThemeBound === 'true') return;
            btn.dataset.ambThemeBound = 'true';

            btn.addEventListener('click', (event) => {
                event.preventDefault();
                const nextTheme = body.classList.contains('dark') ? 'light' : 'dark';
                localStorage.setItem(THEME_STORAGE_KEY, nextTheme);
                applyFullBodyTheme(nextTheme);
            });
        });

        window.addEventListener('storage', (event) => {
            if (event.key === THEME_STORAGE_KEY) {
                applyFullBodyTheme(event.newValue === 'dark' ? 'dark' : 'light');
            }
        });
    }

    initFullBodyThemeToggle();

    /* ==========================================
       2. HELPERS: CSRF, SEARCH PARAMS & API CALLS
    ========================================== */

    function getCsrfToken() {
        const meta = document.querySelector('meta[name="csrf-token"]');
        if (meta && meta.content) return meta.content;

        const input = document.querySelector('input[name="csrf_token"], input[name="_csrf"]');
        if (input && input.value) return input.value;

        const container = document.querySelector('.amb-results');
        return container?.dataset.csrf || '';
    }

    function getSearchQueryParams(overrideRadius = null) {
        const params = new URLSearchParams(window.location.search);
        const query = new URLSearchParams();

        const lat = params.get('lat');
        const lng = params.get('lng');
        const ward = params.get('ward');
        const blood = params.get('blood');
        const units = params.get('units');
        const services = params.get('services') || params.get('svc');
        const radius = overrideRadius ?? params.get('radius') ?? params.get('radius_km');

        if (lat !== null && lat.trim() !== '') query.set('lat', lat.trim());
        if (lng !== null && lng.trim() !== '') query.set('lng', lng.trim());
        if (ward !== null && ward.trim() !== '') query.set('ward', ward.trim());
        if (services !== null && services.trim() !== '') query.set('services', services.trim());
        if (blood !== null && blood.trim() !== '') query.set('blood', blood.trim());
        if (units !== null && units.trim() !== '') query.set('units', units.trim());
        if (radius !== null && String(radius).trim() !== '') query.set('radius', String(radius).trim());

        if (!query.has('radius')) query.set('radius', '10');   // first search: start at 10 km

        return query;
    }

    async function fetchJson(url, options = {}) {
        if (typeof api === 'function' && (!options.method || options.method.toUpperCase() === 'GET')) {
            return api(url);
        }

        const response = await fetch(url, {
            credentials: 'same-origin',
            ...options
        });

        const json = await response.json().catch(() => null);
        if (json && typeof json === 'object') {
            return json;
        }

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}`);
        }

        return { ok: false, error: t('err.server') };
    }

    async function loadMatchPayload(overrideRadius = null) {
        const query = getSearchQueryParams(overrideRadius);
        const queryString = query.toString();
        const matchEndpoint = queryString ? `${MATCH_API}?${queryString}` : MATCH_API;

        // api/match.php is live: no mock fallback any more.
        // api() never throws: a failure comes back as { ok: false, error }.
        return fetchJson(matchEndpoint);
    }

    async function postHoldRequest(hospital, searchParams) {
        const csrf = getCsrfToken();
        const rawUnits = Number(searchParams.get('units') || 0);
        const bloodUnits = Number.isFinite(rawUnits) ? Math.max(0, Math.min(10, rawUnits)) : 0;
        const bloodType = bloodUnits > 0 ? (searchParams.get('blood') || hospital.blood_type || null) : null;

        const latVal = parseFloat(searchParams.get('lat'));
        const lngVal = parseFloat(searchParams.get('lng'));

        const payload = {
            hospital_id: Number(hospital.hospital_id),
            ward_type: searchParams.get('ward') || hospital.ward || 'emergency',
            blood_type: bloodType,
            blood_units: bloodUnits,
            lat: Number.isFinite(latVal) ? latVal : 0,
            lng: Number.isFinite(lngVal) ? lngVal : 0,
            // Community drivers: what they ticked on driver/index.php (the server ignores it for crews)
            seen: (new URLSearchParams(window.location.search).get('seen') || '').split(',').filter(Boolean)
        };

        if (csrf) {
            payload.csrf_token = csrf;
        }

        const headers = {
            'Content-Type': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        };
        if (csrf) {
            headers['X-CSRF-Token'] = csrf;
        }

        if (typeof api === 'function') {
            return api(HOLD_API, {
                method: 'POST',
                headers,
                body: JSON.stringify(payload)
            });
        }

        const resp = await fetch(HOLD_API, {
            method: 'POST',
            credentials: 'same-origin',
            headers,
            body: JSON.stringify(payload)
        });

        return resp.json();
    }

    /* ==========================================
       3. RENDER RESULTS & HANDLE HOLD SUBMISSION
    ========================================== */

    document.addEventListener('DOMContentLoaded', async () => {
        initFullBodyThemeToggle();

        const list = document.getElementById('amb-list');
        const tpl = document.getElementById('amb-card');
        const emptyBox = document.getElementById('amb-empty');
        const emptyText = document.getElementById('amb-empty-text');
        const coordinatorMsg = document.getElementById('amb-coordinator');
        const widenBtn = document.getElementById('amb-widen');
        const radiusBadge = document.querySelector('.amb-results__radius');

        if (!list || !tpl) return;

        const searchParams = getSearchQueryParams();
        const hospitalMap = new Map();
        let currentRadius = Number(searchParams.get('radius') || 10);

        function renderResults(result) {
            list.textContent = '';
            hospitalMap.clear();
            if (emptyBox) emptyBox.hidden = true;
            if (coordinatorMsg) coordinatorMsg.hidden = true;

            if (!result || !result.ok) {
                if (typeof toast === 'function') {
                    toast((result && result.error) || t('err.server'));
                }
                return;
            }

            const payloadData = result.data && typeof result.data === 'object' ? result.data : result;
            const hospitals = Array.isArray(payloadData.results) ? payloadData.results : [];
            const radiusKm = payloadData.radius_km ?? currentRadius ?? 10;
            currentRadius = Number(radiusKm) || 10;

            if (radiusBadge) {
                radiusBadge.textContent = t('amb.radius_km', { km: radiusKm });
            }

            if (hospitals.length === 0) {
                if (emptyText) {
                    emptyText.textContent = t('amb.no_match', { km: radiusKm });
                }

                if (coordinatorMsg && payloadData.coordinator_told) {
                    coordinatorMsg.hidden = false;
                }

                if (widenBtn) {
                    widenBtn.hidden = payloadData.can_widen === false || currentRadius >= 50;
                }

                if (emptyBox) {
                    emptyBox.hidden = false;
                }
                return;
            }

            hospitals.forEach((h, index) => {
                const card = tpl.content.cloneNode(true);
                hospitalMap.set(String(h.hospital_id), h);

                const imageEl = card.querySelector('.amb-card__image');
                if (imageEl) {
                    // Same picture as the rest of the site: app.js matches the hospital name to its photo.
                    imageEl.src = h.image || (typeof getHospitalImage === 'function'
                        ? getHospitalImage(h.name)
                        : PLACEHOLDER_HOSPITAL_IMAGE);
                    imageEl.alt = h.name || '';
                    imageEl.onerror = () => {               // a missing file never leaves a broken picture
                        imageEl.onerror = null;
                        imageEl.src = PLACEHOLDER_HOSPITAL_IMAGE;
                    };
                }

                const updatedMin = h.updated_min ?? h.updated_min_ago ?? 0;

                card.querySelector('.amb-card__name').textContent = h.name || '';
                card.querySelector('.amb-card__town').textContent = h.town || '';
                card.querySelector('.amb-card__eta').textContent = t('amb.eta', { min: h.eta_min });
                card.querySelector('.amb-card__beds').textContent = tn('amb.beds', h.free_beds, { n: h.free_beds });
                card.querySelector('.amb-card__updated').textContent = t('amb.updated', { min: updatedMin });

                const callLink = card.querySelector('.amb-card__call');
                if (callLink) {
                    callLink.href = 'tel:' + (h.phone || '');
                }

                const dirLink = card.querySelector('.amb-card__dir');
                if (dirLink) {
                    dirLink.href =
                        'https://www.google.com/maps/dir/?api=1&destination=' +
                        encodeURIComponent(`${h.lat ?? h.latitude},${h.lng ?? h.longitude}`);
                }

                const holdBtn = card.querySelector('.amb-card__hold');
                if (holdBtn) {
                    holdBtn.dataset.id = String(h.hospital_id);
                }

                list.appendChild(card);
            });
        }

        if (widenBtn) {
            widenBtn.addEventListener('click', async () => {
                const nextRadius = currentRadius < 25 ? 25 : 50;
                widenBtn.disabled = true;
                try {
                    const widened = await loadMatchPayload(nextRadius);
                    renderResults(widened);
                } finally {
                    widenBtn.disabled = false;
                }
            });
        }

        const initialResult = await loadMatchPayload();
        renderResults(initialResult);

        list.addEventListener('click', async (e) => {
            const btn = e.target.closest('.amb-card__hold');
            if (!btn || btn.disabled) return;

            const hospitalId = btn.dataset.id;
            const hospital = hospitalMap.get(String(hospitalId));
            if (!hospital) return;

            const promptText = t('amb.confirm_hold');
            const ok = typeof confirmDialog === 'function'
                ? await confirmDialog(promptText)
                : window.confirm(promptText);

            if (!ok) return;

            btn.disabled = true;

            try {
                const holdRes = await postHoldRequest(hospital, searchParams);

                if (holdRes && holdRes.ok) {
                    if (typeof toast === 'function') {
                        toast(t('amb.hold'));
                    }

                    const holdData = holdRes.data && typeof holdRes.data === 'object' ? holdRes.data : {};
                    const tripParams = new URLSearchParams();
                    // api/trip.php only needs the transfer id: everything else is read from the database
                    if (holdData.transfer_id) tripParams.set('transfer_id', String(holdData.transfer_id));

                    const qs = tripParams.toString();
                    window.location.assign(`/bedlink/ambulance/trip.php${qs ? `?${qs}` : ''}`);
                    return;
                }

                btn.disabled = false;
                if (typeof toast === 'function') {
                    toast((holdRes && holdRes.error) || t('err.server'));
                }
            } catch (_) {
                btn.disabled = false;
                if (typeof toast === 'function') {
                    toast(t('err.server'));
                }
            }
        });
    });
})();