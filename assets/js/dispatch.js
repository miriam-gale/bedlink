// assets/js/dispatch.js (Mimi): draws the dispatcher's Calls page (dispatch/index.php).
// Asks api/dispatch.php for the calls every 10 seconds. Every value from the server goes in
// with textContent, never innerHTML, so a name like <script> shows as plain text.
(function () {
    'use strict';

    const page = document.getElementById('dsp-page');
    if (!page) return;

    const API      = page.dataset.api;
    const REASONS  = page.dataset.reasons.split(',');
    const POLL_MS  = 10000;
    const TICK_MS  = 15000;

    const list       = document.getElementById('dsp-list');
    const empty      = document.getElementById('dsp-empty');
    const openTitle  = document.getElementById('dsp-open-title');
    const liveText   = document.getElementById('dsp-live-text');
    const live       = document.getElementById('dsp-live');
    const closedT    = document.getElementById('dsp-closed-title');
    const closedList = document.getElementById('dsp-closed-list');
    const closedNone = document.getElementById('dsp-closed-empty');

    const state = {
        calls: [],
        closed: [],
        lateAfter: 120,
        fetchedAt: 0,      // when the last answer came (ages count on from there)
        closingId: null,   // the call whose "Why are you closing it?" box is open
        busy: false,
    };

    // ---------- Small helpers ----------
    function el(tag, className, text) {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined && text !== null) node.textContent = text;
        return node;
    }

    function ageNow(call) {
        return call.age_sec + Math.floor((Date.now() - state.fetchedAt) / 1000);
    }

    function agoText(sec) {
        const min = Math.floor(sec / 60);
        if (min < 1) return t('dsp.just_now');
        if (min < 60) return t('dsp.min_ago', { n: min });
        const h = Math.floor(min / 60);
        if (h < 24) return t('dsp.hours_ago', { n: h, m: min % 60 });
        return t('dsp.days_ago', { n: Math.floor(h / 24) });
    }

    function sinceFetch() {
        return Math.floor((Date.now() - state.fetchedAt) / 1000);
    }

    // Red when nobody has taken the call, or the crew it was sent to has not answered, for 2 minutes
    function isLate(call) {
        if (call.status === 'open') return ageNow(call) >= state.lateAfter;
        return !call.accepted && call.sent_sec !== null && call.sent_sec + sinceFetch() >= state.lateAfter;
    }

    function yesNo(v) {
        return v === 'yes' ? t('dsp.yes') : t('dsp.no');
    }

    // ---------- One call card ----------
    function callCard(call) {
        const late = isLate(call);
        const li = el('li', 'dsp-call card' + (late ? ' is-late' : '') + ' is-' + call.type);
        li.dataset.id = call.id;

        // Top line: what kind of call, its reference, status and age
        const top = el('div', 'dsp-call__top');
        top.append(
            el('span', 'dsp-badge dsp-badge--' + call.type, t('dsp.type.' + call.type)),
            el('span', 'dsp-ref', call.ref),
            el('span', 'dsp-status dsp-status--' + (call.accepted ? 'accepted' : call.status),
               t(call.trip_active ? 'dsp.status.trip' : call.accepted ? 'dsp.status.accepted' : 'dsp.status.' + call.status)),
            el('span', 'dsp-age', agoText(ageNow(call)))
        );
        li.append(top);

        if (late) {
            const n = Math.round(state.lateAfter / 60);
            li.append(el('p', 'dsp-late', call.status === 'open' ? t('dsp.late', { n }) : t('dsp.late_noanswer', { crew: call.crew_name, n })));
        }

        // Where
        const where = el('div', 'dsp-row');
        where.append(el('span', 'dsp-label', t('dsp.where')));
        const whereBody = el('div', 'dsp-value');
        if (call.near) {
            whereBody.append(el('strong', null, t('dsp.near', { place: call.near.place, km: call.near.km })));
        }
        const map = el('a', 'dsp-map', t('dsp.map'));
        map.href = 'https://www.google.com/maps?q=' + call.lat + ',' + call.lng;
        map.target = '_blank';
        map.rel = 'noopener';
        whereBody.append(map, el('small', 'dsp-coords', call.lat.toFixed(5) + ', ' + call.lng.toFixed(5)));
        where.append(whereBody);
        li.append(where);

        // Who called
        const who = el('div', 'dsp-row');
        who.append(el('span', 'dsp-label', t('dsp.caller')));
        const whoBody = el('div', 'dsp-value');
        if (call.caller_name) whoBody.append(el('strong', null, call.caller_name));
        if (call.caller_phone) {
            const tel = el('a', 'dsp-tel', call.caller_phone);
            tel.href = 'tel:' + call.caller_phone.replace(/[^\d+]/g, '');
            whoBody.append(tel);
        }
        if (!call.caller_name && !call.caller_phone) whoBody.append(el('span', 'dsp-muted', t('dsp.unknown_caller')));
        if (call.type === 'bystander' && call.reports > 1) {
            whoBody.append(el('span', 'dsp-chip', t('dsp.reports', { n: call.reports })));
        }
        who.append(whoBody);
        li.append(who);

        // What the reporters said (accident reports only)
        if (call.type === 'bystander') {
            const facts = el('div', 'dsp-row');
            facts.append(el('span', 'dsp-label', t('dsp.reported')));
            const f = el('div', 'dsp-value dsp-facts');
            if (call.people_hurt !== null) f.append(el('span', 'dsp-chip', t('dsp.hurt', { n: call.people_hurt })));
            if (call.awake) f.append(el('span', 'dsp-chip' + (call.awake === 'no' ? ' is-bad' : ''), t('dsp.awake') + ': ' + yesNo(call.awake)));
            if (call.bleeding) f.append(el('span', 'dsp-chip' + (call.bleeding === 'yes' ? ' is-bad' : ''), t('dsp.bleeding') + ': ' + yesNo(call.bleeding)));
            facts.append(f);
            li.append(facts);
        }

        // The crew: who it was sent to, and who is free nearby
        if (call.status === 'assigned') li.append(crewRow(call));
        if (!call.accepted) li.append(sendRow(call));

        li.append(state.closingId === call.id ? closeBox(call) : actions(call));
        return li;
    }

    function phoneLink(phone) {
        const tel = el('a', 'dsp-tel', phone);
        tel.href = 'tel:' + phone.replace(/[^\d+]/g, '');
        return tel;
    }

    // "Crew5 accepted, on the way" or "Sent to Crew5, waiting for an answer (1 min ago)"
    function crewRow(call) {
        const r = el('div', 'dsp-row');
        r.append(el('span', 'dsp-label', t('dsp.crew')));
        const v = el('div', 'dsp-value');
        v.append(el('strong', null, call.crew_name));
        if (call.crew_phone) v.append(phoneLink(call.crew_phone));
        if (call.crew_kind === 'driver') v.append(el('span', 'dsp-chip', t('dsp.driver_kind')));
        if (call.trip_active) {
            v.append(el('span', 'dsp-chip is-good', t('dsp.trip_to', { hospital: call.trip_hospital })));
        } else if (call.accepted) {
            v.append(el('span', 'dsp-chip is-good', t('dsp.crew_accepted')));
        } else {
            v.append(el('span', 'dsp-chip', t('dsp.crew_waiting', { time: agoText(call.sent_sec + sinceFetch()) })));
        }
        r.append(v);
        return r;
    }

    // The nearest free crews, each with a Send button
    function sendRow(call) {
        const r = el('div', 'dsp-row');
        r.append(el('span', 'dsp-label', call.status === 'assigned' ? t('dsp.send_other') : t('dsp.send_label')));
        const v = el('div', 'dsp-value dsp-crews');
        if (call.status === 'open' && call.declined_name) {
            v.append(el('span', 'dsp-chip is-bad', t('dsp.declined_by', { crew: call.declined_name })));
        }
        if (!call.crews.length) {
            v.append(el('span', 'dsp-muted', t('dsp.no_crews')));
        }
        const ul = el('ul', 'dsp-crew-list');
        call.crews.forEach((c) => {
            const item = el('li', 'dsp-crew');
            const info = el('div', 'dsp-crew__info');
            info.append(el('strong', null, c.name));
            if (c.kind === 'driver') info.append(el('span', 'dsp-chip', t('dsp.driver_kind')));
            info.append(el('span', 'dsp-muted', t('dsp.crew_km', { km: c.km }) + ' · ' + t('dsp.crew_seen', { time: agoText(c.seen_sec + sinceFetch()) })));
            const btn = el('button', 'btn btn--primary dsp-send-btn', t('dsp.send'));
            btn.type = 'button';
            btn.addEventListener('click', () => send(call, c, btn));
            item.append(info, btn);
            ul.append(item);
        });
        if (call.crews.length) v.append(ul);
        r.append(v);
        return r;
    }

    async function send(call, crew, btn) {
        if (state.busy) return;
        if (!(await confirmDialog(t('dsp.send_confirm', { crew: crew.name, ref: call.ref })))) return;
        state.busy = true;
        btn.disabled = true;
        const res = await api(API, { method: 'POST', body: { action: 'send', id: call.id, crew_id: crew.id } });
        state.busy = false;
        if (res.ok) toast(res.data.message);
        else { toast(res.error || t('dsp.load_err'), 'error'); btn.disabled = false; }
        load();
    }

    function actions(call) {
        const row = el('div', 'dsp-actions');
        const btn = el('button', 'btn dsp-close-btn', t('dsp.close'));
        btn.type = 'button';
        btn.addEventListener('click', () => {
            state.closingId = call.id;
            render();
            document.getElementById('dsp-reason-' + call.id)?.focus();
        });
        row.append(btn);
        return row;
    }

    // "Why are you closing it?" with the 5 reasons, then Close call / Cancel
    function closeBox(call) {
        const box = el('form', 'dsp-closebox');
        const id = 'dsp-reason-' + call.id;
        const label = el('label', null, t('dsp.reason_label'));
        label.htmlFor = id;
        const select = el('select');
        select.id = id;            // not "required": our own message below is translated, the browser's is not
        const first = el('option', null, t('dsp.reason_pick'));
        first.value = '';
        select.append(first);
        REASONS.forEach((r) => {
            const o = el('option', null, t('dsp.reason.' + r));
            o.value = r;
            select.append(o);
        });

        const ok = el('button', 'btn btn--danger', t('dsp.close'));
        ok.type = 'submit';
        const cancel = el('button', 'btn', t('ui.cancel'));
        cancel.type = 'button';
        cancel.addEventListener('click', () => { state.closingId = null; render(); });

        const btns = el('div', 'dsp-actions');
        btns.append(cancel, ok);
        box.append(label, select, btns);

        box.addEventListener('submit', async (ev) => {
            ev.preventDefault();
            if (!select.value) { toast(t('dsp.err.reason'), 'error'); select.focus(); return; }
            if (state.busy) return;
            if (!(await confirmDialog(t('dsp.close_confirm', { ref: call.ref })))) return;

            state.busy = true;
            ok.disabled = true;
            const res = await api(API, { method: 'POST', body: { action: 'close', id: call.id, reason: select.value } });
            state.busy = false;
            if (res.ok) {
                toast(res.data.message);
                state.closingId = null;
            } else {
                toast(res.error || t('dsp.load_err'), 'error');
                if (res.status === 409) state.closingId = null;   // someone else closed it already
                ok.disabled = false;
            }
            load();
        });
        return box;
    }

    // ---------- Closed today ----------
    function closedRow(call) {
        const li = el('li', 'dsp-closed__row');
        const time = call.closed_at ? call.closed_at.slice(11, 16) : '';
        li.append(
            el('span', 'dsp-ref', call.ref),
            el('span', null, t('dsp.type.' + call.type)),
            el('span', 'dsp-muted', call.closed_reason ? t('dsp.reason.' + call.closed_reason) : t('dsp.reason.done')),
            el('span', 'dsp-muted', time)
        );
        return li;
    }

    // ---------- Draw everything ----------
    function render() {
        // Late calls first, then the rest oldest first (the server already sorts oldest first)
        const calls = state.calls.slice().sort((a, b) => Number(isLate(b)) - Number(isLate(a)));
        openTitle.textContent = t('dsp.waiting', { n: calls.length });
        empty.hidden = calls.length > 0;
        list.replaceChildren(...calls.map(callCard));

        closedT.textContent = t('dsp.closed_title', { n: state.closed.length });
        closedNone.hidden = state.closed.length > 0;
        closedList.replaceChildren(...state.closed.map(closedRow));

        const late = calls.filter(isLate).length;
        document.title = (late ? '(' + late + ') ' : '') + t('dsp.title') + ' - BedLink';
    }

    async function load() {
        const res = await api(API);
        if (!res.ok) {
            live.classList.add('is-off');
            liveText.textContent = res.status === 401 ? t('dsp.logged_out') : t('dsp.load_err');
            return;
        }
        state.calls = res.data.calls;
        state.closed = res.data.closed;
        state.lateAfter = res.data.late_after_sec;
        state.fetchedAt = Date.now();
        // If the call being closed has gone (someone else closed it), shut its box
        if (state.closingId && !state.calls.some((c) => c.id === state.closingId)) state.closingId = null;

        live.classList.remove('is-off');
        liveText.textContent = t('dsp.updated', { time: new Date().toTimeString().slice(0, 5) });

        // Don't redraw under the dispatcher's hands while they pick a reason
        if (!state.closingId) render();
    }

    load();
    setInterval(load, POLL_MS);
    setInterval(() => { if (!state.closingId && state.fetchedAt) render(); }, TICK_MS);
})();
