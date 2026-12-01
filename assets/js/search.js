// assets/js/search.js (Mimi) - the public search page
const MOCK = new URLSearchParams(location.search).has('mock');   // add ?mock=1 to test without Yaw's API
const TOWNS = {                                   // used when GPS is refused (approximate town centres)
  'Accra Central': [5.5500, -0.2050], 'Circle': [5.5700, -0.2215], 'Kaneshie': [5.5660, -0.2360],
  'Achimota': [5.6224, -0.2269], 'Madina': [5.6712, -0.1662], 'Legon': [5.6508, -0.1870],
  'Tema': [5.6698, -0.0166], 'Kumasi': [6.6885, -1.6244],
};
const form    = document.getElementById('search-form');
const list    = document.getElementById('results');
const gpsLine = document.getElementById('gps-line');
const townBox = document.getElementById('town-box');
const townIn  = document.getElementById('town');
let pos = null, wait = null, poller = null;

// Fill the town list from TOWNS, so the HTML and the JavaScript always agree
Object.keys(TOWNS).forEach(n => document.getElementById('towns').append(new Option(n)));

// 1. Where is the person?
if ('geolocation' in navigator) {
  navigator.geolocation.getCurrentPosition(p => {
    pos = { lat: p.coords.latitude, lng: p.coords.longitude };
    gpsLine.textContent = t('pub.search.gps_ok');
    runSearch();
  }, noGps);
} else {
  noGps();
}
function noGps() {
  gpsLine.textContent = t('pub.search.gps_fail');
  townBox.hidden = false;
}
townIn.addEventListener('change', () => {
  const p = TOWNS[townIn.value];
  if (!p) return;
  pos = { lat: p[0], lng: p[1] };
  gpsLine.textContent = t('pub.search.gps_town', { town: townIn.value });
  runSearch();
});

// 2. When a choice changes, wait 0.3 s (so fast tapping = 1 request), then search
form.addEventListener('change', () => {
  clearTimeout(wait);
  wait = setTimeout(runSearch, 300);
});

function runSearch() {
  if (!pos) return;
  const f = new FormData(form);
  const q = new URLSearchParams({
    lat: pos.lat, lng: pos.lng,
    ward: f.get('ward'), service: f.get('service') || '', nhis: f.get('nhis') ? 1 : 0,
  });
  const url = MOCK ? '/bedlink/assets/mock/search.json' : '/bedlink/api/search.php?' + q;
  poller?.stop();                                 // stop the old search before starting the new one
  poller = poll(url, render, 10000);              // ask again every 10 seconds
}

// 3. Draw the cards
function render(data) {
  if (data.count === 0) {
    const p = Object.assign(document.createElement('p'), { className: 'card', textContent: t('pub.search.none') });
    list.replaceChildren(p);
    return;
  }
  list.replaceChildren(...data.results.map(card));
}

function card(h) {
  const el = document.createElement('article');
  el.className = 'card hospital';
  const level = h.free_beds >= 3 ? 'free' : h.free_beds >= 1 ? 'few' : 'none';   // badge colour

  const name  = Object.assign(document.createElement('h2'), { textContent: h.name });
  const meta  = Object.assign(document.createElement('p'), { textContent: t('pub.card.dist', { km: h.distance_km, min: h.eta_min }) });
  const badge = Object.assign(document.createElement('span'), { className: 'badge badge--' + level, textContent: tn('pub.card.free', h.free_beds) });
  const fresh = Object.assign(document.createElement('small'), {
    className: 'conf conf--' + h.confidence,
    textContent: t('conf.' + h.confidence) + ' · ' + t('pub.card.updated', { time: h.updated_ago }),
  });
  const row  = Object.assign(document.createElement('div'), { className: 'btn-row' });
  const call = Object.assign(document.createElement('a'), { className: 'btn', href: 'tel:' + h.phone, textContent: t('ui.call') });
  const go   = Object.assign(document.createElement('a'), { className: 'btn btn--primary', textContent: t('ui.directions'),
    href: `https://www.google.com/maps/dir/?api=1&destination=${h.lat},${h.lng}`, target: '_blank', rel: 'noopener' });
  row.append(call, go);
  el.append(name, meta, badge, fresh, row);
  if (h.free_beds === 0 && h.expected_soon > 0) {
    el.append(Object.assign(document.createElement('p'), { className: 'hint', textContent: t('pub.card.soon', { n: h.expected_soon }) }));
  }
  // Tap anywhere on the card except a button -> the hospital page
  el.addEventListener('click', e => { if (!e.target.closest('a')) location.href = 'hospital.php?id=' + h.hospital_id; });
  return el;
}