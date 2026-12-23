<?php
// classes/Dispatch.php (Mimi): calls, for the dispatcher (dispatch/index.php) and for crews (includes/crew-call.php).
// A "call" is one row in incidents: a Get help press, or accident reports (reports close together
// are joined into the first one, so we only list rows with merged_into IS NULL).
//
// A call's life:  open → (Send) → assigned, waiting for the crew → (Accept) → assigned + accepted_at → closed
//                              ↘ (Decline, or the dispatcher sends someone else) → back to open
require_once __DIR__ . '/../includes/geo.php';

final class Dispatch
{
    // Why a dispatcher may close a call by hand (saved in incidents.closed_reason)
    public const CLOSE_REASONS = ['false_alarm', 'duplicate', 'nobody_there', 'other_way', 'passed_112'];

    // A call nobody has taken (or a crew has not answered) after this long turns red at the top of the list
    public const LATE_AFTER_SEC = 120;

    // A crew counts as "free" if their page sent a location this recently
    public const SEEN_WITHIN_MIN = 10;

    // Closed by BedLink itself, not by a dispatcher: the trip arrived, or the crew found nobody there
    public const AUTO_REASONS = ['arrived', 'crew_not_there'];

    // How many nearby helpers the dispatcher sees under each call: ambulance crews first, then community drivers
    public const CREWS_SHOWN   = 3;
    public const DRIVERS_SHOWN = 2;

    private const REF_LETTER = ['get_help' => 'H', 'bystander' => 'B', 'major' => 'M'];

    private const CALL_SELECT =
        "SELECT i.*, TIMESTAMPDIFF(SECOND, i.created_at, NOW()) AS age_sec,
                TIMESTAMPDIFF(SECOND, i.assigned_at, NOW()) AS sent_sec,
                u.full_name AS caller_name, u.phone AS caller_phone,
                c.full_name AS crew_name, c.phone AS crew_phone,
                d.full_name AS declined_name, c.role AS crew_role,
                tr.stage AS trip_stage, th.name AS trip_hospital
         FROM incidents i
         LEFT JOIN users u ON u.user_id = i.reporter_user_id
         LEFT JOIN users c ON c.user_id = i.assigned_crew_id
         LEFT JOIN users d ON d.user_id = i.declined_by
         LEFT JOIN transfers tr ON tr.transfer_id = (SELECT MAX(transfer_id) FROM transfers WHERE incident_id = i.incident_id)
         LEFT JOIN hospitals th ON th.hospital_id = tr.to_hospital_id ";

    // ================= Dispatcher =================

