// assets/js/coord.js (Mimi): draws the regional coordinator's board (coordinator/index.php).
// Asks api/coordinator.php every 30 seconds. Every value from the server goes in with
// textContent, never innerHTML.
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

    async function load() {
        const res = await api(API);
        if (!res.ok) {
            live.classList.add('is-off');
            liveText.textContent = res.status === 401 ? t('dsp.logged_out') : (res.error || t('crd.load_err'));
            return;
        }
        const d = res.data;
        regionEl.textContent = t('crd.region', { region: d.region || '' });
        drawTotals(d.totals, d.counts);
        emptyEl.hidden = d.hospitals.length > 0;
        listEl.replaceChildren(...d.hospitals.map(hospitalCard));
        live.classList.remove('is-off');
        liveText.textContent = t('dsp.updated', { time: new Date().toTimeString().slice(0, 5) });
    }

    load();
    setInterval(load, POLL_MS);
})();
