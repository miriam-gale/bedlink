
 // assets/js/search.js (Mimi) - the public search page
const MOCK = new URLSearchParams(location.search).has('mock'); // add ?mock=1 to test without Yaw's API

const TOWNS = {
  'Accra Central': [5.5500, -0.2050],
  'Circle': [5.5700, -0.2215],
  'Kaneshie': [5.5660, -0.2360],
  'Achimota': [5.6224, -0.2269],
  'Madina': [5.6712, -0.1662],
  'Legon': [5.6508, -0.1870],
  'Tema': [5.6698, -0.0166],
  'Kumasi': [6.6885, -1.6244],
};

const form    = document.getElementById('search-form');
const list    = document.getElementById('results');
const gpsLine = document.getElementById('gps-line');
const townBox = document.getElementById('town-box');
const townIn  = document.getElementById('town');

let pos = null, wait = null, poller = null;

// Hospital image mapping
// Place the images in assets/img/hospitals/
const HOSPITAL_IMAGES = {
  'greater accra regional hospital': '/bedlink/assets/img/hospitals/ridge.jpg',
  'ridge hospital': '/bedlink/assets/img/hospitals/ridge.jpg',
  'korle bu teaching hospital': '/bedlink/assets/img/hospitals/korle-bu.jpg',
  'mamprobi polyclinic': '/bedlink/assets/img/hospitals/mamprobi.jpg',
};

const DEFAULT_HOSPITAL_IMAGE =
  '/bedlink/assets/img/hospitals/hospital-placeholder.jpg';

// Match a hospital name to its image
function getHospitalImage(name) {
  const normalized = (name || '').toLowerCase().trim();

  for (const [hospital, image] of Object.entries(HOSPITAL_IMAGES)) {
    if (normalized.includes(hospital)) {
      return image;
    }
  }

  return DEFAULT_HOSPITAL_IMAGE;
}

// Fill the town list from TOWNS
Object.keys(TOWNS).forEach(n => {
  document.getElementById('towns').append(new Option(n));
});

// 1. Where is the person?
if ('geolocation' in navigator) {
  navigator.geolocation.getCurrentPosition(p => {
    pos = {
      lat: p.coords.latitude,
      lng: p.coords.longitude
    };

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

  pos = {
    lat: p[0],
    lng: p[1]
  };

  gpsLine.textContent = t('pub.search.gps_town', {
    town: townIn.value
  });

  runSearch();
});

// 2. When a choice changes, wait 0.3 s before searching
form.addEventListener('change', () => {
  clearTimeout(wait);
  wait = setTimeout(runSearch, 300);
});

function runSearch() {
  if (!pos) return;

  const f = new FormData(form);

  const q = new URLSearchParams({
    lat: pos.lat,
    lng: pos.lng,
    ward: f.get('ward'),
    service: f.get('service') || '',
    nhis: f.get('nhis') ? 1 : 0,
  });

  const url = MOCK
    ? '/bedlink/assets/mock/search.json'
    : '/bedlink/api/search.php?' + q;

  poller?.stop();
  poller = poll(url, render, 10000);
}

// 3. Draw the cards
function render(data) {
  if (data.count === 0) {
    const p = Object.assign(document.createElement('p'), {
      className: 'card',
      textContent: t('pub.search.none')
    });

    list.replaceChildren(p);
    return;
  }

  list.replaceChildren(...data.results.map(card));
}

// 4. Build an individual hospital card
function card(h) {
  const el = document.createElement('article');
  el.className = 'card hospital';

  const level = h.free_beds >= 3
    ? 'free'
    : h.free_beds >= 1
      ? 'few'
      : 'none';

  // Hospital image
  const image = document.createElement('img');
  image.className = 'hospital-image';
  image.src = getHospitalImage(h.name);
  image.alt = h.name;
  image.loading = 'lazy';

  // Fallback image if the selected image is missing
  image.onerror = function () {
    if (this.src.includes('hospital-placeholder.jpg')) {
      this.remove();
      return;
    }

    this.src = DEFAULT_HOSPITAL_IMAGE;
  };

  


  // Hospital name
  const name = Object.assign(document.createElement('h2'), {
    textContent: h.name
  });

  // Distance and estimated travel time
  const meta = Object.assign(document.createElement('p'), {
    textContent: t('pub.card.dist', {
      km: h.distance_km,
      min: h.eta_min
    })
  });

  // Bed availability badge
  const badge = Object.assign(document.createElement('span'), {
    className: 'badge badge--' + level,
    textContent: tn('pub.card.free', h.free_beds)
  });

  // Update freshness
  const fresh = Object.assign(document.createElement('small'), {
    className: 'conf conf--' + h.confidence,
    textContent:
      t('conf.' + h.confidence) +
      ' · ' +
      t('pub.card.updated', {
        time: h.updated_ago
      })
  });

  // Buttons
  const row = document.createElement('div');
  row.className = 'btn-row';

  const call = Object.assign(document.createElement('a'), {
    className: 'btn',
    href: 'tel:' + h.phone,
    textContent: t('ui.call')
  });

  const go = Object.assign(document.createElement('a'), {
    className: 'btn btn--primary',
    textContent: t('ui.directions'),
    href: `https://www.google.com/maps/dir/?api=1&destination=${h.lat},${h.lng}`,
    target: '_blank',
    rel: 'noopener'
  });

  row.append(call, go);

  // Card content
  el.append(image, name, meta, badge, fresh, row);

  // Expected bed availability
  if (h.free_beds === 0 && h.expected_soon > 0) {
    el.append(
      Object.assign(document.createElement('p'), {
        className: 'hint',
        textContent: t('pub.card.soon', {
          n: h.expected_soon
        })
      })
    );
  }

  // Tap anywhere on the card except a button -> hospital page
  el.addEventListener('click', e => {
    if (!e.target.closest('a')) {
      location.href = 'hospital.php?id=' + h.hospital_id;
    }
  });

  return el;
}
