// assets/js/driver.js (Mimi): small extras for driver/index.php. ambulance.js does the real work
// (GPS, town list, sending the form). This only shows a green tick once a location is known,
// because ambulance.js fills the hidden #lat box without telling anyone.
(function () {
    'use strict';
    const lat = document.getElementById('lat');
    const card = document.getElementById('drv-loc');
    if (!lat || !card) return;

    const timer = window.setInterval(function () {
        const found = lat.value !== '';
        card.classList.toggle('is-found', found);
        if (found) window.clearInterval(timer);       // found once is enough (ambulance.js keeps it updated)
    }, 500);
})();
