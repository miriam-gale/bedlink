<?php
// api/incoming.php (James)
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/geo.php';
require_once __DIR__ . '/../includes/expiry.php';
require_once __DIR__ . '/../includes/i18n.php';     // community-driver lines are written in the nurse's language

requireRole(['ward_nurse', 'doctor']);
runExpiry($pdo);

$st = $pdo->prepare("
    SELECT t.transfer_id, t.stage, t.created_at, u.unit_name AS unit, b.label AS bed_label,
           t.type, t.observations, u.full_name AS from_name, u.phone AS from_phone,
           TIMESTAMPDIFF(SECOND, t.created_at, NOW()) AS age_s,
           h.latitude AS hlat, h.longitude AS hlng,
           ho.handover_id, ho.triage, ho.vitals, ho.treatment_given AS treatment, ho.details,
           ho.seen_at, ho.ready_at, ho.alarm_at, cu.full_name AS claimed_by_name,
           (SELECT l.latitude FROM ambulance_locations l WHERE l.transfer_id = t.transfer_id ORDER BY l.location_id DESC LIMIT 1) AS lat,
           (SELECT l.longitude FROM ambulance_locations l WHERE l.transfer_id = t.transfer_id ORDER BY l.location_id DESC LIMIT 1) AS lng
    FROM transfers t
    JOIN users u ON u.user_id = t.from_user_id
    JOIN beds b ON b.bed_id = t.bed_id
    JOIN hospitals h ON h.hospital_id = t.to_hospital_id
    LEFT JOIN handovers ho ON ho.transfer_id = t.transfer_id
    LEFT JOIN users cu ON cu.user_id = ho.claimed_by
    WHERE t.to_hospital_id = ? AND t.stage IN ('pending', 'accepted', 'in_transit')
    ORDER BY t.created_at
");
$st->execute([$_SESSION['hospital_id']]);

$out = [];
foreach ($st->fetchAll() as $r) {
    // A community driver (taxi, okada) instead of an ambulance: say so, and show what they saw, in plain words
    $isRide = $r['type'] === 'community_ride';
    if ($isRide) {
        $seen = json_decode($r['observations'] ?? '[]', true) ?: [];
        $r['unit']      = t('drv.unit', ['name' => $r['from_name'], 'phone' => $r['from_phone']]);
        $r['details']   = $seen ? implode(', ', array_map(fn($c) => t('seen.' . $c), $seen)) : t('drv.nothing_ticked');
        $r['treatment'] = t('drv.no_handover');
    }
    $km = $r['lat'] !== null ? distanceKm((float)$r['lat'], (float)$r['lng'], (float)$r['hlat'], (float)$r['hlng']) : null;
    $eta = $km !== null ? etaMinutes($km) : null;
    $out[] = [
        'transfer_id' => (int)$r['transfer_id'],
        'is_community_ride' => $isRide,
        'stage' => $r['stage'],
        'unit' => $r['unit'],
        'bed_label' => $r['bed_label'],
        'eta_min' => $eta,
        'distance_km' => $km !== null ? round($km, 1) : null,
        'seconds_to_reject' => $r['stage'] === 'pending' ? max(0, 120 - (int)$r['age_s']) : 0,
        'handover_id' => $r['handover_id'] ? (int)$r['handover_id'] : null,
        'triage' => $r['triage'],
        'vitals' => $r['vitals'] ? json_decode($r['vitals'], true) : null,
        'treatment' => $r['treatment'],
        'details' => $r['details'],
        'ticks' => [
            'sent' => (bool)$r['handover_id'],
            'seen' => (bool)$r['seen_at'],
            'team_ready' => (bool)$r['ready_at'],
        ],
        'claimed_by_name' => $r['claimed_by_name'],
        'alarm' => (bool)$r['alarm_at'],
        'five_min_away' => $eta !== null && $eta <= 5,
    ];
}

usort($out, fn($a, $b) => [$b['alarm'], $a['eta_min'] ?? 999] <=> [$a['alarm'], $b['eta_min'] ?? 999]);

respond(200, ['incoming' => $out]);