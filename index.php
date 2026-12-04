
<?php
// ============================================================
// BEDLINK PUBLIC HOMEPAGE
// ============================================================
// This page allows members of the public to search for nearby
// hospitals with available beds without requiring a login.
//
// Mimi's section: Public homepage and hospital search interface.
// ============================================================

// Load authentication/session utilities.
require_once __DIR__ . '/includes/auth.php';

// Load translation functions and language settings.
require_once __DIR__ . '/includes/i18n.php';

// Set the page title and body class for the shared header.
$pageTitle = t('pub.search.title');
$bodyClass = 'page-search homepage';

// Include the shared BedLink header.
require __DIR__ . '/includes/header.php';
?>

<!-- ==========================================================
     FONT AWESOME ICONS
     ==========================================================
     Font Awesome provides the icons used throughout this page.
     ========================================================== -->
<link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
>


<main class="home-main">

    <!-- ======================================================
         1. HERO SECTION
         ======================================================
         Introduces BedLink and explains the main purpose
         of the public homepage.
         ====================================================== -->
    <section class="home-hero">

        <div class="hero-content">

            <!-- Small brand label -->
            <span class="hero-tag">
                <span class="hero-tag-dot"></span>
                <?= e(t('pub.hero.tag')) ?>
            </span>

            <!-- Main homepage heading -->
            <h1>
    <?= e(t('pub.hero.title_a')) ?>
    <span class="hero-highlight"><?= e(t('pub.hero.title_free')) ?></span>
    <?= e(t('pub.hero.title_b')) ?>
