<?php
// manage/wards.php (Mimi): Manage hospital > Wards & beds. Every ward with live bed counts, and "Add a ward".
// Hospital admins only. The checks and saving live in classes/HospitalAdmin.php.
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/HospitalAdmin.php';

requireRole(['hospital_admin']);
$hospitalId = (int)($_SESSION['hospital_id'] ?? 0);

$errors = [];
$posted = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $result = HospitalAdmin::addWard($pdo, $hospitalId, $_POST);
    if ($result['ok']) {
        $_SESSION['mng_flash'] = $result['key'];
        header('Location: /bedlink/manage/ward.php?id=' . (int)$result['ward_id']);   // straight on to add its beds
        exit;
    }
    $errors = $result['errors'];
    $posted = $_POST;
}
$flash = $_SESSION['mng_flash'] ?? null;
unset($_SESSION['mng_flash']);

$hospital  = HospitalAdmin::hospital($pdo, $hospitalId);
$wards     = HospitalAdmin::wards($pdo, $hospitalId);
$wardTypes = HospitalAdmin::wardTypes($pdo);

$err = fn(string $f): string => isset($errors[$f]) ? t($errors[$f]) : '';
$bad = fn(string $f): string => isset($errors[$f]) ? 'aria-invalid="true"' : '';

$tab       = 'wards';
$pageTitle = t('mng.tab_wards');
$bodyClass = 'page-manage';
require __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="/bedlink/assets/css/manage.css">

<main class="container mng-page">
    <?php require __DIR__ . '/tabs.php'; ?>

    <?php if ($flash): ?>
        <p class="banner banner--ok" role="status"><?= e(t($flash)) ?></p>
    <?php endif; ?>

    <section aria-labelledby="mng-wards-title">
        <h2 id="mng-wards-title" class="mng-section-title"><?= e(t('mng.wards_title', ['n' => count($wards)])) ?></h2>

        <?php if (!$wards): ?>
            <p class="card mng-card"><?= e(t('mng.no_wards')) ?></p>
        <?php endif; ?>

        <ul class="mng-ward-list">
            <?php foreach ($wards as $w): ?>
                <li class="card mng-ward <?= (int)$w['is_active'] ? '' : 'is-off' ?>">
                    <div class="mng-ward__top">
                        <div>
                            <h3><?= e($w['name']) ?></h3>
                            <?php
                            // Show the ward type only when the name doesn't already say it ("Emergency" / Emergency)
                            $type = t('mng.ward_type.' . $w['type_code']);
                            $sub  = array_filter([strcasecmp($type, $w['name']) !== 0 ? $type : '', (string)$w['phone']]);
                            ?>
                            <?php if ($sub): ?><p class="mng-hint"><?= e(implode(' · ', $sub)) ?></p><?php endif; ?>
                        </div>
                        <?php if (!(int)$w['is_active']): ?>
                            <span class="mng-badge mng-badge--off"><?= e(t('mng.ward_is_off')) ?></span>
                        <?php endif; ?>
                    </div>

                    <ul class="mng-counts" aria-label="<?= e(t('mng.counts_label')) ?>">
                        <li><strong><?= (int)$w['beds'] ?></strong> <?= e(t('mng.beds_total')) ?></li>
                        <li class="bb-free"><span class="mng-dot"></span><strong><?= (int)$w['free'] ?></strong> <?= e(t('bed.free')) ?></li>
                        <li class="bb-occupied"><span class="mng-dot"></span><strong><?= (int)$w['occupied'] ?></strong> <?= e(t('bed.occupied')) ?></li>
                        <li class="bb-cleaning"><span class="mng-dot"></span><strong><?= (int)$w['cleaning'] ?></strong> <?= e(t('bed.cleaning')) ?></li>
                        <li class="bb-held"><span class="mng-dot"></span><strong><?= (int)$w['held'] ?></strong> <?= e(t('bed.held')) ?></li>
                    </ul>

                    <a class="btn mng-ward__link" href="/bedlink/manage/ward.php?id=<?= (int)$w['ward_id'] ?>">
                        <?= e(t('mng.manage_ward')) ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>

    <!-- Add a ward -->
    <form method="post" action="/bedlink/manage/wards.php" class="card mng-card mng-form" id="add-ward" novalidate>
        <?= csrfField() ?>
        <h2><?= e(t('mng.add_ward')) ?></h2>

        <label for="ward_type_id"><?= e(t('mng.ward_type')) ?></label>
        <select id="ward_type_id" name="ward_type_id" aria-describedby="err-ward_type_id" <?= $bad('ward_type_id') ?>>
            <?php foreach ($wardTypes as $wt): ?>
                <option value="<?= (int)$wt['ward_type_id'] ?>" <?= (string)($posted['ward_type_id'] ?? '') === (string)$wt['ward_type_id'] ? 'selected' : '' ?>>
                    <?= e(t('mng.ward_type.' . $wt['code'])) ?>
                </option>
            <?php endforeach; ?>
        </select>
        <p class="mng-error" id="err-ward_type_id"><?= e($err('ward_type_id')) ?></p>

        <label for="name"><?= e(t('mng.ward_name')) ?></label>
        <input id="name" name="name" type="text" maxlength="60" required placeholder="<?= e(t('mng.ward_name_ph')) ?>"
               value="<?= e((string)($posted['name'] ?? '')) ?>" aria-describedby="err-name" <?= $bad('name') ?>>
        <p class="mng-error" id="err-name"><?= e($err('name')) ?></p>

        <label for="ward_phone"><?= e(t('mng.ward_phone')) ?></label>
        <input id="ward_phone" name="ward_phone" type="tel" maxlength="20" placeholder="030 200 0001"
               value="<?= e((string)($posted['ward_phone'] ?? '')) ?>" aria-describedby="err-ward_phone" <?= $bad('ward_phone') ?>>
        <p class="mng-error" id="err-ward_phone"><?= e($err('ward_phone')) ?></p>

        <button type="submit" class="btn btn--primary"><?= e(t('mng.add_ward_btn')) ?></button>
    </form>
</main>

<?php require __DIR__ . '/../includes/footer.php'; ?>
