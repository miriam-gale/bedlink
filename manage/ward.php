<?php
// manage/ward.php?id=… (Mimi): one ward. Rename it, switch it off/on, add beds, rename or remove beds,
// and open the printable QR sheet. Hospital admins only; the ward must belong to THEIR hospital.
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/HospitalAdmin.php';

requireRole(['hospital_admin']);
$hospitalId = (int)($_SESSION['hospital_id'] ?? 0);
$wardId     = (int)($_GET['id'] ?? 0);

$ward = HospitalAdmin::ward($pdo, $hospitalId, $wardId);
if (!$ward) {                                                  // no such ward, or another hospital's ward
    header('Location: /bedlink/manage/wards.php');
    exit;
}
$self = '/bedlink/manage/ward.php?id=' . $wardId;

// 1. A form was sent. Each form says what it does in a hidden "action" field.
$errors = [];
$posted = [];
$card   = '';                                                  // which card to jump back to
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $bedId  = (int)($_POST['bed_id'] ?? 0);
    $action = (string)($_POST['action'] ?? '');
    $result = match ($action) {
        'ward_save'   => HospitalAdmin::updateWard($pdo, $hospitalId, $wardId, $_POST),
        'ward_off'    => HospitalAdmin::setWardActive($pdo, $hospitalId, $wardId, false),
        'ward_on'     => HospitalAdmin::setWardActive($pdo, $hospitalId, $wardId, true),
        'beds_add'    => HospitalAdmin::addBeds($pdo, $hospitalId, $wardId, (int)($_POST['count'] ?? 0)),
        'bed_rename'  => HospitalAdmin::renameBed($pdo, $hospitalId, $bedId, (string)($_POST['label'] ?? '')),
        'bed_remove'  => HospitalAdmin::setBedActive($pdo, $hospitalId, $bedId, false),
        'bed_restore' => HospitalAdmin::setBedActive($pdo, $hospitalId, $bedId, true),
        default       => ['ok' => false, 'errors' => ['form' => 'err.server']],
    };
    $card = str_starts_with($action, 'ward_') ? 'ward' : ($action === 'beds_add' ? 'add-beds' : 'beds');
    if ($result['ok']) {
        $_SESSION['mng_flash'] = ['card' => $card, 'key' => $result['key'], 'n' => $result['n'] ?? 0];
        header('Location: ' . $self . '#' . $card);
        exit;
    }
    $errors = $result['errors'];
    $posted = $_POST;
    $ward   = HospitalAdmin::ward($pdo, $hospitalId, $wardId);   // re-read: nothing was saved
}
$flash = is_array($_SESSION['mng_flash'] ?? null) ? $_SESSION['mng_flash'] : null;
if (is_string($_SESSION['mng_flash'] ?? null)) {               // e.g. "Ward added" coming from wards.php
    $flash = ['card' => 'ward', 'key' => $_SESSION['mng_flash'], 'n' => 0];
}
unset($_SESSION['mng_flash']);

$hospital = HospitalAdmin::hospital($pdo, $hospitalId);
$beds     = HospitalAdmin::beds($pdo, $hospitalId, $wardId);
$active   = array_values(array_filter($beds, fn($b) => (int)$b['is_active'] === 1));
$removed  = array_values(array_filter($beds, fn($b) => (int)$b['is_active'] === 0));
$isOn     = (int)$ward['is_active'] === 1;

$err  = fn(string $f): string => isset($errors[$f]) ? t($errors[$f], ['max' => HospitalAdmin::MAX_NEW_BEDS]) : '';
$bad  = fn(string $f): string => isset($errors[$f]) ? 'aria-invalid="true"' : '';
// The "saved" or "not allowed" message, shown inside the card it belongs to
$note = function (string $c) use ($flash, $errors, $card): string {
    if ($flash && $flash['card'] === $c) {
        return '<p class="banner banner--ok" role="status">' . e(t($flash['key'], ['n' => $flash['n']])) . '</p>';
    }
    if (isset($errors['form']) && $card === $c) {
        return '<p class="banner banner--danger" role="alert">' . e(t($errors['form'])) . '</p>';
    }
    return '';
};

$tab       = 'wards';
$pageTitle = $ward['name'];
$bodyClass = 'page-manage';
require __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="/bedlink/assets/css/manage.css">

