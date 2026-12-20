<?php
// classes/HospitalAdmin.php (Mimi): the hospital admin's "Manage hospital" pages (manage/*.php).
// A hospital admin can only touch THEIR OWN hospital: the hospital id always comes from the session,
// and every ward or bed id from the form is checked against that hospital before anything changes.
// Every change returns ['ok' => true, 'key' => 'mng.ok.…'] or ['ok' => false, 'errors' => ['field' => 'mng.err.…']]
// and is saved together with its audit row (all or nothing). Needs User.php (normalisePhone) and functions.php.
class HospitalAdmin
{
    public const SERVICES  = ['theatre', 'ct_scan', 'trauma_surgery', 'icu', 'nicu', 'obstetrics', 'blood_bank'];
    public const LANGUAGES = ['en', 'tw', 'gaa', 'ee'];
    public const MAX_NEW_BEDS = 50;                       // most beds you can add in one go

    // ======================================================================
    // Small helpers
    // ======================================================================

    private static function fail(string $field, string $key): array
    {
        return ['ok' => false, 'errors' => [$field => $key]];
    }

    // Runs $work in a transaction: commit if it says ok, roll back if not or if anything throws.
    private static function atomic(PDO $pdo, callable $work): array
    {
        $pdo->beginTransaction();
        try {
            $out = $work();
            $out['ok'] ? $pdo->commit() : $pdo->rollBack();
            return $out;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    // A ward of THIS hospital, locked for the change. null = not found or another hospital's ward.
    private static function lockWard(PDO $pdo, int $hospitalId, int $wardId): ?array
    {
        $st = $pdo->prepare('SELECT * FROM wards WHERE ward_id = ? AND hospital_id = ? FOR UPDATE');
        $st->execute([$wardId, $hospitalId]);
        return $st->fetch() ?: null;
    }

    // A bed of THIS hospital, locked for the change.
    private static function lockBed(PDO $pdo, int $hospitalId, int $bedId): ?array
    {
        $st = $pdo->prepare('SELECT b.* FROM beds b JOIN wards w ON w.ward_id = b.ward_id
                             WHERE b.bed_id = ? AND w.hospital_id = ? FOR UPDATE');
        $st->execute([$bedId, $hospitalId]);
        return $st->fetch() ?: null;
    }

    private static function cleanName(string $name): string
    {
        return trim(preg_replace('/\s+/u', ' ', $name));
    }

    // ======================================================================
    // 1. Hospital details (manage/index.php)
    // ======================================================================

    public static function hospital(PDO $pdo, int $hospitalId): ?array
    {
        $st = $pdo->prepare('SELECT h.*, r.name AS region_name FROM hospitals h
                             JOIN regions r ON r.region_id = h.region_id WHERE h.hospital_id = ?');
        $st->execute([$hospitalId]);
        $h = $st->fetch();
        if (!$h) {
            return null;
        }
        unset($h['api_key_hash'], $h['screen_key_hash']);  // never pass secrets to a page
        $s = $pdo->prepare('SELECT service FROM hospital_services WHERE hospital_id = ? AND available = 1');
        $s->execute([$hospitalId]);
        $h['services']  = $s->fetchAll(PDO::FETCH_COLUMN);
        $h['lang_list'] = array_values(array_intersect(self::LANGUAGES, explode(',', (string)$h['languages'])));
        return $h;
    }

    // Phone, address, NHIS, insurers, languages and services. Name, place, level and ownership are
    // approved by the system admin and used by the ambulance matching, so they are not changed here.
    public static function updateDetails(PDO $pdo, int $hospitalId, array $in): array
    {
        $phone    = User::normalisePhone((string)($in['phone'] ?? ''));
        $address  = trim((string)($in['address'] ?? ''));
        $insurers = trim((string)($in['insurers'] ?? ''));
        $nhis     = !empty($in['accepts_nhis']) ? 1 : 0;
        $langs    = array_values(array_intersect(self::LANGUAGES, (array)($in['languages'] ?? [])));
        $services = array_values(array_intersect(self::SERVICES, (array)($in['services'] ?? [])));

        $errors = [];
        if ($phone === '') {
            $errors['phone'] = 'mng.err.phone';
        }
        if (mb_strlen($address) > 200) {
            $errors['address'] = 'mng.err.too_long';
        }
        if (mb_strlen($insurers) > 200) {
            $errors['insurers'] = 'mng.err.too_long';
        }
        if (!$langs) {
            $errors['languages'] = 'mng.err.languages';
        }
        if ($errors) {
            return ['ok' => false, 'errors' => $errors];
        }

        return self::atomic($pdo, function () use ($pdo, $hospitalId, $phone, $address, $insurers, $nhis, $langs, $services) {
            $pdo->prepare('UPDATE hospitals SET phone = ?, address = ?, insurers = ?, accepts_nhis = ?, languages = ?
                           WHERE hospital_id = ?')
                ->execute([$phone, $address === '' ? null : $address, $insurers === '' ? null : $insurers,
                           $nhis, implode(',', $langs), $hospitalId]);

            // Services: switch every known service on or off (one row per service)
            $up = $pdo->prepare('INSERT INTO hospital_services (hospital_id, service, available) VALUES (?, ?, ?)
                                 ON DUPLICATE KEY UPDATE available = VALUES(available)');
            foreach (self::SERVICES as $svc) {
                $up->execute([$hospitalId, $svc, in_array($svc, $services, true) ? 1 : 0]);
            }
            logAction($pdo, 'hospital_details', 'hospitals', $hospitalId, null, null,
                      ['services' => $services, 'languages' => $langs, 'nhis' => $nhis]);
            return ['ok' => true, 'key' => 'mng.ok.details'];
        });
    }

    // ======================================================================
    // 2. Wards (manage/wards.php)
    // ======================================================================

    public static function wardTypes(PDO $pdo): array
    {
        return $pdo->query('SELECT ward_type_id, code FROM ward_types ORDER BY ward_type_id')->fetchAll();
    }

    // Every ward of the hospital with live bed counts (removed beds not counted).
    public static function wards(PDO $pdo, int $hospitalId): array
    {
        $st = $pdo->prepare(
            "SELECT w.ward_id, w.name, w.phone, w.is_active, wt.code AS type_code,
                    SUM(b.is_active = 1)                        AS beds,
                    SUM(b.is_active = 1 AND b.status = 'free')     AS free,
                    SUM(b.is_active = 1 AND b.status = 'occupied') AS occupied,
                    SUM(b.is_active = 1 AND b.status = 'cleaning') AS cleaning,
                    SUM(b.is_active = 1 AND b.status = 'held')     AS held
             FROM wards w
             JOIN ward_types wt ON wt.ward_type_id = w.ward_type_id
             LEFT JOIN beds b   ON b.ward_id = w.ward_id
             WHERE w.hospital_id = ?
             GROUP BY w.ward_id
             ORDER BY w.is_active DESC, w.name"
        );
        $st->execute([$hospitalId]);
        return $st->fetchAll();
    }

    public static function ward(PDO $pdo, int $hospitalId, int $wardId): ?array
    {
        $st = $pdo->prepare('SELECT w.*, wt.code AS type_code FROM wards w
                             JOIN ward_types wt ON wt.ward_type_id = w.ward_type_id
                             WHERE w.ward_id = ? AND w.hospital_id = ?');
        $st->execute([$wardId, $hospitalId]);
        return $st->fetch() ?: null;
    }

    private static function checkWardInput(array $in): array
    {
        $name     = self::cleanName((string)($in['name'] ?? ''));
        $rawPhone = trim((string)($in['ward_phone'] ?? ''));
        $phone    = $rawPhone === '' ? '' : User::normalisePhone($rawPhone);

        $errors = [];
        if (mb_strlen($name) < 2 || mb_strlen($name) > 60) {
            $errors['name'] = 'mng.err.ward_name';
        }
        if ($rawPhone !== '' && $phone === '') {
            $errors['ward_phone'] = 'mng.err.phone';
        }
        return [$name, $phone === '' ? null : $phone, $errors];
    }

    public static function addWard(PDO $pdo, int $hospitalId, array $in): array
    {
        [$name, $phone, $errors] = self::checkWardInput($in);
        $typeId = (int)($in['ward_type_id'] ?? 0);
        $t = $pdo->prepare('SELECT 1 FROM ward_types WHERE ward_type_id = ?');
        $t->execute([$typeId]);
        if (!$t->fetchColumn()) {
            $errors['ward_type_id'] = 'mng.err.ward_type';
        }
        if ($errors) {
            return ['ok' => false, 'errors' => $errors];
        }

        return self::atomic($pdo, function () use ($pdo, $hospitalId, $typeId, $name, $phone) {
            $dup = $pdo->prepare('SELECT 1 FROM wards WHERE hospital_id = ? AND name = ?');
            $dup->execute([$hospitalId, $name]);
            if ($dup->fetchColumn()) {
                return self::fail('name', 'mng.err.ward_taken');
            }
            $pdo->prepare('INSERT INTO wards (hospital_id, ward_type_id, name, phone) VALUES (?, ?, ?, ?)')
                ->execute([$hospitalId, $typeId, $name, $phone]);
            $id = (int)$pdo->lastInsertId();
            logAction($pdo, 'ward_add', 'wards', $id, null, $name);
            return ['ok' => true, 'key' => 'mng.ok.ward_added', 'ward_id' => $id];
        });
    }

    public static function updateWard(PDO $pdo, int $hospitalId, int $wardId, array $in): array
    {
        [$name, $phone, $errors] = self::checkWardInput($in);
        if ($errors) {
            return ['ok' => false, 'errors' => $errors];
        }
        return self::atomic($pdo, function () use ($pdo, $hospitalId, $wardId, $name, $phone) {
            $w = self::lockWard($pdo, $hospitalId, $wardId);
            if (!$w) {
                return self::fail('form', 'admin.err.notfound');
            }
            $dup = $pdo->prepare('SELECT 1 FROM wards WHERE hospital_id = ? AND name = ? AND ward_id <> ?');
            $dup->execute([$hospitalId, $name, $wardId]);
            if ($dup->fetchColumn()) {
                return self::fail('name', 'mng.err.ward_taken');
            }
            $pdo->prepare('UPDATE wards SET name = ?, phone = ? WHERE ward_id = ?')->execute([$name, $phone, $wardId]);
            logAction($pdo, 'ward_edit', 'wards', $wardId, $w['name'], $name);
            return ['ok' => true, 'key' => 'mng.ok.ward_saved'];
        });
    }

    // Switching a ward off hides it from the Bed Board, search and ambulance matching.
    // Not allowed while a patient is in one of its beds or an ambulance is holding one.
    public static function setWardActive(PDO $pdo, int $hospitalId, int $wardId, bool $active): array
    {
        return self::atomic($pdo, function () use ($pdo, $hospitalId, $wardId, $active) {
            $w = self::lockWard($pdo, $hospitalId, $wardId);
            if (!$w) {
                return self::fail('form', 'admin.err.notfound');
            }
            if (!$active) {
                $busy = $pdo->prepare("SELECT COUNT(*) FROM beds WHERE ward_id = ? AND is_active = 1
                                       AND status IN ('occupied', 'held') FOR UPDATE");
                $busy->execute([$wardId]);
                if ((int)$busy->fetchColumn() > 0) {
                    return self::fail('form', 'mng.err.ward_busy');
                }
            }
            $pdo->prepare('UPDATE wards SET is_active = ? WHERE ward_id = ?')->execute([$active ? 1 : 0, $wardId]);
            logAction($pdo, $active ? 'ward_on' : 'ward_off', 'wards', $wardId, $w['is_active'], $active ? '1' : '0');
            return ['ok' => true, 'key' => $active ? 'mng.ok.ward_on' : 'mng.ok.ward_off'];
        });
    }

    // ======================================================================
    // 3. Beds (manage/ward.php)
    // ======================================================================

    public static function beds(PDO $pdo, int $hospitalId, int $wardId): array
    {
        $st = $pdo->prepare('SELECT b.bed_id, b.label, b.qr_code, b.status, b.is_active
                             FROM beds b JOIN wards w ON w.ward_id = b.ward_id
                             WHERE b.ward_id = ? AND w.hospital_id = ?
                             ORDER BY b.is_active DESC, b.bed_id');
        $st->execute([$wardId, $hospitalId]);
        $beds = $st->fetchAll();
        // Bed1, Bed2 … Bed10 in number order (not Bed1, Bed10, Bed2)
        usort($beds, fn($a, $b) => ($b['is_active'] <=> $a['is_active']) ?: strnatcasecmp($a['label'], $b['label']));
        return $beds;
    }

    // Adds $count beds called Bed{n}, carrying on from the highest number already used in this ward
    // (removed beds count too, because a label can only be used once per ward).
    public static function addBeds(PDO $pdo, int $hospitalId, int $wardId, int $count): array
    {
        if ($count < 1 || $count > self::MAX_NEW_BEDS) {
            return self::fail('count', 'mng.err.count');
        }
        return self::atomic($pdo, function () use ($pdo, $hospitalId, $wardId, $count) {
            $w = self::lockWard($pdo, $hospitalId, $wardId);
            if (!$w) {
                return self::fail('form', 'admin.err.notfound');
            }
            $labels = $pdo->prepare('SELECT label FROM beds WHERE ward_id = ?');
            $labels->execute([$wardId]);
            $next = 1;
            foreach ($labels->fetchAll(PDO::FETCH_COLUMN) as $label) {
                if (preg_match('/^Bed\s*(\d+)$/i', $label, $m)) {
                    $next = max($next, (int)$m[1] + 1);
                }
            }
            $ins = $pdo->prepare("INSERT INTO beds (ward_id, label, qr_code, status, updated_by)
                                  VALUES (?, ?, ?, 'free', ?)");
            for ($i = 0; $i < $count; $i++) {
                $ins->execute([$wardId, 'Bed' . ($next + $i), bin2hex(random_bytes(16)), $_SESSION['user_id'] ?? null]);
            }
            logAction($pdo, 'beds_add', 'wards', $wardId, null, (string)$count,
                      ['from' => 'Bed' . $next, 'to' => 'Bed' . ($next + $count - 1)]);
            return ['ok' => true, 'key' => $count === 1 ? 'mng.ok.beds_added.one' : 'mng.ok.beds_added.other', 'n' => $count];
        });
    }

    public static function renameBed(PDO $pdo, int $hospitalId, int $bedId, string $label): array
    {
        $label = self::cleanName($label);
        if (mb_strlen($label) < 1 || mb_strlen($label) > 20) {
            return self::fail("label_$bedId", 'mng.err.bed_label');
        }
        return self::atomic($pdo, function () use ($pdo, $hospitalId, $bedId, $label) {
            $b = self::lockBed($pdo, $hospitalId, $bedId);
            if (!$b) {
                return self::fail('form', 'admin.err.notfound');
            }
            if ($b['label'] === $label) {
                return ['ok' => true, 'key' => 'mng.ok.bed_saved'];
            }
            $dup = $pdo->prepare('SELECT 1 FROM beds WHERE ward_id = ? AND label = ? AND bed_id <> ?');
            $dup->execute([$b['ward_id'], $label, $bedId]);
            if ($dup->fetchColumn()) {
                return self::fail("label_$bedId", 'mng.err.bed_taken');
            }
            $pdo->prepare('UPDATE beds SET label = ? WHERE bed_id = ?')->execute([$label, $bedId]);
            logAction($pdo, 'bed_rename', 'beds', $bedId, $b['label'], $label);
            return ['ok' => true, 'key' => 'mng.ok.bed_saved'];
        });
    }

    // Remove = switch off (the bed's history stays). Never while a patient is in it or an ambulance holds it.
    public static function setBedActive(PDO $pdo, int $hospitalId, int $bedId, bool $active): array
    {
        return self::atomic($pdo, function () use ($pdo, $hospitalId, $bedId, $active) {
            $b = self::lockBed($pdo, $hospitalId, $bedId);
            if (!$b) {
                return self::fail('form', 'admin.err.notfound');
            }
            if (!$active && in_array($b['status'], ['occupied', 'held'], true)) {
                return self::fail('form', $b['status'] === 'held' ? 'mng.err.bed_held' : 'mng.err.bed_occupied');
            }
            // A bed that comes back is set to "cleaning", so a nurse checks it before it shows as free.
            $pdo->prepare($active ? "UPDATE beds SET is_active = 1, status = 'cleaning', updated_by = ? WHERE bed_id = ?"
                                  : 'UPDATE beds SET is_active = 0, updated_by = ? WHERE bed_id = ?')
                ->execute([$_SESSION['user_id'] ?? null, $bedId]);
            if ($active && $b['status'] !== 'cleaning') {        // keep the bed's status history complete
                $pdo->prepare("INSERT INTO bed_updates (bed_id, old_status, new_status, source, updated_by)
                               VALUES (?, ?, 'cleaning', 'system', ?)")
                    ->execute([$bedId, $b['status'], $_SESSION['user_id'] ?? null]);
            }
            logAction($pdo, $active ? 'bed_restore' : 'bed_remove', 'beds', $bedId, $b['is_active'], $active ? '1' : '0');
            return ['ok' => true, 'key' => $active ? 'mng.ok.bed_restored' : 'mng.ok.bed_removed'];
        });
    }
}
