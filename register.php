<?php
// register.php (Mimi) — sign up (FR-01). Checks live in User::register(); assets/js/register.js checks in the browser first.
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/i18n.php';
require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/classes/User.php';

if (!empty($_SESSION['user_id'])) {                                // already logged in
    header('Location: ' . homeFor($_SESSION['role'] ?? ''));
    exit;
}

// 1. The form was sent: check it, save it, then reload with GET (Post/Redirect/Get, so a refresh can't sign up twice)
$errors = [];
$old    = ['full_name' => '', 'email' => '', 'phone' => '', 'role' => 'registered_user', 'hospital_id' => ''];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $result = User::register($pdo, $_POST);
    if ($result['ok']) {
        $_SESSION['flash'] = $result['key'];
        header('Location: /bedlink/register.php?done=1');
        exit;
    }
    $errors = $result['errors'];
    foreach ($old as $field => $_) {                               // keep what they typed (never the passwords)
        $old[$field] = trim((string)($_POST[$field] ?? ''));
    }
}

// 2. Message after a successful sign-up, shown once
$done = null;
if (!empty($_GET['done']) && !empty($_SESSION['flash']) && str_starts_with((string)$_SESSION['flash'], 'reg.ok.')) {
    $done = $_SESSION['flash'];
    unset($_SESSION['flash']);
}

// 3. Approved hospitals for the "Your hospital" list (ward nurses and doctors only)
$hospitals = $pdo->query('SELECT hospital_id, name, town FROM hospitals
                          WHERE is_approved = 1 AND is_active = 1 ORDER BY name')->fetchAll();

$minLen = max(8, (int)setting('min_password_length', 8));

// Small helper: the error text for one field, or '' if that field is fine
$err = fn(string $field): string => isset($errors[$field]) ? t($errors[$field], ['min' => $minLen]) : '';

// Marks a box as wrong (for the red border and for screen readers)
$bad = fn(string $field): string => isset($errors[$field]) ? 'aria-invalid="true"' : '';

$pageTitle = t('reg.title');
$bodyClass = 'login-page register-page';
require __DIR__ . '/includes/header.php';
?>

<main class="container">
    <div class="card login-card">
        <h1><?= e(t('reg.title')) ?></h1>

        <?php if ($done): ?>
            <p class="banner banner--ok" role="status"><?= e(t($done)) ?></p>
            <p class="login-register"><a href="/bedlink/login.php"><?= e(t('reg.go_login')) ?></a></p>
        <?php else: ?>

            <p class="reg-intro"><?= e(t('reg.intro')) ?></p>

            <?php if ($errors): ?>
                <p class="banner banner--danger" role="alert"><?= e(t('reg.err.fix')) ?></p>
            <?php endif; ?>

            <form method="post" action="/bedlink/register.php" class="login-form" id="reg-form"
                  data-min="<?= $minLen ?>" novalidate>
                <?= csrfField() ?>

                <label for="full_name"><?= e(t('reg.name')) ?></label>
                <input id="full_name" name="full_name" type="text" value="<?= e($old['full_name']) ?>"
                                              required maxlength="100" autocomplete="name" aria-describedby="err-full_name" <?= $bad('full_name') ?>>
                <p class="reg-error" id="err-full_name" aria-live="polite"><?= e($err('full_name')) ?></p>

                <label for="email"><?= e(t('login.email')) ?></label>
                <input id="email" name="email" type="email" value="<?= e($old['email']) ?>"
                                              required maxlength="120" autocomplete="email" aria-describedby="err-email" <?= $bad('email') ?>>
                <p class="reg-error" id="err-email" aria-live="polite"><?= e($err('email')) ?></p>

                <label for="phone"><?= e(t('reg.phone')) ?></label>
                <input id="phone" name="phone" type="tel" value="<?= e($old['phone']) ?>" placeholder="024 123 4567"
                                              required maxlength="20" autocomplete="tel" aria-describedby="err-phone" <?= $bad('phone') ?>>
                <p class="reg-error" id="err-phone" aria-live="polite"><?= e($err('phone')) ?></p>

                <label for="role"><?= e(t('reg.role')) ?></label>
                                <select id="role" name="role" aria-describedby="reg-role-hint err-role" <?= $bad('role') ?>>
                    <?php foreach (User::SELF_ROLES as $r): ?>
                        <option value="<?= e($r) ?>" <?= $old['role'] === $r ? 'selected' : '' ?>><?= e(t('role.' . $r)) ?></option>
                    <?php endforeach; ?>
                </select>
                <p class="reg-hint" id="reg-role-hint"><?= e(t('reg.role_hint')) ?></p>
                <p class="reg-error" id="err-role" aria-live="polite"><?= e($err('role')) ?></p>

                <div id="reg-hospital-box" <?= in_array($old['role'], ['ward_nurse', 'doctor'], true) ? '' : 'hidden' ?>>
                    <label for="hospital_id"><?= e(t('reg.hospital')) ?></label>
                                        <select id="hospital_id" name="hospital_id" aria-describedby="err-hospital_id" <?= $bad('hospital_id') ?>>
                        <option value=""><?= e(t('reg.hospital_pick')) ?></option>
                        <?php foreach ($hospitals as $h): ?>
                            <option value="<?= (int)$h['hospital_id'] ?>" <?= (string)$h['hospital_id'] === $old['hospital_id'] ? 'selected' : '' ?>>
                                <?= e($h['name'] . ' — ' . $h['town']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <p class="reg-error" id="err-hospital_id" aria-live="polite"><?= e($err('hospital_id')) ?></p>
                </div>

                <label for="password"><?= e(t('login.password')) ?></label>
                <input id="password" name="password" type="password" required minlength="<?= $minLen ?>" maxlength="72"
                                              autocomplete="new-password" aria-describedby="reg-pass-hint err-password" <?= $bad('password') ?>>
                <p class="reg-hint" id="reg-pass-hint"><?= e(t('reg.pass_hint', ['min' => $minLen])) ?></p>
                <p class="reg-error" id="err-password" aria-live="polite"><?= e($err('password')) ?></p>

                <label for="password2"><?= e(t('reg.password2')) ?></label>
                <input id="password2" name="password2" type="password" required maxlength="72"
                                              autocomplete="new-password" aria-describedby="err-password2" <?= $bad('password2') ?>>
                <p class="reg-error" id="err-password2" aria-live="polite"><?= e($err('password2')) ?></p>

                <button type="submit" class="btn btn--primary btn-big"><?= e(t('reg.submit')) ?></button>
            </form>

            <p class="login-register"><a href="/bedlink/login.php"><?= e(t('reg.have_account')) ?></a></p>
        <?php endif; ?>
    </div>
</main>

<script src="/bedlink/assets/js/register.js" defer></script>
<?php require __DIR__ . '/includes/footer.php'; ?>