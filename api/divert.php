<?php
// api/divert.php (James)
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/Matcher.php';

requireRole(['ward_nurse', 'doctor', 'hospital_admin']);
checkCsrf();

$in = jsonInput();
$on = !empty($in['on']);
$hid = (int)$_SESSION['hospital_id']; // session, NEVER from the request
$reason = in_array($in['reason'] ?? '', ['full', 'no_staff', 'equipment_down', 'other'], true) ? $in['reason'] : 'other';
$hours = in_array((int)($in['hours'] ?? 0), [1, 2, 4], true) ? (int)$in['hours'] : null; // null = until turned off

$alerted = withRetry($pdo, function () use ($pdo, $on, $hid, $reason, $hours) {
    $pdo->beginTransaction();
    $pdo->prepare("UPDATE hospitals SET is_diverting = ?, divert_reason = ?, divert_until = IF(? IS NULL, NULL, NOW() + INTERVAL ? HOUR) WHERE hospital_id = ?")
        ->execute([$on ? 1 : 0, $on ? $reason : null, $hours, $hours ?? 0, $hid]);

    $n = 0;
    if ($on) {
        // The cascade: every crew already heading here gets an alert with the next best hospital
        $st = $pdo->prepare("SELECT t.transfer_id, t.from_user_id, wt.code AS ward, t.bed_id
                             FROM transfers t
                             JOIN beds b ON b.bed_id = t.bed_id
                             JOIN wards w ON w.ward_id = b.ward_id
                             JOIN ward_types wt ON wt.ward_type_id = w.ward_type_id
                             WHERE t.to_hospital_id = ? AND t.stage IN ('pending', 'accepted', 'in_transit') FOR UPDATE");
        $st->execute([$hid]);

        $pos = $pdo->prepare("SELECT latitude, longitude FROM ambulance_locations WHERE user_id = ? ORDER BY location_id DESC LIMIT 1");
        $here = $pdo->prepare("SELECT latitude, longitude FROM hospitals WHERE hospital_id = ?");
        $here->execute([$hid]);
        $h = $here->fetch();

        foreach ($st->fetchAll() as $t) {
            $pos->execute([$t['from_user_id']]);
            $p = $pos->fetch() ?: $h; // no GPS yet: search around this hospital
            $next = Matcher::best($pdo, [
                'lat' => (float)$p['latitude'],
                'lng' => (float)$p['longitude'],
                'ward' => $t['ward'],
                'radius' => 25,
                'exclude' => $hid,
            ])[0] ?? null;

            notify($pdo, 'user', (int)$t['from_user_id'], 'diverting', (int)$t['transfer_id'], [
                'next_best_hospital_id' => $next['hospital_id'] ?? null,
            ]);
            $n++;
        }
    }

    logAction($pdo, $on ? 'divert_on' : 'divert_off', 'hospitals', $hid, $on ? '0' : '1', $on ? '1' : '0');
    $pdo->commit();
    return $n;
});

respond(200, ['is_diverting' => $on, 'crews_alerted' => $alerted]);