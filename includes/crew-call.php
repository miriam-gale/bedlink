<?php
// includes/crew-call.php (Mimi): the "New call" card a dispatcher sends to an ambulance crew.
// Put it at the top of a crew page with:  <?php require __DIR__ . '/../includes/crew-call.php'; ? >
// Only ambulance crews and community drivers see it. crew-call.js fills the card from api/calls.php and, while the page is open,
// shares the crew's location every minute so the dispatcher can see them as "free".
if (!in_array($_SESSION['role'] ?? '', ['ambulance_crew', 'community_driver'], true)) return;
?>
<link rel="stylesheet" href="/bedlink/assets/css/crew-call.css">
<section class="crew-call" id="crew-call" hidden aria-live="assertive"
         data-api="/bedlink/api/calls.php" data-location-api="/bedlink/api/location.php"></section>
<script src="/bedlink/assets/js/crew-call.js" defer></script>
