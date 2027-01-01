// assets/js/blood-requests.js (Mimi): "Ask NBS for blood" on the blood bank page (includes/blood-requests.php).
// Sends a request, lists this hospital's requests (every 30 s), and lets the blood bank
// Cancel (while waiting) or mark Received (while NBS is sending). Values go in with textContent.
(function () {
    'use strict';

    const box = document.getElementById('breq');
    if (!box) return;

    const API     = box.dataset.api;
    const POLL_MS = 30000;
    const form    = document.getElementById('breq-form');
    const list    = document.getElementById('breq-list');
    const none    = document.getElementById('breq-none');
    const submit  = document.getElementById('breq-submit');
    let busy = false;

    function el(tag, className, text) {
        const node = document.createElement(tag);
        if (className) node.className = className;
        if (text !== undefined && text !== null) node.textContent = text;
        return node;
    }

    function statusText(r) {
        if (r.status === 'open')     return t('breq.status.open');
        if (r.status === 'sending')  return t('breq.status.sending', { n: r.units_sent });
        if (r.status === 'received') return t('breq.status.received', { n: r.units_sent });
        if (r.status === 'declined') return t('breq.status.declined', { reason: r.decline_reason || '' });
        return t('breq.status.cancelled');
    }

    function item(r) {
        const li = el('li', 'breq-item is-' + r.status);
        const main = el('div', 'breq-item__main');
        main.append(el('strong', 'breq-item__type', r.type),
                    el('span', null, t('breq.n_units', { n: r.units })),
                    el('span', 'breq-chip' + (r.urgency === 'urgent' ? ' is-urgent' : ''), t('breq.' + r.urgency)),
                    el('span', 'breq-item__ref', r.ref));
        const status = el('p', 'breq-item__status', statusText(r));
        const body = el('div', 'breq-item__body');
        body.append(main, status);
        if (r.note) body.append(el('p', 'breq__muted', r.note));
        li.append(body);

        const actions = el('div', 'breq-item__actions');
        if (r.status === 'sending') {
            actions.append(button(t('breq.received'), 'btn btn--primary', { action: 'received', id: r.id },
                                  t('breq.received_confirm', { n: r.units_sent, type: r.type })));
        }
        if (r.status === 'open') {
            actions.append(button(t('ui.cancel'), 'btn', { action: 'cancel', id: r.id },
                                  t('breq.cancel_confirm', { type: r.type })));
        }
        if (actions.children.length) li.append(actions);
        return li;
    }

    function button(label, className, body, confirmText) {
        const b = el('button', className, label);
        b.type = 'button';
        b.addEventListener('click', async () => {
            if (busy) return;
            if (confirmText && !(await confirmDialog(confirmText))) return;
            await post(body, b);
            // The stock grid above (James's bloodbank.js) shows the new units after its own refresh
            if (body.action === 'received') document.getElementById('bb-refresh-btn')?.click();
        });
        return b;
    }

    async function post(body, btn) {
        busy = true;
        if (btn) btn.disabled = true;
        const res = await api(API, { method: 'POST', body });
        busy = false;
        if (btn) btn.disabled = false;
        if (res.ok) toast(res.data.message);
        else toast(res.error || t('breq.err.load'), 'error');
        await load();
        return res.ok;
    }

    form.addEventListener('submit', async (ev) => {
        ev.preventDefault();
        if (busy) return;
        const units = parseInt(document.getElementById('breq-units').value, 10);
        if (!(units >= 1 && units <= 50)) { toast(t('breq.err.units'), 'error'); return; }
        const body = {
            action: 'create',
            blood_type: document.getElementById('breq-type').value,
            units,
            urgency: form.querySelector('input[name="breq-urgency"]:checked')?.value || 'routine',
            note: document.getElementById('breq-note').value.trim(),
        };
        if (await post(body, submit)) document.getElementById('breq-note').value = '';
    });

    async function load() {
        const res = await api(API);
        if (!res.ok) return;
        const rows = res.data.requests;
        none.hidden = rows.length > 0;
        list.replaceChildren(...rows.map(item));
    }

    load();
    setInterval(load, POLL_MS);
})();
