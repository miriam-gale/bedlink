// assets/js/hospital.js (Mimi) - one hospital's details
const q    = new URLSearchParams(location.search);
const id   = Number(q.get('id'));
const MOCK = q.has('mock');
const lat  = q.get('lat') || 5.55, lng = q.get('lng') || -0.205;   // Accra centre if we don't know where you are

const WARDS = ['emergency', 'maternity', 'children', 'general'];
const WARD_ICONS  = { emergency: 'fa-bolt', maternity: 'fa-person-pregnant', children: 'fa-child', general: 'fa-bed' };
const BLOOD_CLASS = { good: 'good', low: 'low', critical: 'very-low', none: 'none' };   // API word -> your CSS class

const $  = (sel) => document.querySelector(sel);
const el = (tag, props = {}) => Object.assign(document.createElement(tag), props);   // small helper

async function load() {
  if (document.hidden) return;                     // tab not visible: don't waste data

  // 1. Free beds: one request per ward, all sent at the same time
  const replies = await Promise.all(WARDS.map(w => api(MOCK
    ? '/bedlink/assets/mock/search.json'
    : `/bedlink/api/search.php?hospital_id=${id}&ward=${w}&lat=${lat}&lng=${lng}&nhis=0`)));

  const rows = [];
  replies.forEach((res, i) => {
    const h = res.ok && res.data.results.find(r => r.hospital_id === id);
    if (!h) return;                                // this hospital has no such ward: skip it
    if (!rows.length) drawTop(h);                  // name, photo, phone... from the first answer

    const level = h.free_beds >= 3 ? 'available' : h.free_beds >= 1 ? 'low' : 'none';
    const icon  = el('i', { className: 'fas ' + WARD_ICONS[WARDS[i]] + ' bed-ward-icon' });
    icon.setAttribute('aria-hidden', 'true');

    const name = el('span', { className: 'bed-ward-name' });
    name.append(icon, el('span', { textContent: t('ward.' + WARDS[i]) }));

    const count = el('span', { className: 'bed-count bed-count--' + level, textContent: tn('pub.card.free', h.free_beds) });

    const row = el('div', { className: 'bed-row' });
    row.append(name, count);
    rows.push(row);
  });

  if (!rows.length) {                              // wrong id, or the hospital wasn't found
    $('#h-name').textContent = t('hosp.notfound');
    return;
  }
  $('#h-wards').replaceChildren(...rows);

  // 2. Blood: levels only (the API never sends units to the public)
  const blood = await api(MOCK ? '/bedlink/assets/mock/blood.json' : '/bedlink/api/blood.php?hospital_id=' + id);
    const stock = blood.ok ? blood.data.stock : [];
  if (!stock.length) {                             // failed, or this hospital has no blood bank
    $('#h-blood').replaceChildren(el('p', {
      className: 'blood-empty',
      textContent: t(blood.ok ? 'hosp.blood_none' : 'err.server')
    }));
  } else {
    $('#h-blood').replaceChildren(...blood.data.stock.map(s => {
      const card = el('div', { className: 'blood-card' });
      card.append(
        el('span', { className: 'blood-type', textContent: s.blood_type }),
        el('span', { className: 'blood-status blood-status--' + (BLOOD_CLASS[s.level] || 'none'), textContent: t('blood.' + s.level) })
      );
      return card;
    }));
  }
}

function drawTop(h) {
  $('#h-name').textContent = h.name;
  document.title = h.name + ' - BedLink';
  $('#h-meta').textContent = t('pub.card.dist', { km: h.distance_km, min: h.eta_min });

  $('#h-fresh-text').textContent = t('conf.' + h.confidence) + ' · ' + t('pub.card.updated', { time: h.updated_ago });
  $('#h-fresh').hidden = false;

  const img = $('#h-img');                         // same photos as the search cards (from app.js)
  img.src = getHospitalImage(h.name);
  img.alt = h.name;
  img.hidden = false;
    img.onerror = () => { img.hidden = true; };      // photo missing: hide it instead of showing a broken icon

  $('#h-call').href = 'tel:' + h.phone;
  $('#h-go').href = `https://www.google.com/maps/dir/?api=1&destination=${h.lat},${h.lng}`;
}

if (MOCK) document.querySelector('.hospital-back-btn').href = '/bedlink/?mock=1';   // testing: go back to the mock search
load();
setInterval(load, 15000);                          // refresh every 15 seconds