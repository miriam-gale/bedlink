<?php
// classes/Dispatch.php (Mimi): the dispatcher's Calls list.
// A "call" is one row in incidents: a Get help press, or accident reports (reports close together
// are joined into the first one, so we only list rows with merged_into IS NULL).
require_once __DIR__ . '/../includes/geo.php';

final class Dispatch
{
    // Why a dispatcher may close a call by hand (saved in incidents.closed_reason)
    public const CLOSE_REASONS = ['false_alarm', 'duplicate', 'nobody_there', 'other_way', 'passed_112'];

    // A call nobody has taken after this long turns red at the top of the list
    public const LATE_AFTER_SEC = 120;

    private const REF_LETTER = ['get_help' => 'H', 'bystander' => 'B', 'major' => 'M'];

    // Every call still waiting or with a crew sent, oldest first (the one waiting longest is most urgent)
    public static function openCalls(PDO $pdo): array
    {
        $st = $pdo->query(
            "SELECT i.*, TIMESTAMPDIFF(SECOND, i.created_at, NOW()) AS age_sec,
                    u.full_name AS caller_name, u.phone AS caller_phone
             FROM incidents i
             LEFT JOIN users u ON u.user_id = i.reporter_user_id
             WHERE i.merged_into IS NULL AND i.status <> 'closed'
             ORDER BY i.created_at, i.incident_id"
        );
        return self::shape($pdo, $st->fetchAll());
    }

    // Calls closed since midnight, newest first
    public static function closedToday(PDO $pdo, int $limit = 20): array
    {
        $st = $pdo->prepare(
            "SELECT i.*, TIMESTAMPDIFF(SECOND, i.created_at, NOW()) AS age_sec,
                    u.full_name AS caller_name, u.phone AS caller_phone
             FROM incidents i
             LEFT JOIN users u ON u.user_id = i.reporter_user_id
             WHERE i.merged_into IS NULL AND i.status = 'closed' AND i.updated_at >= CURDATE()
             ORDER BY i.updated_at DESC
             LIMIT ?"
        );
        $st->bindValue(1, $limit, PDO::PARAM_INT);
        $st->execute();
        return self::shape($pdo, $st->fetchAll());
    }

    // Close a call (and the reports joined into it). Returns ['ok'=>true,'ref'=>..] or ['ok'=>false,'error'=>key]
    public static function close(PDO $pdo, int $id, string $reason): array
    {
        if (!in_array($reason, self::CLOSE_REASONS, true)) return ['ok' => false, 'error' => 'dsp.err.reason'];

        return withRetry($pdo, function () use ($pdo, $id, $reason) {
            $pdo->beginTransaction();
            $st = $pdo->prepare("SELECT incident_id, type, status FROM incidents
                                 WHERE incident_id = ? AND merged_into IS NULL FOR UPDATE");
            $st->execute([$id]);
            $call = $st->fetch();
            if (!$call || $call['status'] === 'closed') {
                $pdo->rollBack();
                return ['ok' => false, 'error' => 'dsp.err.gone'];
            }
            $pdo->prepare("UPDATE incidents SET status = 'closed', closed_reason = ?
                           WHERE incident_id = ? OR merged_into = ?")
                ->execute([$reason, $id, $id]);
            logAction($pdo, 'call_close', 'incidents', $id, $call['status'], 'closed', ['reason' => $reason]);
            $pdo->commit();
            return ['ok' => true, 'ref' => self::ref($call['type'], $id)];
        });
    }

    public static function ref(string $type, int $id): string
    {
        return (self::REF_LETTER[$type] ?? 'C') . str_pad((string)$id, 5, '0', STR_PAD_LEFT);
    }

    // Turn database rows into the small JSON shape the page needs (no IPs, no internal columns)
    private static function shape(PDO $pdo, array $rows): array
    {
        $hospitals = $pdo->query("SELECT name, latitude, longitude FROM hospitals
                                  WHERE latitude IS NOT NULL AND longitude IS NOT NULL")->fetchAll();
        $out = [];
        foreach ($rows as $r) {
            $lat = (float)$r['latitude'];
            $lng = (float)$r['longitude'];

            // The nearest hospital is an easy landmark for the dispatcher ("Near Ridge Hospital, 1.2 km")
            $near = null;
            foreach ($hospitals as $h) {
                $km = distanceKm($lat, $lng, (float)$h['latitude'], (float)$h['longitude']);
                if ($near === null || $km < $near['km']) $near = ['place' => $h['name'], 'km' => round($km, 1)];
            }

            $answers = json_decode($r['answers'] ?? '', true);
            $out[] = [
                'id'           => (int)$r['incident_id'],
                'ref'          => self::ref($r['type'], (int)$r['incident_id']),
                'type'         => $r['type'],
                'status'       => $r['status'],
                'age_sec'      => max(0, (int)$r['age_sec']),
                'lat'          => $lat,
                'lng'          => $lng,
                'near'         => $near,
                'caller_name'  => $r['caller_name'],
                'caller_phone' => $r['caller_phone'] ?? $r['reporter_phone'],
                'people_hurt'  => $r['people_hurt'] !== null ? (int)$r['people_hurt'] : null,
                'reports'      => (int)$r['report_count'],
                'awake'        => is_array($answers) ? ($answers['awake'] ?? null) : null,
                'bleeding'     => is_array($answers) ? ($answers['bleeding'] ?? null) : null,
                'closed_reason'=> $r['closed_reason'],
                'closed_at'    => $r['status'] === 'closed' ? $r['updated_at'] : null,
            ];
        }
        return $out;
    }
}
