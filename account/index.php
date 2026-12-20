<?php
// account/index.php (Mimi): "My account". Every logged-in person edits their OWN details here.
// Four small forms, one per card. Each form says which card it is in a hidden "section" field.
// The checks and saving live in classes/Account.php.
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/Account.php';

requireRole(Account::ROLES);
$userId   = (int)$_SESSION['user_id'];                // ALWAYS from the session, never from the form
$isPublic = ($_SESSION['role'] ?? '') === 'registered_user';

// 1. A form was sent: save it, then reload with GET (Post/Redirect/Get, so a refresh can't send it twice)
$errors  = [];
$section = '';
$posted  = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $section = (string)($_POST['section'] ?? '');
    $result = match ($section) {
        'details'  => Account::updateDetails($pdo, $userId, $_POST),
        'contacts' => Account::updateContacts($pdo, $userId, $_POST),
        'health'   => $isPublic ? Account::updateHealth($pdo, $userId, $_POST)
                                : ['ok' => false, 'errors' => ['form' => 'admin.err.denied']],
        'password' => Account::changePassword($pdo, $userId, $_POST),
        default    => ['ok' => false, 'errors' => ['form' => 'err.server']],
    };

    if (!empty($result['logout'])) {                  // too many wrong current passwords
        logoutUser();
        header('Location: /bedlink/login.php');
        exit;
    }
    if ($result['ok']) {
        $_SESSION['acc_flash'] = ['section' => $section, 'key' => $result['key']];
        header('Location: /bedlink/account/#' . $section);
        exit;
    }
    $errors = $result['errors'];
    $posted = $_POST;                                 // keep what they typed (never the passwords)
}

// 2. "Saved" message, shown once, inside the card that was saved (the page jumps to that card)
$flash = is_array($_SESSION['acc_flash'] ?? null) ? $_SESSION['acc_flash'] : null;
unset($_SESSION['acc_flash']);
$saved = function (string $card) use ($flash): string {
    if (!$flash || $flash['section'] !== $card) {
        return '';
    }
    return '<p class="banner banner--ok acc-saved" role="status">' . e(t($flash['key'])) . '</p>';
};

$me = Account::get($pdo, $userId);
if (!$me) {                                           // account was deleted while logged in
    logoutUser();
    header('Location: /bedlink/login.php');
    exit;
}

$minLen = max(8, (int)setting('min_password_length', 8));

// What to show in a box: what they just typed (after an error in THIS card), otherwise what is saved
$val = function (string $field, string $saved) use ($posted): string {
    return $posted && isset($posted[$field]) && !is_array($posted[$field]) ? (string)$posted[$field] : $saved;
};
$err = fn(string $field): string => isset($errors[$field]) ? t($errors[$field], ['min' => $minLen]) : '';
$bad = fn(string $field): string => isset($errors[$field]) ? 'aria-invalid="true"' : '';

// Contacts: always 3 rows (saved ones first, then empty ones)
$contacts = $me['contacts'];
if ($section === 'contacts' && $errors) {
    $contacts = [];
    for ($i = 0; $i < Account::MAX_CONTACTS; $i++) {
        $contacts[] = ['name' => (string)($posted['contact_name'][$i] ?? ''),
                       'phone' => (string)($posted['contact_phone'][$i] ?? '')];
    }
}
$contacts = array_pad($contacts, Account::MAX_CONTACTS, ['name' => '', 'phone' => '']);

$hasConsent = $me['health_consent_at'] !== null;
if ($section === 'health' && $errors) {
    $hasConsent = !empty($posted['health_consent']);
}

$pageTitle = t('acc.title');
$bodyClass = 'page-account';
require __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="/bedlink/assets/css/account.css">

