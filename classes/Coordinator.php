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
