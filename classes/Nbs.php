<?php
// classes/Nbs.php (Mimi): the NBS officer's national blood board (nbs/index.php).
// Every hospital blood bank in Ghana (or one region): units of each blood type, the safety reserve,
// and how fresh the numbers are. Problems are listed first. Part 6A.

final class Nbs
{
    public const TYPES = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];

    // Stock numbers older than this are "stale": the blood bank may have used or received blood since
    public const STALE_AFTER_HOURS = 24;

    // Same levels as the blood bank page (James's api/blood.php), so both pages agree
    public static function level(int $units, int $reserve): string
    {
        if ($units === 0) return 'none';
        if ($units <= $reserve) return 'critical';
        if ($units <= $reserve + 3) return 'low';
        return 'good';
    }

    public static function regions(PDO $pdo): array
    {
        return array_map(fn($r) => ['id' => (int)$r['region_id'], 'name' => $r['name']],
                         $pdo->query("SELECT region_id, name FROM regions ORDER BY name")->fetchAll());
    }

    // $regionId = null means all of Ghana
    public static function board(PDO $pdo, ?int $regionId): array
    {
        $sql = "SELECT h.hospital_id, h.name, h.town, h.phone, r.name AS region,
                       b.blood_type, b.units, b.reserve_units,
                       TIMESTAMPDIFF(MINUTE, b.updated_at, NOW()) AS age_min
                FROM blood_stock b
                JOIN hospitals h ON h.hospital_id = b.hospital_id AND h.is_approved = 1 AND h.is_active = 1
                JOIN regions r   ON r.region_id = h.region_id";
        $args = [];
        if ($regionId !== null) { $sql .= " WHERE h.region_id = ?"; $args[] = $regionId; }
        $st = $pdo->prepare($sql . " ORDER BY h.name");
        $st->execute($args);

        // 1. One entry per blood bank, with its 8 blood types
        $banks = [];
        foreach ($st->fetchAll() as $r) {
            $id = (int)$r['hospital_id'];
            $banks[$id] ??= [
                'id' => $id, 'name' => $r['name'], 'town' => $r['town'], 'phone' => $r['phone'],
                'region' => $r['region'], 'stock' => [], 'updated_min' => null,
            ];
            $units = (int)$r['units'];
            $reserve = (int)$r['reserve_units'];
            $banks[$id]['stock'][$r['blood_type']] = [
                'units' => $units, 'reserve' => $reserve, 'level' => self::level($units, $reserve),
            ];
            // The bank's "last updated" is its most recent change to any blood type
            $age = max(0, (int)$r['age_min']);
            if ($banks[$id]['updated_min'] === null || $age < $banks[$id]['updated_min']) $banks[$id]['updated_min'] = $age;
        }

        // 2. What needs attention, then problems first (out of a type, then at/below reserve, then stale)
        $list = array_values($banks);
        foreach ($list as &$b) {
            $b['stale'] = $b['updated_min'] === null || $b['updated_min'] > self::STALE_AFTER_HOURS * 60;
            $b['out']      = array_keys(array_filter($b['stock'], fn($s) => $s['level'] === 'none'));
            $b['critical'] = array_keys(array_filter($b['stock'], fn($s) => $s['level'] === 'critical'));
            $b['problems'] = array_values(array_filter([
                $b['out'] ? 'out' : null, $b['critical'] ? 'critical' : null, $b['stale'] ? 'stale' : null,
            ]));
        }
        unset($b);
        usort($list, fn($a, $b) => [count($b['out']), count($b['critical']), $b['stale'], $a['name']]
                                <=> [count($a['out']), count($a['critical']), $a['stale'], $b['name']]);

        // 3. Totals per blood type: units in the area, and how many banks are out of it
        $totals = [];
        foreach (self::TYPES as $type) $totals[$type] = ['units' => 0, 'above_reserve' => 0, 'banks_out' => 0];
        foreach ($list as $b) {
            foreach ($b['stock'] as $type => $s) {
                $totals[$type]['units'] += $s['units'];
                $totals[$type]['above_reserve'] += max(0, $s['units'] - $s['reserve']);   // what can really be used
                if ($s['level'] === 'none') $totals[$type]['banks_out']++;
            }
        }

        return [
            'banks'  => $list,
            'totals' => $totals,
            'counts' => [
                'banks'    => count($list),
                'problems' => count(array_filter($list, fn($b) => $b['problems'])),
                'stale'    => count(array_filter($list, fn($b) => $b['stale'])),
            ],
        ];
    }
}
