// assets/js/crew-call.js (Mimi): the crew's "New call" card (includes/crew-call.php).
// 1. Every 10 s: asks api/calls.php if a dispatcher has sent this crew a call, and shows it.
// 2. Every 60 s: shares the crew's location (from the page's #lat/#lng, which ambulance.js fills),
//    so the dispatcher sees this crew as "free". Nothing is shared when the page is closed.
// Every value from the server goes in with textContent, never innerHTML.
(function () {
    'use strict';

    const box = document.getElementById('crew-call');
    if (!box) return;

    const API      = box.dataset.api;
    const LOC_API  = box.dataset.locationApi;
    const POLL_MS  = 10000;
    const SHARE_MS = 60000;
    const baseTitle = document.title;

    let current = null;      // the call we are showing (or null)
    let busy = false;
    let lastShare = 0;

    function el(tag, className, text) {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined && text !== null) node.textContent = text;
        return node;
    }

    function row(label, ...children) {
        const r = el('div', 'crew-call__row');
        const v = el('div', 'crew-call__value');
        v.append(...children);
        r.append(el('span', 'crew-call__label', label), v);
        return r;
    }

    function render(call) {
        current = call;
        if (!call) {
            box.hidden = true;
            box.replaceChildren();
            document.title = baseTitle;
            return;
        }
        box.hidden = false;
        box.classList.toggle('is-accepted', call.accepted);
        document.title = (call.accepted ? '' : '(!) ') + baseTitle;

        const head = el('div', 'crew-call__head');
        head.append(
            el('span', 'crew-call__kicker', call.accepted ? t('call.yours') : t('call.new')),
            el('span', 'crew-call__ref', call.ref + ' · ' + t('dsp.type.' + call.type))
        );

        // Where
        const map = el('a', 'crew-call__map', t('dsp.map'));
        map.href = 'https://www.google.com/maps/dir/?api=1&destination=' + call.lat + ',' + call.lng;
        map.target = '_blank';
        map.rel = 'noopener';
        const where = row(t('dsp.where'),
            el('strong', null, call.near ? t('dsp.near', { place: call.near.place, km: call.near.km }) : call.lat.toFixed(5) + ', ' + call.lng.toFixed(5)),
            map);

        // Who called
        const who = [];
        if (call.caller_name) who.push(el('strong', null, call.caller_name));
        if (call.caller_phone) {
            const tel = el('a', 'crew-call__tel', call.caller_phone);
            tel.href = 'tel:' + call.caller_phone.replace(/[^\d+]/g, '');
            who.push(tel);
        }
        if (!who.length) who.push(el('span', 'crew-call__muted', t('dsp.unknown_caller')));

        box.replaceChildren(head, where, row(t('dsp.caller'), ...who));

        // What bystanders said
        if (call.type === 'bystander') {
            const facts = [];
            if (call.people_hurt !== null) facts.push(el('span', 'crew-call__chip', t('dsp.hurt', { n: call.people_hurt })));
            if (call.awake) facts.push(el('span', 'crew-call__chip' + (call.awake === 'no' ? ' is-bad' : ''), t('dsp.awake') + ': ' + (call.awake === 'yes' ? t('dsp.yes') : t('dsp.no'))));
            if (call.bleeding) facts.push(el('span', 'crew-call__chip' + (call.bleeding === 'yes' ? ' is-bad' : ''), t('dsp.bleeding') + ': ' + (call.bleeding === 'yes' ? t('dsp.yes') : t('dsp.no'))));
            if (facts.length) box.append(row(t('dsp.reported'), ...facts));
        }

        const actions = el('div', 'crew-call__actions');
        if (call.accepted) {
            box.append(el('p', 'crew-call__next', t('call.next')));
            actions.append(
                button(t('call.cant_go'), 'btn', 'decline', t('call.cant_go_confirm', { ref: call.ref })),
                button(t('call.not_there'), 'btn', 'not_there', t('call.not_there_confirm', { ref: call.ref }))
            );
        } else {
            actions.append(
                button(t('call.decline'), 'btn', 'decline', t('call.decline_confirm', { ref: call.ref })),
                button(t('call.accept'), 'btn btn--primary', 'accept', null)
            );
        }
        box.append(actions);
    }

    function button(label, className, action, confirmText) {
        const b = el('button', className, label);
        b.type = 'button';
        b.addEventListener('click', async () => {
            if (busy || !current) return;
            if (confirmText && !(await confirmDialog(confirmText))) return;
            busy = true;
            b.disabled = true;
            const res = await api(API, { method: 'POST', body: { action, id: current.id } });
            busy = false;
            if (res.ok) {
                toast(res.data.message);
                if (action === 'accept') box.scrollIntoView({ behavior: 'smooth', block: 'start' });
            } else {
                toast(res.error || t('dsp.load_err'), 'error');
            }
            load();
        });
        return b;
    }

    async function load() {
        if (busy) return;
        const res = await api(API);
        if (!res.ok) return;                      // keep what we show; try again in 10 s
        const call = res.data.call;
        // Redraw only when something changed, so a button is not swapped under a finger
        const key = call ? call.id + ':' + call.accepted : '';
        const oldKey = current ? current.id + ':' + current.accepted : '';
        if (key !== oldKey) {
            const isNew = call && !call.accepted && (!current || current.id !== call.id);
            render(call);
            if (isNew) box.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    }

    // Share where we are, at most once a minute (the server also ignores points closer than 10 s apart)
    async function share() {
        const lat = parseFloat(document.getElementById('lat')?.value || '');
        const lng = parseFloat(document.getElementById('lng')?.value || '');
        if (!isFinite(lat) || !isFinite(lng)) return;          // no GPS or town yet: try again soon
        if (Date.now() - lastShare < SHARE_MS) return;
        lastShare = Date.now();
        await api(LOC_API, { method: 'POST', body: { lat, lng } });
    }

    load();
    setInterval(load, POLL_MS);
    setInterval(share, 5000);
})();
