<?php
if (php_sapi_name() !== 'cli') {
    http_response_code(403);
    exit('Run this from the command line only.');
}
// database/seed_scale.php (James)
require_once __DIR__ . '/../config/db.php';
$pdo->beginTransaction();
$h = $pdo->prepare("INSERT INTO hospitals (name, region_id, town, latitude, longitude, ownership, accepts_nhis, level, is_approved)
VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)");
$w = $pdo->prepare("INSERT INTO wards (hospital_id, ward_type_id, name)
VALUES (?, 1, 'Emergency')");
$b = $pdo->prepare("INSERT INTO beds (ward_id, label, qr_code, status, updated_at)
VALUES (?, ?, ?, ?, NOW() - INTERVAL ? MINUTE)");
$statuses = ['free', 'occupied', 'occupied', 'cleaning'];
for ($i = 1; $i <= 1000; $i++) {
    // Ghana is roughly 4.8°N–11°N and 3.2°W–1.1°E
    $lat = 4.8 + mt_rand() / mt_getrandmax() * 6.2;
    $lng = -3.2 + mt_rand() / mt_getrandmax() * 4.3;
    $h->execute(["Scale Test Hospital $i", mt_rand(1, 16), 'Test town', $lat, $lng,
        ['government', 'mission', 'private'][mt_rand(0, 2)],
        mt_rand(0, 1), 'district']);
    $hid = (int)$pdo->lastInsertId();
    $w->execute([$hid]);
    $wid = (int)$pdo->lastInsertId();
    for ($n = 1; $n <= 10; $n++) {
        $b->execute([$wid, "Bed $n", bin2hex(random_bytes(16)),
            $statuses[mt_rand(0, 3)], mt_rand(0, 300)]);
    }
}
$pdo->commit();
echo "Added 1,000 hospitals and 10,000 beds. Now time a search: it must answer in under 2 seconds.\n";
