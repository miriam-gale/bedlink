// assets/js/nbs.js (Mimi): draws the NBS officer's blood board (nbs/index.php).
// Asks api/nbs.php every 60 seconds. Every value from the server goes in with textContent.
// 6B: the blood requests list at the top, with Sending (how many units) and Decline (why).
(function () {
    'use strict';

    const page = document.getElementById('nbs-page');
    if (!page) return;

    const API     = page.dataset.api;
    const REQ_API = page.dataset.requestsApi;
    const TYPES   = page.dataset.types.split(',');
    const POLL_MS = 60000;

    const select   = document.getElementById('nbs-region');
    const totalsEl = document.getElementById('nbs-totals');
    const countsEl = document.getElementById('nbs-counts');
    const listEl   = document.getElementById('nbs-list');
    const emptyEl  = document.getElementById('nbs-empty');
    const live     = document.getElementById('nbs-live');
    const liveText = document.getElementById('nbs-live-text');
    const reqBox   = document.getElementById('nbs-requests');
    const reqTitle = document.getElementById('nbs-req-title');
    const reqNone  = document.getElementById('nbs-req-none');
    const reqList  = document.getElementById('nbs-req-list');
    let declining = null;     // the request whose "Why?" box is open
    let busy = false;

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

    // ---------- 6B: blood requests ----------
    function requestItem(r) {
        const li = el('li', 'nbs-req' + (r.urgency === 'urgent' ? ' is-urgent' : '') + ' is-' + r.status);
        const head = el('div', 'nbs-req__head');
        head.append(el('strong', 'nbs-req__type', r.type),
                    el('span', null, t('breq.n_units', { n: r.units })),
                    el('span', 'nbs-flag' + (r.urgency === 'urgent' ? ' nbs-flag--out' : ''), t('breq.' + r.urgency)),
                    el('span', 'nbs-muted', r.ref + ' · ' + ago(r.age_min)));
        const who = el('div', 'nbs-req__who');
        who.append(el('span', null, r.hospital_name), el('span', 'nbs-muted', r.region));
        if (r.hospital_phone) {
            const tel = el('a', 'nbs-tel', r.hospital_phone);
            tel.href = 'tel:' + r.hospital_phone.replace(/[^\d+]/g, '');
            who.append(tel);
        }
        if (r.stock_units !== null) who.append(el('span', 'nbs-muted', t('nbs.req_has', { n: r.stock_units, type: r.type })));
        const body = el('div', 'nbs-req__body');
        body.append(head, who);
        if (r.note) body.append(el('p', 'nbs-req__note', r.note));
        li.append(body);

        if (r.status === 'sending') {
            li.append(el('p', 'nbs-req__sent', t('nbs.req_sent', { n: r.units_sent })));
            return li;
        }

        const actions = el('form', 'nbs-req__actions');
        if (declining === r.id) {
            const id = 'nbs-why-' + r.id;
            const label = el('label', null, t('nbs.req_why'));
            label.htmlFor = id;
            const why = el('input');
            why.type = 'text'; why.id = id; why.maxLength = 200;
            why.placeholder = t('nbs.req_why_hint');
            const ok = el('button', 'btn btn--danger', t('nbs.req_decline'));
            ok.type = 'submit';
            const cancel = el('button', 'btn', t('ui.cancel'));
            cancel.type = 'button';
            cancel.addEventListener('click', () => { declining = null; drawRequests(lastRequests); });
            actions.append(label, why, cancel, ok);
            actions.addEventListener('submit', (ev) => {
                ev.preventDefault();
                if (!why.value.trim()) { toast(t('breq.err.reason'), 'error'); why.focus(); return; }
                post({ action: 'decline', id: r.id, reason: why.value.trim() }, ok);
            });
            setTimeout(() => why.focus(), 0);
        } else {
            const id = 'nbs-units-' + r.id;
            const label = el('label', null, t('nbs.req_send_units'));
            label.htmlFor = id;
            const units = el('input');
            units.type = 'number'; units.id = id; units.min = 1; units.max = 50; units.value = r.units;
            units.inputMode = 'numeric';
            const send = el('button', 'btn btn--primary', t('nbs.req_send'));
            send.type = 'submit';
            const no = el('button', 'btn', t('nbs.req_decline'));
            no.type = 'button';
            no.addEventListener('click', () => { declining = r.id; drawRequests(lastRequests); });
            actions.append(label, units, no, send);
            actions.addEventListener('submit', async (ev) => {
                ev.preventDefault();
                const n = parseInt(units.value, 10);
                if (!(n >= 1 && n <= 50)) { toast(t('breq.err.units'), 'error'); return; }
                if (!(await confirmDialog(t('nbs.req_send_confirm', { n, type: r.type, hospital: r.hospital_name })))) return;
                post({ action: 'send', id: r.id, units: n }, send);
            });
        }
        li.append(actions);
        return li;
    }

    let lastRequests = [];
    function drawRequests(rows) {
        lastRequests = rows;
        const waiting = rows.filter((r) => r.status === 'open').length;
        reqTitle.textContent = t('nbs.req_title', { n: waiting });
        reqBox.classList.toggle('has-urgent', rows.some((r) => r.status === 'open' && r.urgency === 'urgent'));
        reqNone.hidden = rows.length > 0;
        reqList.replaceChildren(...rows.map(requestItem));
    }

    async function post(body, btn) {
        if (busy) return;
        busy = true;
        if (btn) btn.disabled = true;
        const res = await api(REQ_API, { method: 'POST', body });
        busy = false;
        if (btn) btn.disabled = false;
        if (res.ok) { toast(res.data.message); declining = null; }
        else toast(res.error || t('nbs.load_err'), 'error');
        load();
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
        // Don't redraw the requests under the officer's hands while they type
        if (!reqList.contains(document.activeElement)) drawRequests(d.requests);
        else lastRequests = d.requests;
        drawTotals(d.totals, d.counts);
        emptyEl.hidden = d.banks.length > 0;
        listEl.replaceChildren(...d.banks.map(bankCard));
        live.classList.remove('is-off');
        liveText.textContent = t('dsp.updated', { time: new Date().toTimeString().slice(0, 5) });
    }

    load();
    setInterval(load, POLL_MS);
})();
