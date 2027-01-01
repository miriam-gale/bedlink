<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';

requireRole(['blood_bank', 'ward_nurse', 'doctor', 'ambulance_crew', 'coordinator', 'nbs_officer', 'hospital_admin']);

$role = $_SESSION['role'] ?? '';
$canEdit = ($role === 'blood_bank');
$sessionHospitalId = (int)($_SESSION['hospital_id'] ?? 0);

$pageTitle = function_exists('t') ? t('blood.title') : 'Blood Bank Stock';
if ($pageTitle === 'blood.title') {
    $pageTitle = 'Blood Bank Stock';
}
$bodyClass = 'page-bloodbank';

require __DIR__ . '/../includes/header.php';
?>

<link rel="stylesheet" href="/bedlink/assets/css/bloodbank.css">

<main
    class="bb-page"
    id="bb-page"
    data-api="/bedlink/api/blood.php"
    data-can-edit="<?= $canEdit ? '1' : '0' ?>"
    data-hospital-id="<?= $sessionHospitalId ?>"
>
    <header class="bb-head">
        <div>
            <p class="bb-eyebrow"><?= e(t('blood.eyebrow')) ?></p>
            <h1 class="bb-title"><?= e($pageTitle) ?></h1>
        </div>
        <div class="bb-actions">
            <?php if (!$canEdit): ?>
                <div class="bb-field bb-field--compact">
                    <label for="bb-hospital-id"><?= e(t('blood.hospital_id')) ?></label>
                    <input
                        type="number"
                        id="bb-hospital-id"
                        class="bb-input"
                        min="1"
                        value="<?= $sessionHospitalId > 0 ? $sessionHospitalId : '' ?>"
                        placeholder="<?= e(t('blood.hospital_id_ph')) ?>"
                    >
                </div>
            <?php endif; ?>
            <span id="bb-updated" class="bb-note bb-note--inline"></span>
            <button type="button" id="bb-refresh-btn" class="bb-btn"><?= e(t('blood.refresh')) ?></button>
        </div>
    </header>

    <section class="bb-summary" aria-label="<?= e(t('blood.summary_label')) ?>">
        <div class="bb-stat">
            <span class="bb-stat__value" id="bb-total-units">0</span>
            <span class="bb-stat__label"><?= e(t('blood.total_units')) ?></span>
        </div>
        <div class="bb-stat">
            <span class="bb-stat__value" id="bb-alert-groups">0</span>
            <span class="bb-stat__label"><?= e(t('blood.alert_groups')) ?></span>
        </div>
        <div class="bb-stat">
            <span class="bb-stat__value" id="bb-o-units">0</span>
            <span class="bb-stat__label"><?= e(t('blood.o_units')) ?></span>
        </div>
    </section>

    <section class="bb-grid" id="bb-grid" aria-live="polite"></section>

    <?php if ($canEdit): ?>
    <section class="bb-set-panel" aria-labelledby="bb-set-heading">
        <h2 class="bb-set-panel__title" id="bb-set-heading"><?= e(t('blood.set_title')) ?></h2>
        <form class="bb-set-form" id="bb-set-form">
            <div class="bb-field">
                <label for="bb-set-group"><?= e(t('blood.type')) ?></label>
                <select id="bb-set-group" class="bb-select">
                    <option value="A+">A+</option>
                    <option value="A-">A-</option>
                    <option value="B+">B+</option>
                    <option value="B-">B-</option>
                    <option value="AB+">AB+</option>
                    <option value="AB-">AB-</option>
                    <option value="O+">O+</option>
                    <option value="O-">O-</option>
                </select>
            </div>

            <div class="bb-field">
                <label for="bb-set-units"><?= e(t('blood.units_range')) ?></label>
                <input type="number" id="bb-set-units" class="bb-input" min="0" max="999" value="0" required>
            </div>

            <button type="submit" id="bb-set-submit" class="bb-btn bb-btn--primary"><?= e(t('blood.update')) ?></button>
        </form>
        <p class="bb-note" id="bb-status-msg" role="status"></p>
    </section>
    <?php else: ?>
        <p class="bb-note" id="bb-status-msg" role="status"></p>
    <?php endif; ?>
    <?php require __DIR__ . '/../includes/blood-requests.php'; // Ask NBS for blood (Mimi, part 6B) ?>
</main>

<script src="/bedlink/assets/js/bloodbank.js" defer></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>