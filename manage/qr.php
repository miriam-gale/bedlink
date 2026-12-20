<?php
// manage/qr.php?ward=… (Mimi): a printable sheet of QR stickers, one per bed in the ward.
// Scanning a sticker with a phone opens the Bed Board with that ward and bed already chosen.
// The QR pictures are drawn in the browser by assets/js/qr-sheet.js (library: assets/js/vendor/qrcode.js).
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/User.php';
require_once __DIR__ . '/../classes/HospitalAdmin.php';

requireRole(['hospital_admin']);
$hospitalId = (int)($_SESSION['hospital_id'] ?? 0);
$wardId     = (int)($_GET['ward'] ?? 0);

$ward = HospitalAdmin::ward($pdo, $hospitalId, $wardId);
if (!$ward) {
    header('Location: /bedlink/manage/wards.php');
    exit;
}
$hospital = HospitalAdmin::hospital($pdo, $hospitalId);
$beds     = array_values(array_filter(HospitalAdmin::beds($pdo, $hospitalId, $wardId),
                                      fn($b) => (int)$b['is_active'] === 1));

// The full address the QR points to. It uses the address you opened this page with,
// so print the stickers again after BedLink moves to its real web address.
$base = (IS_HTTPS ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost') . '/bedlink/staff/bedboard.php';

$pageTitle = t('mng.qr_title') . ' - ' . $ward['name'];
$bodyClass = 'page-manage page-qr';
require __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="/bedlink/assets/css/manage.css">

<main class="container mng-page">
    <div class="qr-toolbar">
        <p class="mng-back"><a href="/bedlink/manage/ward.php?id=<?= $wardId ?>">← <?= e($ward['name']) ?></a></p>
        <h1><?= e(t('mng.qr_title')) ?>: <?= e($ward['name']) ?></h1>
        <p class="mng-hint"><?= e(t('mng.qr_hint')) ?></p>
        <button type="button" class="btn btn--primary" id="qr-print"><?= e(t('mng.qr_print_btn')) ?></button>
    </div>

    <ul class="qr-sheet">
        <?php foreach ($beds as $b): ?>
            <li class="qr-sticker">
                <div class="qr-code" data-qr="<?= e($base . '?ward=' . $wardId . '&qr=' . $b['qr_code']) ?>"
                     role="img" aria-label="<?= e(t('mng.qr_for', ['bed' => $b['label']])) ?>"></div>
                <p class="qr-bed"><?= e($b['label']) ?></p>
                <p class="qr-where"><?= e($ward['name']) ?> · <?= e($hospital['name']) ?></p>
                <p class="qr-code-text"><?= e(substr($b['qr_code'], -6)) ?></p>
            </li>
        <?php endforeach; ?>
    </ul>
</main>

<script src="/bedlink/assets/js/vendor/qrcode.js" defer></script>
<script src="/bedlink/assets/js/qr-sheet.js" defer></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
