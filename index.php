<?php
// index.php (Mimi) - the public search page. No login needed.
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/i18n.php';
$pageTitle = t('pub.search.title');
$bodyClass = 'page-search';
require __DIR__ . '/includes/header.php';
?>
<main class="container">
  <h1><?= e(t('pub.search.title')) ?></h1>
  <p id="gps-line" class="gps" aria-live="polite"><?= e(t('pub.search.gps_wait')) ?></p>
  <label id="town-box" hidden><?= e(t('pub.search.town')) ?>
    <input id="town" list="towns" autocomplete="off"><datalist id="towns"></datalist>
  </label>

  <form id="search-form">
    <fieldset class="chips"><legend><?= e(t('pub.search.ward')) ?></legend>
      <label><input type="radio" name="ward" value="emergency" checked> <?= e(t('ward.emergency')) ?></label>
      <label><input type="radio" name="ward" value="maternity"> <?= e(t('ward.maternity')) ?></label>
      <label><input type="radio" name="ward" value="children"> <?= e(t('ward.children')) ?></label>
      <label><input type="radio" name="ward" value="general"> <?= e(t('ward.general')) ?></label>
    </fieldset>
    <label><?= e(t('pub.search.service')) ?>
      <select name="service">
        <option value=""><?= e(t('pub.search.any')) ?></option>
        <?php foreach (['ct_scan', 'theatre', 'trauma_surgery', 'icu', 'obstetrics', 'blood_bank'] as $s): ?>
          <option value="<?= e($s) ?>"><?= e(t('svc.' . $s)) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label class="switch"><input type="checkbox" name="nhis" checked> <?= e(t('pub.search.nhis')) ?></label>
  </form>

  <div id="results" aria-live="polite"></div>
</main>
<script src="/bedlink/assets/js/search.js" defer></script>
<?php require __DIR__ . '/includes/footer.php'; ?>