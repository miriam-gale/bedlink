<?php
// dispatch/index.php (Mimi): the dispatcher's Calls page.
// Every Get help press and accident report in Ghana, oldest first, so nobody is forgotten.
// The list is drawn by assets/js/dispatch.js from api/dispatch.php and refreshes every 10 seconds.
// Part 4A: see calls and close them. Part 4B adds "Send a crew".
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
require_once __DIR__ . '/../classes/Dispatch.php';
requireRole(['dispatcher']);

$pageTitle = t('dsp.title');
$bodyClass = 'page-dispatch';
require __DIR__ . '/../includes/header.php';
?>
<link rel="stylesheet" href="/bedlink/assets/css/dispatch.css">

<main class="container dsp-page" id="dsp-page"
      data-api="/bedlink/api/dispatch.php"
      data-reasons="<?= e(implode(',', Dispatch::CLOSE_REASONS)) ?>">

    <header class="dsp-head">
        <div>
            <h1><?= e(t('dsp.title')) ?></h1>
            <p><?= e(t('dsp.subtitle')) ?></p>
        </div>
        <p class="dsp-live" id="dsp-live" role="status" aria-live="polite">
            <span class="dsp-live__dot" aria-hidden="true"></span>
            <span id="dsp-live-text"><?= e(t('dsp.loading')) ?></span>
        </p>
    </header>

    <section aria-labelledby="dsp-open-title">
        <h2 class="dsp-section-title" id="dsp-open-title"><?= e(t('dsp.waiting', ['n' => '…'])) ?></h2>
        <div class="dsp-empty card" id="dsp-empty" hidden>
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 6 9 17l-5-5"/></svg>
            <p><?= e(t('dsp.none')) ?></p>
        </div>
        <ol class="dsp-list" id="dsp-list"></ol>
    </section>

    <details class="dsp-closed card" id="dsp-closed">
        <summary id="dsp-closed-title"><?= e(t('dsp.closed_title', ['n' => 0])) ?></summary>
        <p class="dsp-closed__empty" id="dsp-closed-empty"><?= e(t('dsp.closed_none')) ?></p>
        <ul class="dsp-closed__list" id="dsp-closed-list"></ul>
    </details>

    <p class="dsp-note"><?= e(t('dsp.note_112')) ?></p>
</main>

<script src="/bedlink/assets/js/dispatch.js" defer></script>
<?php require __DIR__ . '/../includes/footer.php'; ?>