<main class="container mng-page">
    <?php require __DIR__ . '/tabs.php'; ?>

    <p class="mng-back"><a href="/bedlink/manage/wards.php">← <?= e(t('mng.back_wards')) ?></a></p>

    <!-- ===== Ward details ===== -->
    <section class="card mng-card" id="ward" aria-labelledby="mng-ward-title">
        <div class="mng-ward__top">
            <h2 id="mng-ward-title"><?= e($ward['name']) ?></h2>
            <?php if (!$isOn): ?>
                <span class="mng-badge mng-badge--off"><?= e(t('mng.ward_is_off')) ?></span>
            <?php endif; ?>
        </div>
        <?php $type = t('mng.ward_type.' . $ward['type_code']); ?>
        <?php if (strcasecmp($type, $ward['name']) !== 0): ?><p class="mng-hint"><?= e($type) ?></p><?php endif; ?>
        <?= $note('ward') ?>

        <form method="post" action="<?= e($self) ?>" class="mng-form" novalidate>
            <?= csrfField() ?>
            <input type="hidden" name="action" value="ward_save">

            <label for="name"><?= e(t('mng.ward_name')) ?></label>
            <input id="name" name="name" type="text" maxlength="60" required
                   value="<?= e($card === 'ward' && $posted ? (string)($posted['name'] ?? '') : $ward['name']) ?>"
                   aria-describedby="err-name" <?= $bad('name') ?>>
            <p class="mng-error" id="err-name"><?= e($err('name')) ?></p>

            <label for="ward_phone"><?= e(t('mng.ward_phone')) ?></label>
            <input id="ward_phone" name="ward_phone" type="tel" maxlength="20" placeholder="030 200 0001"
                   value="<?= e($card === 'ward' && $posted ? (string)($posted['ward_phone'] ?? '') : (string)$ward['phone']) ?>"
                   aria-describedby="err-ward_phone" <?= $bad('ward_phone') ?>>
            <p class="mng-error" id="err-ward_phone"><?= e($err('ward_phone')) ?></p>

            <button type="submit" class="btn btn--primary"><?= e(t('mng.save_ward')) ?></button>
        </form>

        <form method="post" action="<?= e($self) ?>" class="mng-switch">
            <?= csrfField() ?>
            <input type="hidden" name="action" value="<?= $isOn ? 'ward_off' : 'ward_on' ?>">
            <p class="mng-hint"><?= e(t($isOn ? 'mng.ward_off_hint' : 'mng.ward_on_hint')) ?></p>
            <button type="submit" class="btn"><?= e(t($isOn ? 'mng.ward_off_btn' : 'mng.ward_on_btn')) ?></button>
        </form>
    </section>

    <!-- ===== Add beds ===== -->
    <section class="card mng-card" id="add-beds" aria-labelledby="mng-add-title">
        <h2 id="mng-add-title"><?= e(t('mng.add_beds')) ?></h2>
        <p class="mng-hint"><?= e(t('mng.add_beds_hint')) ?></p>
        <?= $note('add-beds') ?>
        <form method="post" action="<?= e($self) ?>" class="mng-inline" novalidate>
            <?= csrfField() ?>
            <input type="hidden" name="action" value="beds_add">
            <label for="count"><?= e(t('mng.how_many')) ?></label>
            <input id="count" name="count" type="number" min="1" max="<?= HospitalAdmin::MAX_NEW_BEDS ?>" value="1"
                   aria-describedby="err-count" <?= $bad('count') ?>>
            <button type="submit" class="btn btn--primary"><?= e(t('mng.add_beds_btn')) ?></button>
        </form>
        <p class="mng-error" id="err-count"><?= e($err('count')) ?></p>
    </section>

    <!-- ===== Beds ===== -->
    <section class="card mng-card" id="beds" aria-labelledby="mng-beds-title">
        <div class="mng-ward__top">
            <h2 id="mng-beds-title"><?= e(t('mng.beds_title', ['n' => count($active)])) ?></h2>
            <?php if ($active): ?>
                <a class="btn" href="/bedlink/manage/qr.php?ward=<?= $wardId ?>"><?= e(t('mng.print_qr')) ?></a>
            <?php endif; ?>
        </div>
        <p class="mng-hint"><?= e(t('mng.beds_hint')) ?></p>
        <?= $note('beds') ?>

        <?php if (!$active): ?>
            <p><?= e(t('mng.no_beds')) ?></p>
        <?php endif; ?>

        <ul class="mng-beds">
            <?php foreach ($active as $b): $busy = in_array($b['status'], ['occupied', 'held'], true); ?>
                <li class="mng-bed">
                    <form method="post" action="<?= e($self) ?>" class="mng-bed__rename" novalidate>
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="bed_rename">
                        <input type="hidden" name="bed_id" value="<?= (int)$b['bed_id'] ?>">
                        <label class="sr-only" for="label_<?= (int)$b['bed_id'] ?>"><?= e(t('mng.bed_label')) ?></label>
                        <input id="label_<?= (int)$b['bed_id'] ?>" name="label" type="text" maxlength="20"
                               value="<?= e($b['label']) ?>" aria-describedby="err-label_<?= (int)$b['bed_id'] ?>"
                               <?= $bad('label_' . $b['bed_id']) ?>>
                        <button type="submit" class="btn mng-btn-small"><?= e(t('mng.rename')) ?></button>
                    </form>

                    <span class="mng-pill bb-<?= e($b['status']) ?>"><?= e(t('bed.' . $b['status'])) ?></span>

                    <form method="post" action="<?= e($self) ?>" class="mng-bed__remove">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="bed_remove">
                        <input type="hidden" name="bed_id" value="<?= (int)$b['bed_id'] ?>">
                        <button type="submit" class="btn mng-btn-small" <?= $busy ? 'disabled title="' . e(t('mng.cant_remove')) . '"' : '' ?>>
                            <?= e(t('mng.remove')) ?>
                        </button>
                    </form>
                    <p class="mng-error mng-bed__err" id="err-label_<?= (int)$b['bed_id'] ?>"><?= e($err('label_' . $b['bed_id'])) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>

        <?php if ($removed): ?>
            <details class="mng-removed">
                <summary><?= e(t('mng.removed_title', ['n' => count($removed)])) ?></summary>
                <p class="mng-hint"><?= e(t('mng.restore_hint')) ?></p>
                <ul class="mng-beds">
                    <?php foreach ($removed as $b): ?>
                        <li class="mng-bed is-removed">
                            <span class="mng-bed__name"><?= e($b['label']) ?></span>
                            <form method="post" action="<?= e($self) ?>">
                                <?= csrfField() ?>
                                <input type="hidden" name="action" value="bed_restore">
                                <input type="hidden" name="bed_id" value="<?= (int)$b['bed_id'] ?>">
                                <button type="submit" class="btn mng-btn-small"><?= e(t('mng.restore')) ?></button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </details>
        <?php endif; ?>
    </section>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