    // Every call still waiting or with a crew sent, oldest first, each with the nearest free crews
    public static function openCalls(PDO $pdo): array
    {
        $rows  = $pdo->query(self::CALL_SELECT . "WHERE i.merged_into IS NULL AND i.status <> 'closed'
                                                  ORDER BY i.created_at, i.incident_id")->fetchAll();
        $calls = self::shape($pdo, $rows);
        $crews = self::freeCrews($pdo);

        foreach ($calls as &$call) {
            $call['crews'] = [];
            if ($call['accepted']) continue;                 // a crew is on the way: no need to send anyone
            $near = [];
            foreach ($crews as $c) {
                if ($c['id'] === $call['declined_by_id']) continue;   // they just said no to this call
                $c['km'] = round(distanceKm($call['lat'], $call['lng'], $c['lat'], $c['lng']), 1);
                unset($c['lat'], $c['lng']);
                $near[] = $c;
            }
            usort($near, fn($a, $b) => $a['km'] <=> $b['km']);
            $ambulances = array_values(array_filter($near, fn($c) => $c['kind'] === 'crew'));
            $drivers    = array_values(array_filter($near, fn($c) => $c['kind'] === 'driver'));
            $call['crews'] = array_merge(array_slice($ambulances, 0, self::CREWS_SHOWN),
                                         array_slice($drivers, 0, self::DRIVERS_SHOWN));
        }
        unset($call);
        return $calls;
    }

    // Calls closed since midnight, newest first
    public static function closedToday(PDO $pdo, int $limit = 20): array
    {
        $st = $pdo->prepare(self::CALL_SELECT . "WHERE i.merged_into IS NULL AND i.status = 'closed'
                                                 AND i.updated_at >= CURDATE()
                                                 ORDER BY i.updated_at DESC LIMIT ?");
        $st->bindValue(1, $limit, PDO::PARAM_INT);
        $st->execute();
        return self::shape($pdo, $st->fetchAll());
    }

    // Crews and community drivers who can take a call now: page open (recent location), no trip, no call already
    private static function freeCrews(PDO $pdo, ?int $onlyUserId = null): array
    {
        $sql = "SELECT u.user_id, u.full_name, u.phone, u.role, l.latitude, l.longitude,
                       TIMESTAMPDIFF(SECOND, l.created_at, NOW()) AS seen_sec
                FROM users u
                JOIN ambulance_locations l
                  ON l.location_id = (SELECT MAX(location_id) FROM ambulance_locations WHERE user_id = u.user_id)
                WHERE u.role IN ('ambulance_crew', 'community_driver') AND u.is_active = 1
                  AND l.created_at >= NOW() - INTERVAL " . self::SEEN_WITHIN_MIN . " MINUTE
                  AND NOT EXISTS (SELECT 1 FROM transfers t WHERE t.from_user_id = u.user_id
                                  AND t.stage IN ('pending','accepted','in_transit'))
                  AND NOT EXISTS (SELECT 1 FROM incidents i WHERE i.assigned_crew_id = u.user_id
                                  AND i.status = 'assigned')";
        $args = [];
        if ($onlyUserId !== null) { $sql .= " AND u.user_id = ?"; $args[] = $onlyUserId; }
        $st = $pdo->prepare($sql);
        $st->execute($args);

        return array_map(fn($r) => [
            'id'       => (int)$r['user_id'],
            'kind'     => $r['role'] === 'community_driver' ? 'driver' : 'crew',
            'name'     => $r['full_name'],
            'phone'    => $r['phone'],
            'lat'      => (float)$r['latitude'],
            'lng'      => (float)$r['longitude'],
            'seen_sec' => max(0, (int)$r['seen_sec']),
        ], $st->fetchAll());
    }

    // Send a crew to a call. Allowed while nobody has accepted it (so the dispatcher can send someone
    // else when a crew does not answer). Returns ['ok'=>true,'ref'=>..,'crew'=>name] or ['ok'=>false,'error'=>key]
    public static function send(PDO $pdo, int $id, int $crewId): array
    {
        return withRetry($pdo, function () use ($pdo, $id, $crewId) {
            $pdo->beginTransaction();
            $st = $pdo->prepare("SELECT incident_id, type, status, assigned_crew_id, accepted_at FROM incidents
                                 WHERE incident_id = ? AND merged_into IS NULL FOR UPDATE");
            $st->execute([$id]);
            $call = $st->fetch();
            if (!$call || $call['status'] === 'closed') { $pdo->rollBack(); return ['ok' => false, 'error' => 'dsp.err.gone']; }
            if ($call['accepted_at'] !== null)          { $pdo->rollBack(); return ['ok' => false, 'error' => 'dsp.err.taken']; }

            // Lock the crew's row so two dispatchers cannot give the same crew two calls at once
            $pdo->prepare("SELECT user_id FROM users WHERE user_id = ? FOR UPDATE")->execute([$crewId]);
            $crew = self::freeCrews($pdo, $crewId)[0] ?? null;
            if (!$crew) { $pdo->rollBack(); return ['ok' => false, 'error' => 'dsp.err.crew_busy']; }

            $pdo->prepare("UPDATE incidents SET status = 'assigned', assigned_crew_id = ?, assigned_at = NOW(),
                                  accepted_at = NULL
                           WHERE incident_id = ?")->execute([$crewId, $id]);
            logAction($pdo, 'call_send', 'incidents', $id, $call['assigned_crew_id'], $crewId, ['status_before' => $call['status']]);
            $pdo->commit();
            return ['ok' => true, 'ref' => self::ref($call['type'], $id), 'crew' => $crew['name']];
        });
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

    // ================= Crew =================

    // The call sent to this crew (waiting for their answer, or accepted), or null
    public static function forCrew(PDO $pdo, int $userId): ?array
    {
        $st = $pdo->prepare(self::CALL_SELECT . "WHERE i.assigned_crew_id = ? AND i.status = 'assigned'
                                                 ORDER BY i.assigned_at DESC LIMIT 1");
        $st->execute([$userId]);
        $rows = $st->fetchAll();
        return $rows ? self::shape($pdo, $rows)[0] : null;
    }

    // Crew answers a call. $answer is 'accept' or 'decline' (decline also works after accepting: "I can't go after all")
    public static function answer(PDO $pdo, int $id, int $userId, string $answer): array
    {
        if (!in_array($answer, ['accept', 'decline'], true)) return ['ok' => false, 'error' => 'call.err.gone'];

        return withRetry($pdo, function () use ($pdo, $id, $userId, $answer) {
            $pdo->beginTransaction();
            $st = $pdo->prepare("SELECT incident_id, type, status, accepted_at FROM incidents
                                 WHERE incident_id = ? AND assigned_crew_id = ? AND status = 'assigned' FOR UPDATE");
            $st->execute([$id, $userId]);
            $call = $st->fetch();
            // Not ours any more: closed, or the dispatcher sent another crew
            if (!$call) { $pdo->rollBack(); return ['ok' => false, 'error' => 'call.err.gone']; }

            if ($answer === 'accept') {
                $pdo->prepare("UPDATE incidents SET accepted_at = COALESCE(accepted_at, NOW()) WHERE incident_id = ?")
                    ->execute([$id]);
                logAction($pdo, 'call_accept', 'incidents', $id, null, $userId, null);
            } else {
                $pdo->prepare("UPDATE incidents SET status = 'open', assigned_crew_id = NULL, assigned_at = NULL,
                                      accepted_at = NULL, declined_by = ?
                               WHERE incident_id = ?")->execute([$userId, $id]);
                logAction($pdo, 'call_decline', 'incidents', $id, $userId, null,
                          ['after_accepting' => $call['accepted_at'] !== null]);
            }
            $pdo->commit();
            return ['ok' => true, 'ref' => self::ref($call['type'], $id)];
        });
    }

    // Crew is at the place and found nobody: closes the call (only the crew who accepted it)
    public static function crewNotThere(PDO $pdo, int $id, int $userId): array
    {
        return withRetry($pdo, function () use ($pdo, $id, $userId) {
            $pdo->beginTransaction();
            $st = $pdo->prepare("SELECT incident_id, type FROM incidents
                                 WHERE incident_id = ? AND assigned_crew_id = ? AND status = 'assigned'
                                   AND accepted_at IS NOT NULL FOR UPDATE");
            $st->execute([$id, $userId]);
            $call = $st->fetch();
            if (!$call) { $pdo->rollBack(); return ['ok' => false, 'error' => 'call.err.gone']; }
            $pdo->prepare("UPDATE incidents SET status = 'closed', closed_reason = 'crew_not_there'
                           WHERE incident_id = ? OR merged_into = ?")->execute([$id, $id]);
            logAction($pdo, 'call_close', 'incidents', $id, 'assigned', 'closed', ['reason' => 'crew_not_there']);
            $pdo->commit();
            return ['ok' => true, 'ref' => self::ref($call['type'], $id)];
        });
    }

    // Called by api/hold.php INSIDE its transaction: if this crew accepted a call, the new hold belongs to it.
    // (A reroute after a Divert makes a new hold, and it is linked to the same call.)
    public static function linkTrip(PDO $pdo, int $userId, int $transferId): void
    {
        $st = $pdo->prepare("SELECT incident_id FROM incidents
                             WHERE assigned_crew_id = ? AND status = 'assigned' AND accepted_at IS NOT NULL
                             ORDER BY assigned_at DESC LIMIT 1");
        $st->execute([$userId]);
        $callId = $st->fetchColumn();
        if ($callId) {
            $pdo->prepare("UPDATE transfers SET incident_id = ? WHERE transfer_id = ?")->execute([$callId, $transferId]);
        }
    }

    // Called by api/transfer.php INSIDE its transaction when a trip arrives: its call is done
    public static function closeForArrivedTrip(PDO $pdo, array $transfer): void
    {
        if (empty($transfer['incident_id'])) return;
        $id = (int)$transfer['incident_id'];
        $st = $pdo->prepare("UPDATE incidents SET status = 'closed', closed_reason = 'arrived'
                             WHERE (incident_id = ? OR merged_into = ?) AND status <> 'closed'");
        $st->execute([$id, $id]);
        if ($st->rowCount() > 0) {
            logAction($pdo, 'call_close', 'incidents', $id, 'assigned', 'closed',
                      ['reason' => 'arrived', 'transfer_id' => (int)$transfer['transfer_id']]);
        }
    }

    // ================= Shared =================

    public static function ref(string $type, int $id): string
    {
        return (self::REF_LETTER[$type] ?? 'C') . str_pad((string)$id, 5, '0', STR_PAD_LEFT);
    }

    // Turn database rows into the small JSON shape the pages need (no IPs, no internal columns)
    private static function shape(PDO $pdo, array $rows): array
    {
        $hospitals = $pdo->query("SELECT name, latitude, longitude FROM hospitals
                                  WHERE latitude IS NOT NULL AND longitude IS NOT NULL")->fetchAll();
        $out = [];
        foreach ($rows as $r) {
            $lat = (float)$r['latitude'];
            $lng = (float)$r['longitude'];

            // The nearest hospital is an easy landmark ("Near Ridge Hospital, 1.2 km")
            $near = null;
            foreach ($hospitals as $h) {
                $km = distanceKm($lat, $lng, (float)$h['latitude'], (float)$h['longitude']);
                if ($near === null || $km < $near['km']) $near = ['place' => $h['name'], 'km' => round($km, 1)];
            }

            $answers = json_decode($r['answers'] ?? '', true);
            $out[] = [
                'id'             => (int)$r['incident_id'],
                'ref'            => self::ref($r['type'], (int)$r['incident_id']),
                'type'           => $r['type'],
                'status'         => $r['status'],
                'age_sec'        => max(0, (int)$r['age_sec']),
                'lat'            => $lat,
                'lng'            => $lng,
                'near'           => $near,
                'caller_name'    => $r['caller_name'],
                'caller_phone'   => $r['caller_phone'] ?? $r['reporter_phone'],
                'people_hurt'    => $r['people_hurt'] !== null ? (int)$r['people_hurt'] : null,
                'reports'        => (int)$r['report_count'],
                'awake'          => is_array($answers) ? ($answers['awake'] ?? null) : null,
                'bleeding'       => is_array($answers) ? ($answers['bleeding'] ?? null) : null,
                'crew_name'      => $r['status'] === 'assigned' ? $r['crew_name'] : null,
                'crew_phone'     => $r['status'] === 'assigned' ? $r['crew_phone'] : null,
                'sent_sec'       => $r['status'] === 'assigned' && $r['sent_sec'] !== null ? max(0, (int)$r['sent_sec']) : null,
                'accepted'       => $r['status'] === 'assigned' && $r['accepted_at'] !== null,
                'crew_kind'      => $r['status'] === 'assigned' ? ($r['crew_role'] === 'community_driver' ? 'driver' : 'crew') : null,
                'trip_hospital'  => $r['trip_hospital'],
                'trip_active'    => in_array($r['trip_stage'], ['pending', 'accepted', 'in_transit'], true),
                'declined_by_id' => $r['declined_by'] !== null ? (int)$r['declined_by'] : null,
                'declined_name'  => $r['declined_name'],
                'closed_reason'  => $r['closed_reason'],
                'closed_at'      => $r['status'] === 'closed' ? $r['updated_at'] : null,
            ];
        }
        return $out;
    }
}
