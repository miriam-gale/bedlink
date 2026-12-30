// assets/js/coord.js (Mimi): draws the regional coordinator's board (coordinator/index.php).
// Asks api/coordinator.php every 30 seconds. Every value from the server goes in with
// textContent, never innerHTML. 5B: a region dropdown (other regions are view-only)
// and the coordinator's alerts, each with a "Seen" button.
(function () {
    'use strict';

    const page = document.getElementById('crd-page');
    if (!page) return;

    const API     = page.dataset.api;
    const WARDS   = page.dataset.wards.split(',');
    const POLL_MS = 30000;

    const regionEl = document.getElementById('crd-region');
    const totalsEl = document.getElementById('crd-totals');
    const countsEl = document.getElementById('crd-counts');
    const listEl   = document.getElementById('crd-list');
    const emptyEl  = document.getElementById('crd-empty');
    const live     = document.getElementById('crd-live');
    const liveText = document.getElementById('crd-live-text');
    const select   = document.getElementById('crd-region-select');
    const viewOnly = document.getElementById('crd-viewonly');
    const alertsEl = document.getElementById('crd-alerts');
    const alertsT  = document.getElementById('crd-alerts-title');
    const alertsNo = document.getElementById('crd-alerts-none');
    const alertUl  = document.getElementById('crd-alert-list');
    const seenAll  = document.getElementById('crd-seen-all');

    // Which region to show: ?region=2 in the address (so a reload keeps it), else their own
    let regionId = parseInt(new URLSearchParams(location.search).get('region') || '0', 10) || 0;
    let busy = false;

    function el(tag, className, text) {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined && text !== null) node.textContent = text;
        return node;
    }

    // "5 min ago", "3 h ago", "2 days ago"
    function ago(min) {
        if (min === null) return t('crd.never');
        if (min < 1) return t('dsp.just_now');
        if (min < 60) return t('dsp.min_ago', { n: min });
        const h = Math.floor(min / 60);
        if (h < 24) return t('dsp.hours_ago', { n: h, m: min % 60 });
        return t('dsp.days_ago', { n: Math.floor(h / 24) });
    }

    // ---------- Region totals ----------
    function drawTotals(totals, counts) {
        // Only the kinds of ward this region has (no "0 free of 0" tiles)
        const shown = WARDS.filter((code) => totals[code] && totals[code].total > 0);
        totalsEl.replaceChildren(...shown.map((code) => {
            const w = totals[code];
            const li = el('li', 'crd-total card' + (w.total > 0 && w.free === 0 ? ' is-zero' : ''));
            li.append(
                el('span', 'crd-total__ward', t('ward.' + code)),
                el('strong', 'crd-total__free', String(w.free)),
                el('span', 'crd-total__of', t('crd.free_of', { total: w.total }))
            );
            return li;
        }));

        const items = [
            ['crd.count_hospitals', counts.hospitals, ''],
            ['crd.count_divert', counts.diverting, counts.diverting ? ' is-bad' : ''],
            ['crd.count_stale', counts.stale, counts.stale ? ' is-warn' : ''],
            ['crd.count_on_way', counts.on_the_way, ''],
        ];
        countsEl.replaceChildren(...items.map(([key, n, cls]) => el('li', 'crd-count' + cls, t(key, { n }))));
    }

    // ---------- One hospital ----------
    function hospitalCard(h) {
        const li = el('li', 'crd-hosp card' + (h.diverting ? ' is-divert' : h.problems.length ? ' is-problem' : ''));

        // Name, town, phone
        const top = el('div', 'crd-hosp__top');
        const name = el('div', 'crd-hosp__name');
        name.append(el('strong', null, h.name));
        if (h.town) name.append(el('span', 'crd-muted', h.town));
        top.append(name);
        if (h.phone) {
            const tel = el('a', 'crd-tel', h.phone);
            tel.href = 'tel:' + h.phone.replace(/[^\d+]/g, '');
            top.append(tel);
        }
        li.append(top);

        // What needs attention
        if (h.problems.length) {
            const p = el('div', 'crd-problems');
            h.problems.forEach((code) => {
                let text = t('crd.problem.' + code);
                if (code === 'divert' && h.divert_reason) text += ': ' + h.divert_reason;
                if (code === 'divert' && h.divert_until) text += ' ' + t('crd.divert_until', { time: h.divert_until.slice(11, 16) });
                p.append(el('span', 'crd-flag crd-flag--' + code, text));
            });
            li.append(p);
        }

        // Free beds per kind of ward
        const wards = el('ul', 'crd-wards');
        WARDS.forEach((code) => {
            const w = h.wards[code];
            if (!w) return;                                         // this hospital has no such ward
            const item = el('li', 'crd-ward' + (w.free === 0 ? ' is-zero' : ''));
            item.append(el('span', 'crd-ward__name', t('ward.' + code)),
                        el('strong', 'crd-ward__free', w.free + ' / ' + w.total));
            if (w.surge > 0) item.append(el('span', 'crd-ward__surge', t('crd.surge', { n: w.surge })));
            wards.append(item);
        });
        if (!wards.children.length) wards.append(el('li', 'crd-muted', t('crd.no_wards')));
        li.append(wards);

        // Fresh? On the way?
        const foot = el('div', 'crd-hosp__foot');
        foot.append(el('span', h.stale ? 'crd-stale' : 'crd-muted', t('crd.updated', { time: ago(h.updated_min) })));
        if (h.on_the_way > 0) foot.append(el('span', 'crd-chip', t('crd.on_way', { n: h.on_the_way })));
        li.append(foot);
        return li;
    }

    // ---------- Region dropdown ----------
    function drawPicker(regions, current, own) {
        if (select.options.length !== regions.length) {
            select.replaceChildren(...regions.map((r) => {
                const o = el('option', null, r.id === own ? t('crd.your_region', { region: r.name }) : r.name);
                o.value = r.id;
                return o;
            }));
        }
        select.value = String(current);
    }

    select.addEventListener('change', () => {
        regionId = parseInt(select.value, 10);
        const url = new URL(location.href);
        url.searchParams.set('region', regionId);
        history.replaceState(null, '', url);
        load();
    });

    // ---------- Alerts ----------
    function alertItem(a) {
        const li = el('li', 'crd-alert' + (a.seen ? ' is-seen' : ''));
        const body = el('div', 'crd-alert__body');
        body.append(el('strong', null, t('crd.alert.' + a.type)),
                    el('span', 'crd-muted', ago(a.age_min)));

        if (a.type === 'unmatched') {
            if (a.ward) body.append(el('span', null, t('crd.alert.ward', { ward: t('ward.' + a.ward) })));
            if (a.lat !== null && a.lng !== null) {
                const map = el('a', 'crd-tel', t('dsp.map'));
                map.href = 'https://www.google.com/maps?q=' + a.lat + ',' + a.lng;
                map.target = '_blank';
                map.rel = 'noopener';
                body.append(map);
            }
        } else {
            if (a.hospital_name) body.append(el('span', null, a.hospital_name));
            if (a.hospital_phone) {
                const tel = el('a', 'crd-tel', t('crd.alert.call_hospital', { phone: a.hospital_phone }));
                tel.href = 'tel:' + a.hospital_phone.replace(/[^\d+]/g, '');
                body.append(tel);
            }
            if (a.crew_name) body.append(el('span', 'crd-muted', t('crd.alert.crew', { crew: a.crew_name })));
        }
        li.append(body);

        if (!a.seen) {
            const b = el('button', 'btn', t('crd.seen'));
            b.type = 'button';
            b.addEventListener('click', () => markSeen({ action: 'seen', id: a.id }));
            li.append(b);
        }
        return li;
    }

    function drawAlerts(alerts, isOwn) {
        alertsEl.hidden = !isOwn;                  // alerts belong to the coordinator's own region
        if (!isOwn) return;
        const fresh = alerts.filter((a) => !a.seen).length;
        alertsT.textContent = t('crd.alerts_title', { n: fresh });
        alertsEl.classList.toggle('has-new', fresh > 0);
        alertsNo.hidden = alerts.length > 0;
        seenAll.hidden = fresh < 2;
        alertUl.replaceChildren(...alerts.map(alertItem));
        document.title = (fresh ? '(' + fresh + ') ' : '') + t('crd.title') + ' - BedLink';
    }

    async function markSeen(body) {
        if (busy) return;
        busy = true;
        const res = await api(API, { method: 'POST', body });
        busy = false;
        if (!res.ok) toast(res.error || t('crd.load_err'), 'error');
        load();
    }

    seenAll.addEventListener('click', () => markSeen({ action: 'seen_all' }));

    async function load() {
        const res = await api(API + (regionId ? '?region=' + regionId : ''));
        if (!res.ok) {
            live.classList.add('is-off');
            liveText.textContent = res.status === 401 ? t('dsp.logged_out') : (res.error || t('crd.load_err'));
            return;
        }
        const d = res.data;
        const isOwn = d.region_id === d.own_region_id;
        regionEl.textContent = t('crd.region', { region: d.region || '' });
        drawPicker(d.regions, d.region_id, d.own_region_id);
        document.getElementById('crd-h1').textContent = t(isOwn ? 'crd.title' : 'crd.title_other');
        viewOnly.hidden = isOwn;
        viewOnly.textContent = isOwn ? '' : t('crd.view_only', { region: d.region });
        drawAlerts(d.alerts, isOwn);
        drawTotals(d.totals, d.counts);
        emptyEl.hidden = d.hospitals.length > 0;
        listEl.replaceChildren(...d.hospitals.map(hospitalCard));
        live.classList.remove('is-off');
        liveText.textContent = t('dsp.updated', { time: new Date().toTimeString().slice(0, 5) });
    }

    load();
    setInterval(load, POLL_MS);
})();
