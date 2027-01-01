// assets/js/nbs.js (Mimi): draws the NBS officer's blood board (nbs/index.php).
// Asks api/nbs.php every 60 seconds. Every value from the server goes in with textContent.
(function () {
    'use strict';

    const page = document.getElementById('nbs-page');
    if (!page) return;

    const API     = page.dataset.api;
    const TYPES   = page.dataset.types.split(',');
    const POLL_MS = 60000;

    const select   = document.getElementById('nbs-region');
    const totalsEl = document.getElementById('nbs-totals');
    const countsEl = document.getElementById('nbs-counts');
    const listEl   = document.getElementById('nbs-list');
    const emptyEl  = document.getElementById('nbs-empty');
    const live     = document.getElementById('nbs-live');
    const liveText = document.getElementById('nbs-live-text');

    // ?region=2 in the address keeps the choice after a reload; nothing = all of Ghana
    let regionId = parseInt(new URLSearchParams(location.search).get('region') || '0', 10) || 0;

    function el(tag, className, text) {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined && text !== null) node.textContent = text;
        return node;
    }

    function ago(min) {
        if (min === null) return t('crd.never');
        if (min < 1) return t('dsp.just_now');
        if (min < 60) return t('dsp.min_ago', { n: min });
        const h = Math.floor(min / 60);
        if (h < 24) return t('dsp.hours_ago', { n: h, m: min % 60 });
        return t('dsp.days_ago', { n: Math.floor(h / 24) });
    }

    // ---------- Region dropdown ----------
    function drawPicker(regions) {
        if (select.options.length !== regions.length + 1) {
            const all = el('option', null, t('nbs.all_ghana'));
            all.value = 0;
            select.replaceChildren(all, ...regions.map((r) => {
                const o = el('option', null, r.name);
                o.value = r.id;
                return o;
            }));
        }
        select.value = String(regionId);
    }

    select.addEventListener('change', () => {
        regionId = parseInt(select.value, 10) || 0;
        const url = new URL(location.href);
        if (regionId) url.searchParams.set('region', regionId); else url.searchParams.delete('region');
        history.replaceState(null, '', url);
        load();
    });

    // ---------- Totals per blood type ----------
    function drawTotals(totals, counts) {
        totalsEl.replaceChildren(...TYPES.map((type) => {
            const tot = totals[type];
            const li = el('li', 'nbs-total card' + (tot.above_reserve === 0 ? ' is-zero' : tot.banks_out ? ' is-warn' : ''));
            li.append(el('span', 'nbs-total__type', type),
                      el('strong', 'nbs-total__units', String(tot.above_reserve)),
                      el('span', 'nbs-total__of', t('nbs.units_total', { n: tot.units })));
            if (tot.banks_out) li.append(el('span', 'nbs-total__out', t('nbs.banks_out', { n: tot.banks_out })));
            return li;
        }));
        countsEl.replaceChildren(
            el('li', 'nbs-count', t('nbs.count_banks', { n: counts.banks })),
            el('li', 'nbs-count' + (counts.problems ? ' is-bad' : ''), t('nbs.count_problems', { n: counts.problems })),
            el('li', 'nbs-count' + (counts.stale ? ' is-warn' : ''), t('nbs.count_stale', { n: counts.stale }))
        );
    }

    // ---------- One blood bank ----------
    function bankCard(b) {
        const li = el('li', 'nbs-bank card' + (b.out.length ? ' is-out' : b.problems.length ? ' is-problem' : ''));

        const top = el('div', 'nbs-bank__top');
        const name = el('div', 'nbs-bank__name');
        name.append(el('strong', null, b.name),
                    el('span', 'nbs-muted', [b.town, b.region].filter(Boolean).join(' · ')));
        top.append(name);
        if (b.phone) {
            const tel = el('a', 'nbs-tel', b.phone);
            tel.href = 'tel:' + b.phone.replace(/[^\d+]/g, '');
            top.append(tel);
        }
        li.append(top);

        if (b.problems.length) {
            const p = el('div', 'nbs-flags');
            if (b.out.length) p.append(el('span', 'nbs-flag nbs-flag--out', t('nbs.flag.out', { types: b.out.join(', ') })));
            if (b.critical.length) p.append(el('span', 'nbs-flag nbs-flag--critical', t('nbs.flag.critical', { types: b.critical.join(', ') })));
            if (b.stale) p.append(el('span', 'nbs-flag nbs-flag--stale', t('nbs.flag.stale')));
            li.append(p);
        }

        // The 8 blood types: units, coloured by level, with the reserve under it
        const grid = el('ul', 'nbs-types');
        TYPES.forEach((type) => {
            const s = b.stock[type];
            const cell = el('li', 'nbs-type nbs-type--' + (s ? s.level : 'missing'));
            cell.append(el('span', 'nbs-type__name', type),
                        el('strong', 'nbs-type__units', s ? String(s.units) : '–'));
            if (s) cell.append(el('span', 'nbs-type__reserve', t('nbs.reserve', { n: s.reserve })));
            grid.append(cell);
        });
        li.append(grid);

        li.append(el('p', b.stale ? 'nbs-stale' : 'nbs-muted', t('nbs.updated', { time: ago(b.updated_min) })));
        return li;
    }

    async function load() {
        const res = await api(API + (regionId ? '?region=' + regionId : ''));
        if (!res.ok) {
            live.classList.add('is-off');
            liveText.textContent = res.status === 401 ? t('dsp.logged_out') : (res.error || t('nbs.load_err'));
            return;
        }
        const d = res.data;
        regionId = d.region_id || 0;
        drawPicker(d.regions);
        drawTotals(d.totals, d.counts);
        emptyEl.hidden = d.banks.length > 0;
        listEl.replaceChildren(...d.banks.map(bankCard));
        live.classList.remove('is-off');
        liveText.textContent = t('dsp.updated', { time: new Date().toTimeString().slice(0, 5) });
    }

    load();
    setInterval(load, POLL_MS);
})();
