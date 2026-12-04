// assets/js/help.js (Mimi) — "Get help now": hold the red button for 3 seconds.
//
// What it does, in order:
//   1. The person presses and holds the button. A bar fills for 3 seconds (CSS does the animation).
//   2. While they hold, we already ask the phone for its location, so it is usually ready at 3 seconds.
//   3. If they let go early, nothing is sent. If they keep holding, we send the location to api/help.php.
//   4. We show the reference number, and a big "Call 112" link. Calling is always one tap away,
//      even when the location, the network or the server fails.
//
// Needs app.js first (api() and t()) and lang/js.php. Pages load this file with:
//   <script src="/bedlink/assets/js/help.js" defer></script>
// No inline JavaScript in pages, and all words come from t('key').

(() => {
  const HOLD_MS = 3000;                       // how long to hold. The CSS bar reads this same number.

  const button    = document.querySelector('[data-help-hold]');
  const statusBox = document.getElementById('help-status');
  if (!button || !statusBox) return;          // this page has no help button: do nothing

  button.style.setProperty('--help-hold-ms', HOLD_MS + 'ms');   // CSS uses it for the fill speed

  let holdTimer       = null;                 // the 3-second countdown (null = not holding)
  let positionPromise = null;                 // the location request that started when they pressed
  let busy            = false;                // true while sending: stops a second request

  // Show a message under the button (textContent, never innerHTML).
  function say(message) {
    statusBox.textContent = message;
  }

  // The big Call 112 link. A normal link, so it works without any JavaScript logic.
  function showCallLink() {
    if (document.getElementById('help-call')) return;     // only one
    const link = document.createElement('a');
    link.id = 'help-call';
    link.href = 'tel:112';
    link.className = 'btn btn--danger help-call';
    link.textContent = t('help.call112');
    statusBox.after(link);
  }

  // Ask the phone where it is. Gives back a promise: {lat, lng} or an error.
  function getPosition() {
    return new Promise((resolve, reject) => {
      if (!navigator.geolocation) {
        reject(new Error('no geolocation'));
        return;
      }
      navigator.geolocation.getCurrentPosition(
        pos => resolve({ lat: pos.coords.latitude, lng: pos.coords.longitude }),
        reject,
        { enableHighAccuracy: true, timeout: 8000, maximumAge: 30000 }
      );
    });
  }

  // They held for the full 3 seconds: send the request.
  async function sendHelp() {
    busy = true;
    button.disabled = true;                   // grey it out so a double tap cannot send twice
    button.classList.remove('is-holding');
    say(t('help.sending'));

    let place;
    try {
      place = await positionPromise;          // started when they pressed down
    } catch {
      say(t('help.no_gps'));
      showCallLink();
      button.disabled = false;                // they can try again
      busy = false;
      return;
    }

    const res = await api('/bedlink/api/help.php', {
      method: 'POST',
      body: { lat: place.lat, lng: place.lng }
    });

    if (!res.ok) {
      // We choose our own words from the status number. We never show the server's English text.
      const key = res.status === 429 ? 'help.too_many'
                : res.status === 422 ? 'help.outside'
                : 'help.fail';
      say(t(key));
      showCallLink();
      button.disabled = false;
      busy = false;
      return;
    }

    const texted = Number(res.data?.contacts_texted ?? 0);
    const parts  = [t('help.sent', { ref: res.data?.reference ?? '' })];
    if (texted > 0) parts.push(tn('help.texted', texted));
    say(parts.join(' '));
    showCallLink();
    // On success the button stays grey: the request is sent. A page reload resets it.
  }

  // Finger or key goes down: start the countdown.
  function startHold() {
    if (busy || holdTimer) return;
    positionPromise = getPosition();
    positionPromise.catch(() => {});          // an error is handled later in sendHelp(), not here
    button.classList.add('is-holding');       // CSS starts filling the bar
    say(t('help.holding'));
    holdTimer = setTimeout(() => {
      holdTimer = null;
      sendHelp();
    }, HOLD_MS);
  }

  // Finger or key comes up too early: cancel, nothing is sent.
  function cancelHold() {
    if (!holdTimer) return;
    clearTimeout(holdTimer);
    holdTimer = null;
    button.classList.remove('is-holding');
    say(t('help.too_early'));
  }

  // ---- Touch and mouse ----
  button.addEventListener('pointerdown', e => {
    if (e.pointerType === 'mouse' && e.button !== 0) return;   // left click only
    startHold();
  });
  button.addEventListener('pointerup', cancelHold);
  button.addEventListener('pointercancel', cancelHold);
  button.addEventListener('pointerleave', cancelHold);          // finger slid off the button
  button.addEventListener('contextmenu', e => e.preventDefault()); // a long press must not open a menu

  // ---- Keyboard (Space or Enter), so it works without a screen touch ----
  button.addEventListener('keydown', e => {
    if ((e.key === ' ' || e.key === 'Enter') && !e.repeat) {
      e.preventDefault();
      startHold();
    }
  });
  button.addEventListener('keyup', e => {
    if (e.key === ' ' || e.key === 'Enter') cancelHold();
  });
  button.addEventListener('blur', cancelHold);
})();
