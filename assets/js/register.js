/* assets/js/register.js (Miriam) — sign-up form checks in the browser (FR-08).
   The same rules run again on the server in User::register(), so switching JS off changes nothing.
   Uses textContent only and t() for every word. */
(() => {
  const form = document.getElementById('reg-form');
  if (!form) return;                                    // the success message is showing instead

  const roleSelect  = document.getElementById('role');
  const hospitalBox = document.getElementById('reg-hospital-box');
  const minLen      = Number(form.dataset.min) || 8;
  const HOSPITAL_ROLES = ['ward_nurse', 'doctor'];

  // 1. Show "Your hospital" only for ward nurses and doctors
  function toggleHospital() {
    hospitalBox.hidden = !HOSPITAL_ROLES.includes(roleSelect.value);
  }
  roleSelect.addEventListener('change', toggleHospital);
  toggleHospital();

  // Same Ghana number rule as User::normalisePhone() in PHP
  function phoneOk(value) {
    let p = value.replace(/[\s\-()]/g, '');
    if (p.startsWith('+233')) p = '0' + p.slice(4);
    return /^0[235]\d{8}$/.test(p);
  }

  // 2. Each check returns the error key, or '' if the field is fine
  const checks = {
    full_name: (v) => (/^\p{L}[\p{L}\s.'-]{1,99}$/u.test(v.trim()) ? '' : 'reg.err.name'),
    email:     (v) => (/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v.trim()) ? '' : 'reg.err.email'),
    phone:     (v) => (phoneOk(v) ? '' : 'reg.err.phone'),
    hospital_id: (v) => (HOSPITAL_ROLES.includes(roleSelect.value) && !v ? 'reg.err.hospital' : ''),
    password:  (v) => (v.length >= minLen && v.length <= 72 && /[A-Za-z]/.test(v) && /\d/.test(v)
                       ? '' : 'reg.err.password'),
    password2: (v) => (v === form.elements.password.value ? '' : 'reg.err.match'),
  };

  function showError(field, key) {
    const box = document.getElementById('err-' + field);
    const input = form.elements[field];
    if (box) box.textContent = key ? t(key, { min: minLen }) : '';
    if (input) input.setAttribute('aria-invalid', key ? 'true' : 'false');
  }

  function checkField(field) {
    const key = checks[field](form.elements[field].value);
    showError(field, key);
    return key === '';
  }

  // 3. Check a field when the person leaves it, and again on submit
  Object.keys(checks).forEach((field) => {
    form.elements[field]?.addEventListener('blur', () => checkField(field));
  });

  form.addEventListener('submit', (event) => {
    let firstBad = null;
    Object.keys(checks).forEach((field) => {
      if (!checkField(field) && !firstBad) firstBad = form.elements[field];
    });
    if (firstBad) {
      event.preventDefault();                          // don't send a form we know is wrong
      firstBad.focus();
    }
  });
})();