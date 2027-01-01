<?php
// classes/BloodRequest.php (Mimi): blood requests between hospital blood banks and NBS. Part 6B.
// Life of a request:  open → (NBS: Sending) → sending → (blood bank: Received, stock goes up) → received
//                     open → (blood bank: Cancel) → cancelled      open → (NBS: Decline) → declined
// Every change happens inside a transaction with the request row locked, so two clicks can never
// add the same blood twice.

final class BloodRequest
{
    public const URGENCY   = ['urgent', 'routine'];
    public const MAX_UNITS = 50;

    // ================= Blood bank =================

    public static function create(PDO $pdo, int $hospitalId, int $userId, array $in): array
    {
        $type    = (string)($in['blood_type'] ?? '');
        $units   = (int)($in['units'] ?? 0);
        $urgency = (string)($in['urgency'] ?? 'routine');
        $note    = trim((string)($in['note'] ?? ''));

        if (!in_array($type, BLOOD_TYPES, true))          return ['ok' => false, 'error' => 'breq.err.type'];
        if ($units < 1 || $units > self::MAX_UNITS)       return ['ok' => false, 'error' => 'breq.err.units'];
        if (!in_array($urgency, self::URGENCY, true))     return ['ok' => false, 'error' => 'breq.err.urgency'];
        if (mb_strlen($note) > 200)                       return ['ok' => false, 'error' => 'breq.err.note'];

        return withRetry($pdo, function () use ($pdo, $hospitalId, $userId, $type, $units, $urgency, $note) {
            $pdo->beginTransaction();
            // One open request per blood type per hospital (lock the hospital row so a double-tap waits)
            $pdo->prepare("SELECT hospital_id FROM hospitals WHERE hospital_id = ? FOR UPDATE")->execute([$hospitalId]);
            $dup = $pdo->prepare("SELECT request_id FROM blood_requests
                                  WHERE hospital_id = ? AND blood_type = ? AND status IN ('open','sending')");
            $dup->execute([$hospitalId, $type]);
            if ($dup->fetchColumn()) { $pdo->rollBack(); return ['ok' => false, 'error' => 'breq.err.duplicate']; }

            $pdo->prepare("INSERT INTO blood_requests (hospital_id, blood_type, units_requested, urgency, note, requested_by)
                           VALUES (?, ?, ?, ?, ?, ?)")
                ->execute([$hospitalId, $type, $units, $urgency, $note !== '' ? $note : null, $userId]);
            $id = (int)$pdo->lastInsertId();
            logAction($pdo, 'blood_request', 'blood_requests', $id, null, 'open',
                      ['type' => $type, 'units' => $units, 'urgency' => $urgency]);
            $pdo->commit();
            return ['ok' => true, 'id' => $id, 'type' => $type, 'units' => $units];
        });
    }

    public static function cancel(PDO $pdo, int $id, int $hospitalId): array
    {
        return self::move($pdo, $id, ['open'], function ($r) use ($hospitalId) {
            return (int)$r['hospital_id'] === $hospitalId;
        }, "status = 'cancelled', closed_at = NOW()", [], 'cancelled');
    }

    // The blood arrived: mark received AND add the units to this hospital's stock, in one transaction
    public static function receive(PDO $pdo, int $id, int $hospitalId, int $userId): array
    {
        return withRetry($pdo, function () use ($pdo, $id, $hospitalId, $userId) {
            $pdo->beginTransaction();
            $st = $pdo->prepare("SELECT * FROM blood_requests WHERE request_id = ? FOR UPDATE");
            $st->execute([$id]);
            $r = $st->fetch();
            if (!$r || (int)$r['hospital_id'] !== $hospitalId) { $pdo->rollBack(); return ['ok' => false, 'error' => 'breq.err.gone']; }
            if ($r['status'] !== 'sending')                      { $pdo->rollBack(); return ['ok' => false, 'error' => 'breq.err.changed']; }

            $units = (int)$r['units_sent'];
            $stock = $pdo->prepare("SELECT units FROM blood_stock WHERE hospital_id = ? AND blood_type = ? FOR UPDATE");
            $stock->execute([$hospitalId, $r['blood_type']]);
            $old = $stock->fetchColumn();
            if ($old === false) {
                $pdo->prepare("INSERT INTO blood_stock (hospital_id, blood_type, units, updated_by) VALUES (?, ?, 0, ?)")
                    ->execute([$hospitalId, $r['blood_type'], $userId]);
                $old = 0;
            }
            $new = min(999, (int)$old + $units);                  // the blood bank page allows 0 to 999
            $pdo->prepare("UPDATE blood_stock SET units = ?, updated_by = ? WHERE hospital_id = ? AND blood_type = ?")
                ->execute([$new, $userId, $hospitalId, $r['blood_type']]);
            $pdo->prepare("UPDATE blood_requests SET status = 'received', received_by = ?, closed_at = NOW()
                           WHERE request_id = ?")->execute([$userId, $id]);

            logAction($pdo, 'blood_units', 'blood_stock', $hospitalId, "{$r['blood_type']}:$old", "{$r['blood_type']}:$new",
                      ['from_request' => $id]);
            logAction($pdo, 'blood_request', 'blood_requests', $id, 'sending', 'received', ['units' => $units]);
            $pdo->commit();
            return ['ok' => true, 'type' => $r['blood_type'], 'units' => $units, 'stock' => $new];
        });
    }

    // This blood bank's requests: the ones still going, then the last 5 finished ones
    public static function forHospital(PDO $pdo, int $hospitalId): array
    {
        $st = $pdo->prepare(
            "(SELECT * FROM blood_requests WHERE hospital_id = ? AND status IN ('open','sending'))
             UNION ALL
             (SELECT * FROM blood_requests WHERE hospital_id = ? AND status NOT IN ('open','sending')
              ORDER BY closed_at DESC LIMIT 5)");
        $st->execute([$hospitalId, $hospitalId]);
        $rows = array_map([self::class, 'shape'], $st->fetchAll());
        usort($rows, fn($a, $b) => [!$a['active'], $b['id']] <=> [!$b['active'], $a['id']]);
        return $rows;
    }

    // ================= NBS officer =================

    public static function send(PDO $pdo, int $id, int $userId, int $units): array
    {
        if ($units < 1 || $units > self::MAX_UNITS) return ['ok' => false, 'error' => 'breq.err.units'];
        return self::move($pdo, $id, ['open'], fn($r) => true,
            "status = 'sending', units_sent = ?, handled_by = ?, sending_at = NOW()", [$units, $userId], 'sending');
    }

    public static function decline(PDO $pdo, int $id, int $userId, string $reason): array
    {
        $reason = trim($reason);
        if ($reason === '' || mb_strlen($reason) > 200) return ['ok' => false, 'error' => 'breq.err.reason'];
        return self::move($pdo, $id, ['open'], fn($r) => true,
            "status = 'declined', decline_reason = ?, handled_by = ?, closed_at = NOW()", [$reason, $userId], 'declined');
    }

    // Requests NBS still has to act on (open) or that are on the way (sending). Urgent first, then oldest.
    // $regionId = null means all of Ghana.
    public static function forNbs(PDO $pdo, ?int $regionId): array
    {
        $sql = "SELECT br.*, TIMESTAMPDIFF(MINUTE, br.created_at, NOW()) AS age_min,
                       h.name AS hospital_name, h.phone AS hospital_phone, r.name AS region,
                       s.units AS stock_units, s.reserve_units AS stock_reserve
                FROM blood_requests br
                JOIN hospitals h ON h.hospital_id = br.hospital_id
                JOIN regions r   ON r.region_id = h.region_id
                LEFT JOIN blood_stock s ON s.hospital_id = br.hospital_id AND s.blood_type = br.blood_type
                WHERE br.status IN ('open','sending')";
        $args = [];
        if ($regionId !== null) { $sql .= " AND h.region_id = ?"; $args[] = $regionId; }
        $sql .= " ORDER BY br.status = 'sending', br.urgency = 'routine', br.created_at";
        $st = $pdo->prepare($sql);
        $st->execute($args);
        return array_map([self::class, 'shape'], $st->fetchAll());
    }

    // ================= Shared =================

    // Lock the request, check it may move, change it, log it. $allowed = the statuses it may move from.
    private static function move(PDO $pdo, int $id, array $allowed, callable $mayTouch, string $set, array $args, string $to): array
    {
        return withRetry($pdo, function () use ($pdo, $id, $allowed, $mayTouch, $set, $args, $to) {
            $pdo->beginTransaction();
            $st = $pdo->prepare("SELECT * FROM blood_requests WHERE request_id = ? FOR UPDATE");
            $st->execute([$id]);
            $r = $st->fetch();
            if (!$r || !$mayTouch($r))                 { $pdo->rollBack(); return ['ok' => false, 'error' => 'breq.err.gone']; }
            if (!in_array($r['status'], $allowed, true)) { $pdo->rollBack(); return ['ok' => false, 'error' => 'breq.err.changed']; }
            $pdo->prepare("UPDATE blood_requests SET $set WHERE request_id = ?")->execute([...$args, $id]);
            logAction($pdo, 'blood_request', 'blood_requests', $id, $r['status'], $to, null);
            $pdo->commit();
            return ['ok' => true, 'type' => $r['blood_type'], 'units' => (int)$r['units_requested'],
                    'hospital' => (int)$r['hospital_id']];
        });
    }

    private static function shape(array $r): array
    {
        $out = [
            'id'        => (int)$r['request_id'],
            'ref'       => 'BR' . str_pad((string)$r['request_id'], 5, '0', STR_PAD_LEFT),
            'type'      => $r['blood_type'],
            'units'     => (int)$r['units_requested'],
            'urgency'   => $r['urgency'],
            'note'      => $r['note'],
            'status'    => $r['status'],
            'active'    => in_array($r['status'], ['open', 'sending'], true),
            'units_sent'=> $r['units_sent'] !== null ? (int)$r['units_sent'] : null,
            'decline_reason' => $r['decline_reason'],
            'created_at'=> $r['created_at'],
            'sending_at'=> $r['sending_at'],
            'closed_at' => $r['closed_at'],
        ];
        if (isset($r['hospital_name'])) {
            $out += [
                'age_min'        => max(0, (int)$r['age_min']),
                'hospital_name'  => $r['hospital_name'],
                'hospital_phone' => $r['hospital_phone'],
                'region'         => $r['region'],
                'stock_units'    => $r['stock_units'] !== null ? (int)$r['stock_units'] : null,
                'stock_reserve'  => $r['stock_reserve'] !== null ? (int)$r['stock_reserve'] : null,
            ];
        }
        return $out;
    }
}