</h1>

            <!-- GPS/location status from the search system -->
            <p id="gps-line" class="gps-line" aria-live="polite">
                <?= e(t('pub.search.gps_wait')) ?>
            </p>

            <!-- Key benefits of the BedLink platform -->
            <div class="hero-trust-points">

                <span>
                    <i class="fa-solid fa-shield-heart" aria-hidden="true"></i>
                    <?= e(t('pub.hero.point_live')) ?>
                </span>

                <span>
                    <i class="fa-solid fa-location-dot" aria-hidden="true"></i>
                    <?= e(t('pub.hero.point_near')) ?>
                </span>

                <span>
                    <i class="fa-solid fa-hospital" aria-hidden="true"></i>
                    <?= e(t('pub.hero.point_nhis')) ?>
                </span>

            </div>

        </div>


        <!-- Decorative hero element -->
        <!-- This element is purely visual and is hidden from screen readers -->
        <div class="hero-decoration" aria-hidden="true">

            <div class="hero-orbit hero-orbit-one"></div>
            <div class="hero-orbit hero-orbit-two"></div>

            <div class="hero-medical-icon">
                <i class="fa-solid fa-heart-pulse"></i>
            </div>

        </div>

    </section>


    <!-- ======================================================
         2. HOSPITAL SEARCH PANEL
         ======================================================
         Allows the user to filter hospitals by:
         - Type of care/ward
         - Available services
         - NHIS/government hospital preference
         ====================================================== -->
    <section class="home-search-panel">

        <!-- Existing search.js uses this form -->
        <form id="search-form">


            <!-- ------------------------------------------------
                 CARE TYPE / WARD SELECTION
                 ------------------------------------------------
                 The user can select the type of care required.
                 Emergency is selected by default.
                 ------------------------------------------------ -->
            <fieldset class="chips">

                <legend>
                    <?= e(t('pub.search.ward')) ?>
                </legend>

                <div class="care-chips">

                    <!-- Emergency care -->
                    <label class="care-chip selected-chip">

                        <input
                            type="radio"
                            name="ward"
                            value="emergency"
                            checked
                        >

                        <span>
                            <i class="fa-solid fa-bolt" aria-hidden="true"></i>
                            <?= e(t('ward.emergency')) ?>
                        </span>

                    </label>


                    <!-- Maternity care -->
                    <label class="care-chip">

                        <input
                            type="radio"
                            name="ward"
                            value="maternity"
                        >

                        <span>
                            <i class="fa-solid fa-person-pregnant" aria-hidden="true"></i>
                            <?= e(t('ward.maternity')) ?>
                        </span>

                    </label>


                    <!-- Children's care -->
                    <label class="care-chip">

                        <input
                            type="radio"
                            name="ward"
                            value="children"
                        >

                        <span>
                            <i class="fa-solid fa-child" aria-hidden="true"></i>
                            <?= e(t('ward.children')) ?>
                        </span>

                    </label>


                    <!-- General care -->
                    <label class="care-chip">

                        <input
                            type="radio"
                            name="ward"
                            value="general"
                        >

                        <span>
                            <i class="fa-solid fa-bed" aria-hidden="true"></i>
                            <?= e(t('ward.general')) ?>
                        </span>

                    </label>

                </div>

            </fieldset>


            <!-- ------------------------------------------------
                 LOCATION FALLBACK
                 ------------------------------------------------
                 This field is initially hidden.

                 It can be displayed if the browser cannot obtain
                 the user's location, allowing them to enter
                 their town manually.
                 ------------------------------------------------ -->
            <label id="town-box" class="town-box" hidden>

                <?= e(t('pub.search.town')) ?>

                <input
                    id="town"
                    list="towns"
                    autocomplete="off"
                    placeholder="<?= e(t('pub.search.town_ph')) ?>"
                >

                <!-- Suggested towns can be populated by JavaScript -->
                <datalist id="towns"></datalist>

            </label>


            <!-- ------------------------------------------------
                 SERVICE AND NHIS FILTERS
                 ------------------------------------------------ -->
            <div class="search-panel-controls">


                <!-- SERVICE FILTER -->
                <label class="service-control">

                    <span>
                        <?= e(t('pub.search.service')) ?>
                    </span>

                    <select name="service">

                        <!-- No specific service requirement -->
                        <option value="">
                            <?= e(t('pub.search.any')) ?>
                        </option>

                        <!-- Additional hospital services -->
                        <?php foreach (
                            [
                                'ct_scan',
                                'theatre',
                                'trauma_surgery',
                                'icu',
                                'obstetrics',
                                'blood_bank'
                            ] as $s
                        ): ?>

                            <option value="<?= e($s) ?>">
                                <?= e(t('svc.' . $s)) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </label>


                <!-- NHIS/GOVERNMENT HOSPITAL FILTER -->
                <label class="nhis-toggle">

                    <!-- Existing search functionality uses this checkbox -->
                    <input
                        type="checkbox"
                        name="nhis"
                        checked
                    >

                    <!-- CSS will style this into a toggle switch -->
                    <span class="toggle-slider"></span>

                    <!-- Toggle description -->
                    <span class="nhis-toggle-text">

                        <strong>
                            <?= e(t('pub.search.nhis')) ?>
                        </strong>

                        <small>
                            <?= e(t('pub.search.nhis_hint')) ?>
                        </small>

                    </span>

                </label>

            </div>

        </form>

    </section>


    <!-- ======================================================
         3. HOSPITAL SEARCH RESULTS
         ======================================================
         search.js will populate this section dynamically.

         IMPORTANT:
         The #results ID must remain unchanged because the
         existing JavaScript uses it to display results.
         ====================================================== -->
    <section class="home-results-section">


        <!-- Results section heading -->
        <div class="results-heading">

            <div>

                <h2>
                    <?= e(t('pub.results.title')) ?>
                </h2>

                <p>
                    <?= e(t('pub.results.sub')) ?>
                </p>

            </div>


                        <!-- Live indicator -->
            <div class="results-live-indicator">

                <span class="live-dot"></span>

                <span>
                    <?= e(t('pub.results.live')) ?>
                </span>

            </div>

        </div>


        <!-- JavaScript dynamically inserts hospital results here -->
        <div
            id="results"
            aria-live="polite"
        ></div>

    </section>


    <!-- ======================================================
         4. EMERGENCY HELP SECTION
         ======================================================
         Provides a quick way for users to contact emergency
         services if they need urgent assistance.
         ====================================================== -->
    <section class="home-emergency-section">


        <!-- Emergency message -->
        <div class="emergency-content">

            <span class="emergency-icon">

                <i
                    class="fa-solid fa-triangle-exclamation"
                    aria-hidden="true"
                ></i>

            </span>


            <div>

                <h2>
                    <?= e(t('pub.urgent.title')) ?>
                </h2>

                <p>
                    <?= e(t('pub.urgent.text')) ?>
                </p>

            </div>

        </div>


        <!-- Emergency phone link -->
        <a
            href="tel:112"
            class="emergency-button"
        >

            <i
                class="fa-solid fa-phone"
                aria-hidden="true"
            ></i>

            <?= e(t('pub.urgent.call')) ?>

        </a>

    </section>
        <!-- ======================================================
         5. GET HELP NOW (help.js)
         Hold the red button for 3 seconds to send your location.
         ====================================================== -->
    <section class="home-help-section">

        <button type="button" class="btn btn--danger help-hold" data-help-hold>
            <span class="help-hold__fill" aria-hidden="true"></span>
            <span class="help-hold__label"><?= e(t('help.button')) ?></span>
            <small class="help-hold__hint"><?= e(t('help.hold')) ?></small>
        </button>

        <p id="help-status" class="help-status" role="status" aria-live="polite"></p>

    </section>

</main>


<!-- ==========================================================
     5. SEARCH JAVASCRIPT
     ==========================================================
     Loads the existing JavaScript responsible for searching
     and displaying hospital results.
     ========================================================== -->
<script src="/bedlink/assets/js/search.js" defer></script>
<script src="/bedlink/assets/js/help.js" defer></script>

<!-- ==========================================================
     6. SHARED FOOTER
     ==========================================================
     Uses the existing BedLink footer.
     ========================================================== -->
<?php require __DIR__ . '/includes/footer.php'; ?>
