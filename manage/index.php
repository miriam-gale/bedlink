<?php
// manage/index.php (Mimi): Manage hospital > Hospital details. Hospital admins only.
// Phone, address, NHIS, insurers, languages and services. The checks and saving live in classes/HospitalAdmin.php.
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/HospitalAdmin.php';

requireRole(['hospital_admin']);
$hospitalId = (int)($_SESSION['hospital_id'] ?? 0);          // ALWAYS from the session, never from the form

// 1. The form was sent: save it, then reload with GET (Post/Redirect/Get)
$errors = [];
$posted = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $result = HospitalAdmin::updateDetails($pdo, $hospitalId, $_POST);
    if ($result['ok']) {
        $_SESSION['mng_flash'] = $result['key'];
        header('Location: /bedlink/manage/');
        exit;
    }
    $errors = $result['errors'];
    $posted = $_POST;
}
$flash = $_SESSION['mng_flash'] ?? null;
unset($_SESSION['mng_flash']);

$hospital = HospitalAdmin::hospital($pdo, $hospitalId);
if (!$hospital) {
    http_response_code(404);
    exit(e(t('admin.err.notfound')));
}

// After an error, show what they typed; otherwise what is saved
$val      = fn(string $f, ?string $saved): string => $posted ? (string)($posted[$f] ?? '') : (string)$saved;
$nhis     = $posted ? !empty($posted['accepts_nhis']) : (bool)$hospital['accepts_nhis'];
$langs    = $posted ? (array)($posted['languages'] ?? []) : $hospital['lang_list'];
$services = $posted ? (array)($posted['services'] ?? []) : $hospital['services'];
$err      = fn(string $f): string => isset($errors[$f]) ? t($errors[$f]) : '';
$bad      = fn(string $f): string => isset($errors[$f]) ? 'aria-invalid="true"' : '';

$langNames = ['en' => 'English', 'tw' => 'Twi', 'gaa' => 'Ga', 'ee' => 'Ewe'];   // shown in their own name

$tab       = 'details';
$pageTitle = t('mng.tab_details');
$bodyClass = 'page-manage';
require __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="/bedlink/assets/css/manage.css">

<main class="container mng-page">
    <?php require __DIR__ . '/tabs.php'; ?>

    <?php if ($flash): ?>
        <p class="banner banner--ok" role="status"><?= e(t($flash)) ?></p>
    <?php endif; ?>
    <?php if ($errors): ?>
        <p class="banner banner--danger" role="alert"><?= e(t('reg.err.fix')) ?></p>
    <?php endif; ?>

    <!-- Locked facts: changed only by a system admin -->
    <section class="card mng-card" aria-labelledby="mng-locked-title">
        <h2 id="mng-locked-title"><?= e(t('mng.locked_title')) ?></h2>
        <p class="mng-hint"><?= e(t('mng.locked_hint')) ?></p>
        <dl class="mng-facts">
            <div><dt><?= e(t('mng.town')) ?></dt><dd><?= e($hospital['town'] . ', ' . $hospital['region_name']) ?></dd></div>
            <div><dt><?= e(t('mng.level')) ?></dt><dd><?= e(t('mng.level.' . $hospital['level'])) ?></dd></div>
            <div><dt><?= e(t('mng.ownership')) ?></dt><dd><?= e(t('mng.own.' . $hospital['ownership'])) ?></dd></div>
        </dl>
    </section>

    <form method="post" action="/bedlink/manage/" class="card mng-card mng-form" novalidate>
        <?= csrfField() ?>
        <h2><?= e(t('mng.contact_title')) ?></h2>

        <label for="phone"><?= e(t('mng.phone')) ?></label>
        <input id="phone" name="phone" type="tel" maxlength="20" required placeholder="030 200 0001"
               value="<?= e($val('phone', $hospital['phone'])) ?>" aria-describedby="err-phone" <?= $bad('phone') ?>>
        <p class="mng-error" id="err-phone"><?= e($err('phone')) ?></p>

        <label for="address"><?= e(t('mng.address')) ?></label>
        <input id="address" name="address" type="text" maxlength="200"
               value="<?= e($val('address', $hospital['address'])) ?>" aria-describedby="err-address" <?= $bad('address') ?>>
        <p class="mng-error" id="err-address"><?= e($err('address')) ?></p>

        <h2 class="mng-subtitle"><?= e(t('mng.payment_title')) ?></h2>
        <label class="mng-check">
            <input type="checkbox" name="accepts_nhis" value="1" <?= $nhis ? 'checked' : '' ?>>
            <span><?= e(t('mng.nhis')) ?></span>
        </label>

        <label for="insurers"><?= e(t('mng.insurers')) ?></label>
        <input id="insurers" name="insurers" type="text" maxlength="200" placeholder="<?= e(t('mng.insurers_ph')) ?>"
               value="<?= e($val('insurers', $hospital['insurers'])) ?>" aria-describedby="err-insurers" <?= $bad('insurers') ?>>
        <p class="mng-error" id="err-insurers"><?= e($err('insurers')) ?></p>

        <fieldset class="mng-group" aria-describedby="err-languages">
            <legend><?= e(t('mng.languages')) ?></legend>
            <div class="mng-chips">
                <?php foreach (HospitalAdmin::LANGUAGES as $code): ?>
                    <label class="mng-chip">
                        <input type="checkbox" name="languages[]" value="<?= e($code) ?>" <?= in_array($code, $langs, true) ? 'checked' : '' ?>>
                        <span><?= e($langNames[$code]) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
            <p class="mng-error" id="err-languages"><?= e($err('languages')) ?></p>
        </fieldset>

        <fieldset class="mng-group">
            <legend><?= e(t('mng.services')) ?></legend>
            <p class="mng-hint"><?= e(t('mng.services_hint')) ?></p>
            <div class="mng-chips">
                <?php foreach (HospitalAdmin::SERVICES as $svc): ?>
                    <label class="mng-chip">
                        <input type="checkbox" name="services[]" value="<?= e($svc) ?>" <?= in_array($svc, $services, true) ? 'checked' : '' ?>>
                        <span><?= e(t('svc.' . $svc)) ?></span>
                    </label>
                <?php endforeach; ?>
            </div>
        </fieldset>

        <button type="submit" class="btn btn--primary"><?= e(t('mng.save_details')) ?></button>
    </form>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
