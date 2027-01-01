<?php
// includes/blood-requests.php (Mimi): "Ask NBS for blood" on the blood bank page. Part 6B.
// Put it inside the blood bank page's <main> with:
//     <?php require __DIR__ . '/../includes/blood-requests.php'; ? >
// Only the hospital's own blood bank sees it. assets/js/blood-requests.js does the rest
// with api/blood-requests.php.
if (($_SESSION['role'] ?? '') !== 'blood_bank' || empty($_SESSION['hospital_id'])) return;
require_once __DIR__ . '/../classes/BloodRequest.php';
?>
<link rel="stylesheet" href="/bedlink/assets/css/blood-requests.css">
<section class="breq card" id="breq" aria-labelledby="breq-title" data-api="/bedlink/api/blood-requests.php">
    <h2 class="breq__title" id="breq-title"><?= e(t('breq.title')) ?></h2>
    <p class="breq__muted"><?= e(t('breq.subtitle')) ?></p>

    <form class="breq-form" id="breq-form" novalidate>
        <div class="breq-field">
            <label for="breq-type"><?= e(t('breq.type')) ?></label>
            <select id="breq-type" required>
                <?php foreach (BLOOD_TYPES as $bt): ?>
                    <option value="<?= e($bt) ?>"><?= e($bt) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="breq-field">
            <label for="breq-units"><?= e(t('breq.units', ['max' => BloodRequest::MAX_UNITS])) ?></label>
            <input type="number" id="breq-units" min="1" max="<?= BloodRequest::MAX_UNITS ?>" value="4" inputmode="numeric" required>
        </div>
        <fieldset class="breq-field breq-urgency">
            <legend><?= e(t('breq.urgency')) ?></legend>
            <label><input type="radio" name="breq-urgency" value="urgent"> <?= e(t('breq.urgent')) ?></label>
            <label><input type="radio" name="breq-urgency" value="routine" checked> <?= e(t('breq.routine')) ?></label>
        </fieldset>
        <div class="breq-field breq-field--wide">
            <label for="breq-note"><?= e(t('breq.note')) ?></label>
            <input type="text" id="breq-note" maxlength="200" placeholder="<?= e(t('breq.note_hint')) ?>">
        </div>
        <div class="breq-field breq-field--wide">
            <button type="submit" class="btn btn--primary" id="breq-submit"><?= e(t('breq.submit')) ?></button>
        </div>
    </form>

    <h3 class="breq__subtitle"><?= e(t('breq.yours')) ?></h3>
    <p class="breq__muted" id="breq-none"><?= e(t('breq.none')) ?></p>
    <ul class="breq-list" id="breq-list"></ul>
</section>
<script src="/bedlink/assets/js/blood-requests.js" defer></script>
