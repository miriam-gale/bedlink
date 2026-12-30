<?php
// classes/Coordinator.php (Mimi): the regional coordinator's board (coordinator/index.php).
// One region, every hospital in it: free beds per kind of ward, Divert, how fresh the bed
// information is, and ambulances on the way. Problems are listed first.
require_once __DIR__ . '/../includes/geo.php';

final class Coordinator
{
    // The kinds of ward shown on the board, in this order
    public const WARDS = ['emergency', 'maternity', 'icu', 'children', 'nicu'];

    // Bed information older than this is "stale" (the same 2 hours as the "uncertain" label in geo.php)
    public const STALE_AFTER_MIN = 120;

    // The alert types a coordinator gets (made by api/match.php and includes/expiry.php)
    public const ALERT_TYPES = ['unmatched', 'handover_unclaimed'];

    // All 16 regions, for the "View region" dropdown
    public static function regions(PDO $pdo): array
    {
        return array_map(fn($r) => ['id' => (int)$r['region_id'], 'name' => $r['name']],
                         $pdo->query("SELECT region_id, name FROM regions ORDER BY name")->fetchAll());
    }

    // The region a place is in, taken from the nearest hospital (used by api/match.php
    // to tell the RIGHT coordinator when no hospital is found). Null if there are no hospitals.
    public static function regionNear(PDO $pdo, float $lat, float $lng): ?int
    {
        $best = null; $bestKm = INF;
        foreach ($pdo->query("SELECT region_id, latitude, longitude FROM hospitals
                              WHERE latitude IS NOT NULL AND longitude IS NOT NULL AND is_active = 1") as $h) {
            $km = distanceKm($lat, $lng, (float)$h['latitude'], (float)$h['longitude']);
            if ($km < $bestKm) { $bestKm = $km; $best = (int)$h['region_id']; }
        }
        return $best;
    }

    // This coordinator's alerts: new ones first, then the latest seen ones
    public static function alerts(PDO $pdo, int $userId, int $limit = 30): array
    {
        $types = "'" . implode("','", self::ALERT_TYPES) . "'";       // our own constant: safe in SQL
        $st = $pdo->prepare(
            "SELECT n.notification_id, n.type, n.payload, n.transfer_id, n.seen_at,
                    TIMESTAMPDIFF(MINUTE, n.created_at, NOW()) AS age_min,
                    h.name AS hospital_name, h.phone AS hospital_phone,
                    c.full_name AS crew_name, c.phone AS crew_phone
             FROM notifications n
             LEFT JOIN transfers t ON t.transfer_id = n.transfer_id
             LEFT JOIN hospitals h ON h.hospital_id = t.to_hospital_id
             LEFT JOIN users c     ON c.user_id = t.from_user_id
             WHERE n.recipient_user_id = ? AND n.type IN ($types)
             ORDER BY n.seen_at IS NULL DESC, n.created_at DESC
             LIMIT ?");
        $st->bindValue(1, $userId, PDO::PARAM_INT);
        $st->bindValue(2, $limit, PDO::PARAM_INT);
        $st->execute();

        $out = [];
        foreach ($st->fetchAll() as $r) {
            $p = json_decode($r['payload'] ?? '', true) ?: [];
            $out[] = [
                'id'             => (int)$r['notification_id'],
                'type'           => $r['type'],
                'seen'           => $r['seen_at'] !== null,
                'age_min'        => max(0, (int)$r['age_min']),
                'transfer_id'    => $r['transfer_id'] !== null ? (int)$r['transfer_id'] : null,
                'hospital_name'  => $r['hospital_name'],
                'hospital_phone' => $r['hospital_phone'],
                'crew_name'      => $r['crew_name'],
                'crew_phone'     => $r['crew_phone'],
                'lat'            => isset($p['lat']) ? (float)$p['lat'] : null,
                'lng'            => isset($p['lng']) ? (float)$p['lng'] : null,
                'ward'           => $p['ward'] ?? null,
            ];
        }
        return $out;
    }

    // Mark one alert (or, with $id = null, all of them) as seen. Only this coordinator's own alerts.
    public static function markSeen(PDO $pdo, int $userId, ?int $id): int
    {
        $types = "'" . implode("','", self::ALERT_TYPES) . "'";
        $sql = "UPDATE notifications SET seen_at = NOW()
                WHERE recipient_user_id = ? AND seen_at IS NULL AND type IN ($types)";
        $args = [$userId];
        if ($id !== null) { $sql .= " AND notification_id = ?"; $args[] = $id; }
        $st = $pdo->prepare($sql);
        $st->execute($args);
        return $st->rowCount();
    }

    public static function regionName(PDO $pdo, int $regionId): ?string
    {
        $st = $pdo->prepare("SELECT name FROM regions WHERE region_id = ?");
        $st->execute([$regionId]);
        $name = $st->fetchColumn();
        return $name === false ? null : $name;
    }

    // Everything the board needs, as one array (api/coordinator.php sends it as JSON)
    public static function board(PDO $pdo, int $regionId): array
    {
        // 1. Hospitals in the region
        $st = $pdo->prepare("SELECT hospital_id, name, town, phone, is_diverting, divert_reason, divert_until
                             FROM hospitals
                             WHERE region_id = ? AND is_approved = 1 AND is_active = 1
                             ORDER BY name");
        $st->execute([$regionId]);
        $hospitals = [];
        foreach ($st->fetchAll() as $h) {
            $hospitals[(int)$h['hospital_id']] = [
                'id'            => (int)$h['hospital_id'],
                'name'          => $h['name'],
                'town'          => $h['town'],
                'phone'         => $h['phone'],
                'diverting'     => (bool)$h['is_diverting'],
                'divert_reason' => $h['divert_reason'],
                'divert_until'  => $h['divert_until'],
                'wards'         => [],
                'updated_min'   => null,
                'stale'         => true,
                'on_the_way'    => 0,
            ];
        }
        if (!$hospitals) return ['hospitals' => [], 'totals' => self::emptyTotals(), 'counts' => self::counts([])];

        $ids = implode(',', array_keys($hospitals));             // integers we made ourselves: safe in SQL

        // 2. Beds per hospital and kind of ward. Surge beds are counted on their own:
        //    they are not offered to crews, but the coordinator should know they exist.
        $beds = $pdo->query(
            "SELECT w.hospital_id, wt.code,
                    SUM(b.status = 'free' AND b.is_surge = 0) AS free_beds,
                    SUM(b.is_surge = 0)                       AS total_beds,
                    SUM(b.is_surge = 1)                       AS surge_beds
             FROM wards w
             JOIN ward_types wt ON wt.ward_type_id = w.ward_type_id
             JOIN beds b        ON b.ward_id = w.ward_id AND b.is_active = 1
             WHERE w.is_active = 1 AND w.hospital_id IN ($ids)
             GROUP BY w.hospital_id, wt.code")->fetchAll();
        foreach ($beds as $b) {
            if (!in_array($b['code'], self::WARDS, true)) continue;
            $hospitals[(int)$b['hospital_id']]['wards'][$b['code']] = [
                'free'  => (int)$b['free_beds'],
                'total' => (int)$b['total_beds'],
                'surge' => (int)$b['surge_beds'],
            ];
        }

        // 3. When a bed was last updated (any ward): how much can we trust these numbers?
        $fresh = $pdo->query(
            "SELECT w.hospital_id, TIMESTAMPDIFF(MINUTE, MAX(b.updated_at), NOW()) AS age_min
             FROM wards w JOIN beds b ON b.ward_id = w.ward_id AND b.is_active = 1
             WHERE w.is_active = 1 AND w.hospital_id IN ($ids)
             GROUP BY w.hospital_id")->fetchAll();
        foreach ($fresh as $f) {
            $age = max(0, (int)$f['age_min']);
            $hospitals[(int)$f['hospital_id']]['updated_min'] = $age;
            $hospitals[(int)$f['hospital_id']]['stale'] = $age > self::STALE_AFTER_MIN;
        }

        // 4. Ambulances and drivers on the way right now
        $trips = $pdo->query(
            "SELECT to_hospital_id, COUNT(*) AS n FROM transfers
             WHERE stage IN ('pending','accepted','in_transit') AND to_hospital_id IN ($ids)
             GROUP BY to_hospital_id")->fetchAll();
        foreach ($trips as $t) $hospitals[(int)$t['to_hospital_id']]['on_the_way'] = (int)$t['n'];

        // 5. Problems first: on Divert, then no free Emergency bed, then stale information
        $list = array_values($hospitals);
        foreach ($list as &$h) $h['problems'] = self::problems($h);
        unset($h);
        usort($list, fn($a, $b) => [count($b['problems']) > 0, $b['diverting'], $a['name']]
                                <=> [count($a['problems']) > 0, $a['diverting'], $b['name']]);

        // 6. Region totals (hospitals on Divert are left out: they are not taking patients)
        $totals = self::emptyTotals();
        foreach ($list as $h) {
            if ($h['diverting']) continue;
            foreach ($h['wards'] as $code => $w) {
                $totals[$code]['free']  += $w['free'];
                $totals[$code]['total'] += $w['total'];
            }
        }

        return ['hospitals' => $list, 'totals' => $totals, 'counts' => self::counts($list)];
    }

    // Short codes for what needs attention at one hospital (the page turns them into words)
    private static function problems(array $h): array
    {
        $p = [];
        if ($h['diverting']) $p[] = 'divert';
        $er = $h['wards']['emergency'] ?? null;
        if ($er !== null && $er['free'] === 0 && !$h['diverting']) $p[] = 'no_emergency';
        if ($h['stale']) $p[] = 'stale';
        return $p;
    }

    private static function emptyTotals(): array
    {
        $t = [];
        foreach (self::WARDS as $code) $t[$code] = ['free' => 0, 'total' => 0];
        return $t;
    }

    private static function counts(array $list): array
    {
        return [
            'hospitals'  => count($list),
            'diverting'  => count(array_filter($list, fn($h) => $h['diverting'])),
            'stale'      => count(array_filter($list, fn($h) => $h['stale'])),
            'on_the_way' => array_sum(array_column($list, 'on_the_way')),
        ];
    }
}