<main class="container acc-page">
    <header class="acc-head">
        <h1><?= e(t('acc.title')) ?></h1>
        <p class="acc-sub">
            <?= e(t('role.' . $me['role'])) ?><?= $me['hospital_name'] ? ' · ' . e($me['hospital_name']) : '' ?>
        </p>
    </header>

    <?php if ((int)$me['must_change_password'] === 1): ?>
        <p class="banner banner--warn" role="alert"><?= e(t('acc.must_change')) ?></p>
    <?php endif; ?>
    <?php if (isset($errors['form'])): ?>
        <p class="banner banner--danger" role="alert"><?= e(t($errors['form'])) ?></p>
    <?php endif; ?>

    <!-- ===== 1. Your details ===== -->
    <section class="card acc-card" id="details" aria-labelledby="acc-details-title">
        <h2 id="acc-details-title"><?= e(t('acc.details')) ?></h2>
        <?= $saved('details') ?>
        <form method="post" action="/bedlink/account/" class="acc-form" novalidate>
            <?= csrfField() ?>
            <input type="hidden" name="section" value="details">

            <label for="full_name"><?= e(t('reg.name')) ?></label>
            <input id="full_name" name="full_name" type="text" maxlength="100" required autocomplete="name"
                   value="<?= e($section === 'details' ? $val('full_name', $me['full_name']) : $me['full_name']) ?>"
                   aria-describedby="err-full_name" <?= $bad('full_name') ?>>
            <p class="acc-error" id="err-full_name"><?= e($err('full_name')) ?></p>

            <label for="email"><?= e(t('login.email')) ?></label>
            <input id="email" name="email" type="email" maxlength="120" required autocomplete="email"
                   value="<?= e($section === 'details' ? $val('email', (string)$me['email']) : (string)$me['email']) ?>"
                   aria-describedby="err-email" <?= $bad('email') ?>>
            <p class="acc-error" id="err-email"><?= e($err('email')) ?></p>

            <label for="phone"><?= e(t('reg.phone')) ?></label>
            <input id="phone" name="phone" type="tel" maxlength="20" required autocomplete="tel" placeholder="024 123 4567"
                   value="<?= e($section === 'details' ? $val('phone', $me['phone']) : $me['phone']) ?>"
                   aria-describedby="err-phone" <?= $bad('phone') ?>>
            <p class="acc-error" id="err-phone"><?= e($err('phone')) ?></p>

            <button type="submit" class="btn btn--primary"><?= e(t('acc.save')) ?></button>
        </form>
    </section>

    <!-- ===== 2. Emergency contacts ===== -->
    <section class="card acc-card" id="contacts" aria-labelledby="acc-contacts-title">
        <h2 id="acc-contacts-title"><?= e(t('acc.contacts')) ?></h2>
        <?= $saved('contacts') ?>
        <p class="acc-hint"><?= e(t('acc.contacts_hint')) ?></p>
        <form method="post" action="/bedlink/account/" class="acc-form" novalidate>
            <?= csrfField() ?>
            <input type="hidden" name="section" value="contacts">

            <?php foreach ($contacts as $i => $c): ?>
                <fieldset class="acc-contact">
                    <legend><?= e(t('acc.contact_n', ['n' => $i + 1])) ?></legend>
                    <div class="acc-contact__row">
                        <div>
                            <label for="contact_name_<?= $i ?>"><?= e(t('acc.contact_name')) ?></label>
                            <input id="contact_name_<?= $i ?>" name="contact_name[]" type="text" maxlength="100"
                                   value="<?= e($c['name']) ?>" autocomplete="off"
                                   aria-describedby="err-contact_name_<?= $i ?>" <?= $bad("contact_name_$i") ?>>
                            <p class="acc-error" id="err-contact_name_<?= $i ?>"><?= e($err("contact_name_$i")) ?></p>
                        </div>
                        <div>
                            <label for="contact_phone_<?= $i ?>"><?= e(t('reg.phone')) ?></label>
                            <input id="contact_phone_<?= $i ?>" name="contact_phone[]" type="tel" maxlength="20"
                                   value="<?= e($c['phone']) ?>" placeholder="024 123 4567" autocomplete="off"
                                   aria-describedby="err-contact_phone_<?= $i ?>" <?= $bad("contact_phone_$i") ?>>
                            <p class="acc-error" id="err-contact_phone_<?= $i ?>"><?= e($err("contact_phone_$i")) ?></p>
                        </div>
                    </div>
                </fieldset>
            <?php endforeach; ?>
            <p class="acc-hint"><?= e(t('acc.contacts_empty')) ?></p>

            <button type="submit" class="btn btn--primary"><?= e(t('acc.save_contacts')) ?></button>
        </form>
    </section>

    <?php if ($isPublic): ?>
    <!-- ===== 3. Health information (public users only, optional) ===== -->
    <section class="card acc-card" id="health" aria-labelledby="acc-health-title">
        <h2 id="acc-health-title"><?= e(t('acc.health')) ?></h2>
        <?= $saved('health') ?>
        <p class="acc-hint"><?= e(t('acc.health_hint')) ?></p>
        <form method="post" action="/bedlink/account/" class="acc-form" novalidate>
            <?= csrfField() ?>
            <input type="hidden" name="section" value="health">

            <label class="acc-check">
                <input type="checkbox" name="health_consent" value="1" id="health_consent" <?= $hasConsent ? 'checked' : '' ?>>
                <span><?= e(t('acc.health_consent')) ?></span>
            </label>
            <p class="acc-error" id="err-health_consent" role="alert"><?= e($err('health_consent')) ?></p>

            <div class="acc-health-fields" id="acc-health-fields">
                <label for="blood_group"><?= e(t('acc.blood_group')) ?></label>
                <select id="blood_group" name="blood_group" aria-describedby="err-blood_group" <?= $bad('blood_group') ?>>
                    <option value=""><?= e(t('acc.blood_unknown')) ?></option>
                    <?php foreach (Account::BLOOD_GROUPS as $g): ?>
                        <option value="<?= e($g) ?>" <?= ($section === 'health' && $errors ? ($posted['blood_group'] ?? '') : $me['blood_group']) === $g ? 'selected' : '' ?>><?= e($g) ?></option>
                    <?php endforeach; ?>
                </select>
                <p class="acc-error" id="err-blood_group"><?= e($err('blood_group')) ?></p>

                <label for="conditions"><?= e(t('acc.conditions')) ?></label>
                <textarea id="conditions" name="conditions" maxlength="255" aria-describedby="acc-conditions-hint err-conditions"
                          <?= $bad('conditions') ?>><?= e($section === 'health' ? $val('conditions', (string)$me['conditions']) : (string)$me['conditions']) ?></textarea>
                <p class="acc-hint" id="acc-conditions-hint"><?= e(t('acc.conditions_hint')) ?></p>
                <p class="acc-error" id="err-conditions"><?= e($err('conditions')) ?></p>
            </div>

            <div class="acc-actions">
                <button type="submit" class="btn btn--primary"><?= e(t('acc.save_health')) ?></button>
                <?php if ($me['health_consent_at'] !== null): ?>
                    <button type="submit" class="btn" name="health_delete" value="1"><?= e(t('acc.health_delete')) ?></button>
                <?php endif; ?>
            </div>
        </form>
    </section>
    <?php endif; ?>

    <!-- ===== 4. Change password ===== -->
    <section class="card acc-card" id="password" aria-labelledby="acc-password-title">
        <h2 id="acc-password-title"><?= e(t('acc.password')) ?></h2>
        <?= $saved('password') ?>
        <form method="post" action="/bedlink/account/" class="acc-form" novalidate>
            <?= csrfField() ?>
            <input type="hidden" name="section" value="password">

            <label for="current_password"><?= e(t('acc.current_password')) ?></label>
            <input id="current_password" name="current_password" type="password" maxlength="72" required
                   autocomplete="current-password" aria-describedby="err-current_password" <?= $bad('current_password') ?>>
            <p class="acc-error" id="err-current_password"><?= e($err('current_password')) ?></p>

            <label for="new_password"><?= e(t('acc.new_password')) ?></label>
            <input id="new_password" name="new_password" type="password" minlength="<?= $minLen ?>" maxlength="72" required
                   autocomplete="new-password" aria-describedby="acc-pass-hint err-new_password" <?= $bad('new_password') ?>>
            <p class="acc-hint" id="acc-pass-hint"><?= e(t('reg.pass_hint', ['min' => $minLen])) ?></p>
            <p class="acc-error" id="err-new_password"><?= e($err('new_password')) ?></p>

            <label for="new_password2"><?= e(t('reg.password2')) ?></label>
            <input id="new_password2" name="new_password2" type="password" maxlength="72" required
                   autocomplete="new-password" aria-describedby="err-new_password2" <?= $bad('new_password2') ?>>
            <p class="acc-error" id="err-new_password2"><?= e($err('new_password2')) ?></p>

            <button type="submit" class="btn btn--primary"><?= e(t('acc.change_password')) ?></button>
        </form>
    </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
