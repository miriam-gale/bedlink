<?php
// classes/User.php — login, lockout and password rehash (Recipe 2.4) + admin actions (Recipe 2.6)
// Needs setting() from includes/functions.php. Limits come from config/settings.json.
class User
{
    // Lockout columns on the users table. If your schema.sql names them differently,
    // change these two lines and nothing else.
    private const COL_FAILED = 'failed_logins';
    private const COL_LOCKED = 'locked_until';

    // A real bcrypt hash, only used to make "no such email" take as long as "wrong password".
    private const DUMMY_HASH = '$2y$10$76G3C44oJDJUzQOI7PrZCO/hhFGzDe8Kq/iLEyg/HO5iJT1xkuJq2';

    /**
     * @return array ['ok' => true, 'user' => row]
     *            or ['ok' => false, 'code' => 'BAD_LOGIN' | 'LOCKED' | 'PENDING', 'minutes' => int]
     * Same answer for a wrong email and a wrong password, so nobody can discover which emails exist.
     */
    public static function login(PDO $pdo, string $email, string $password): array
    {
        $maxFails = max(1, (int)setting('login_max_failures', 5));
        $lockMins = max(1, (int)setting('login_lockout_minutes', 15));
        $failed   = self::COL_FAILED;
        $locked   = self::COL_LOCKED;

        // Column names above are constants (not user input), so building the SQL string is safe.
        $stmt = $pdo->prepare(
            "SELECT *,
                    ($locked IS NOT NULL AND $locked > NOW()) AS is_locked,
                    CEIL(TIMESTAMPDIFF(SECOND, NOW(), $locked) / 60) AS lock_minutes
             FROM users WHERE email = ? LIMIT 1"
        );
        $stmt->execute([$email]);
        $u = $stmt->fetch();

        if (!$u) {
            password_verify($password, self::DUMMY_HASH);          // burn the same time as a real check
            return ['ok' => false, 'code' => 'BAD_LOGIN'];
        }

        // Locked: refuse even if the password is right.
        if ((int)$u['is_locked'] === 1) {
            return ['ok' => false, 'code' => 'LOCKED', 'minutes' => max(1, (int)$u['lock_minutes'])];
        }

        // An old lock has run out: start counting from zero again.
        $fails = (int)$u[$failed];
        if ($u[$locked] !== null) {
            $pdo->prepare("UPDATE users SET $failed = 0, $locked = NULL WHERE user_id = ?")
                ->execute([$u['user_id']]);
            $fails = 0;
        }

        // Wrong password: count it, and lock on the 5th miss.
        if (!password_verify($password, $u['password_hash'])) {
            $fails++;
            if ($fails >= $maxFails) {
                $pdo->prepare("UPDATE users SET $failed = ?, $locked = NOW() + INTERVAL ? MINUTE WHERE user_id = ?")
                    ->execute([$fails, $lockMins, $u['user_id']]);
                return ['ok' => false, 'code' => 'LOCKED', 'minutes' => $lockMins];
            }
            $pdo->prepare("UPDATE users SET $failed = ? WHERE user_id = ?")->execute([$fails, $u['user_id']]);
            return ['ok' => false, 'code' => 'BAD_LOGIN'];
        }

        // Password is right: clear the counter, and upgrade the hash if PHP's default got stronger.
        $pdo->prepare("UPDATE users SET $failed = 0, $locked = NULL WHERE user_id = ?")->execute([$u['user_id']]);
        if (password_needs_rehash($u['password_hash'], PASSWORD_DEFAULT)) {
            $pdo->prepare('UPDATE users SET password_hash = ? WHERE user_id = ?')
                ->execute([password_hash($password, PASSWORD_DEFAULT), $u['user_id']]);
        }

        // Disabled by an admin (is_active = 0), or still waiting for approval (is_approved = 0).
        // Only said AFTER the password is right, so nobody can probe which emails exist.
        if (!(int)$u['is_active']) {
            return ['ok' => false, 'code' => 'INACTIVE'];
        }
        if (!(int)$u['is_approved']) {
            return ['ok' => false, 'code' => 'PENDING'];
        }
        $pdo->prepare('UPDATE users SET last_login_at = NOW() WHERE user_id = ?')->execute([$u['user_id']]);

        unset($u['password_hash'], $u['otp_hash'], $u['is_locked'], $u['lock_minutes']);   // never pass secrets around
        return ['ok' => true, 'user' => $u];
    }

    // ======================================================================
    // Admin actions (Recipe 2.6). Called from admin/*.php, which already ran requireRole(['system_admin']).
    // Every action returns ['ok' => bool, 'key' => 'admin.ok.…' | 'admin.err.…'] so a page can show t($result['key']).
    // The change and its audit row are saved together in one transaction (all or nothing).
    // ======================================================================

    private const HOSPITAL_ROLES = ['ward_nurse', 'doctor', 'blood_bank', 'hospital_admin'];
    private const ALL_ROLES = ['registered_user', 'ambulance_crew', 'dispatcher', 'community_driver',
                               'ward_nurse', 'doctor', 'blood_bank', 'midwife', 'hospital_admin',
                               'coordinator', 'nbs_officer', 'analyst', 'system_admin'];

    private static function result(bool $ok, string $key): array
    {
        return ['ok' => $ok, 'key' => $key];
    }

    // A second lock on the door: even if a page forgets requireRole(), these methods refuse.
    private static function isAdmin(): bool
    {
        return ($_SESSION['role'] ?? '') === 'system_admin';
    }

    // Runs $work inside a transaction. Commit if it says ok, roll back if not or if anything throws.
    private static function atomic(PDO $pdo, callable $work): array
    {
        $pdo->beginTransaction();
        try {
            $out = $work();
            if ($out['ok']) {
                $pdo->commit();
            } else {
                $pdo->rollBack();
            }
            return $out;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    // Reads one user and locks the row, so two admins can't change the same account at once.
    private static function lockUser(PDO $pdo, int $userId): ?array
    {
        $st = $pdo->prepare('SELECT user_id, role, hospital_id, region_id, is_approved, is_active
                             FROM users WHERE user_id = ? FOR UPDATE');
        $st->execute([$userId]);
        return $st->fetch() ?: null;
    }

    // Work accounts waiting for approval (approvals.php, first table).
    public static function pendingApprovals(PDO $pdo): array
    {
        if (!self::isAdmin()) {
            return [];
        }
        return $pdo->query(
            "SELECT u.user_id, u.full_name, u.email, u.phone, u.role, u.organisation, u.unit_name,
                    u.created_at, h.name AS hospital_name
             FROM users u LEFT JOIN hospitals h ON h.hospital_id = u.hospital_id
             WHERE u.is_approved = 0 AND u.is_active = 1
             ORDER BY u.created_at"
        )->fetchAll();
    }

    // Hospitals waiting for approval (approvals.php, second table).
    public static function pendingHospitals(PDO $pdo): array
    {
        if (!self::isAdmin()) {
            return [];
        }
        return $pdo->query(
            "SELECT h.hospital_id, h.name, h.town, h.level, h.ownership, r.name AS region_name, h.created_at
             FROM hospitals h JOIN regions r ON r.region_id = h.region_id
             WHERE h.is_approved = 0 AND h.is_active = 1
             ORDER BY h.created_at"
        )->fetchAll();
    }

    // Every account, newest search first (users.php). $search matches name, email or phone.
    public static function listUsers(PDO $pdo, string $search = '', int $limit = 100): array
    {
        if (!self::isAdmin()) {
            return [];
        }
        $limit = max(1, min(500, $limit));                 // an int I clamped myself, so safe to write into LIMIT
        $q     = trim($search);
        $like  = '%' . addcslashes($q, '%_\\') . '%';      // a typed % or _ must not act as a wildcard
        $st = $pdo->prepare(
            "SELECT u.user_id, u.full_name, u.email, u.phone, u.role, u.is_approved, u.is_active,
                    u.failed_logins, (u.locked_until IS NOT NULL AND u.locked_until > NOW()) AS is_locked,
                    u.last_login_at, h.name AS hospital_name
             FROM users u LEFT JOIN hospitals h ON h.hospital_id = u.hospital_id
             WHERE (? = '' OR u.full_name LIKE ? OR u.email LIKE ? OR u.phone LIKE ?)
             ORDER BY u.full_name
             LIMIT $limit"
        );
        $st->execute([$q, $like, $like, $like]);
        return $st->fetchAll();
    }

    public static function approve(PDO $pdo, int $userId): array
    {
        if (!self::isAdmin()) {
            return self::result(false, 'admin.err.denied');
        }
        return self::atomic($pdo, function () use ($pdo, $userId) {
            $u = self::lockUser($pdo, $userId);
            if (!$u) {
                return self::result(false, 'admin.err.notfound');
            }
            if ((int)$u['is_approved'] === 1) {
                return self::result(false, 'admin.err.already');
            }
            $pdo->prepare('UPDATE users SET is_approved = 1 WHERE user_id = ?')->execute([$userId]);
            logAction($pdo, 'user_approve', 'users', $userId, '0', '1');
            return self::result(true, 'admin.ok.approved');
        });
    }

    public static function approveHospital(PDO $pdo, int $hospitalId): array
    {
        if (!self::isAdmin()) {
            return self::result(false, 'admin.err.denied');
        }
        return self::atomic($pdo, function () use ($pdo, $hospitalId) {
            $st = $pdo->prepare('SELECT hospital_id, is_approved FROM hospitals WHERE hospital_id = ? FOR UPDATE');
            $st->execute([$hospitalId]);
            $h = $st->fetch();
            if (!$h) {
                return self::result(false, 'admin.err.notfound');
            }
            if ((int)$h['is_approved'] === 1) {
                return self::result(false, 'admin.err.already');
            }
            $pdo->prepare('UPDATE hospitals SET is_approved = 1 WHERE hospital_id = ?')->execute([$hospitalId]);
            logAction($pdo, 'hospital_approve', 'hospitals', $hospitalId, '0', '1');
            return self::result(true, 'admin.ok.hospital_approved');
        });
    }

    // Change a role. Hospital roles need an approved hospital; coordinators need a region.
    public static function setRole(PDO $pdo, int $userId, string $role, ?int $hospitalId = null, ?int $regionId = null): array
    {
        if (!self::isAdmin()) {
            return self::result(false, 'admin.err.denied');
        }
        if (!in_array($role, self::ALL_ROLES, true)) {             // role comes from a fixed list, never trusted
            return self::result(false, 'admin.err.role');
        }
        if ($userId === (int)($_SESSION['user_id'] ?? 0)) {        // an admin can't lock themselves out
            return self::result(false, 'admin.err.self');
        }
        $needsHospital = in_array($role, self::HOSPITAL_ROLES, true);
        if (!$needsHospital) {
            $hospitalId = null;
        }
        if ($role !== 'coordinator') {
            $regionId = null;
        }

        return self::atomic($pdo, function () use ($pdo, $userId, $role, $hospitalId, $regionId, $needsHospital) {
            $u = self::lockUser($pdo, $userId);
            if (!$u) {
                return self::result(false, 'admin.err.notfound');
            }
            if ($needsHospital) {
                $h = $pdo->prepare('SELECT 1 FROM hospitals WHERE hospital_id = ? AND is_approved = 1 AND is_active = 1');
                $h->execute([(int)$hospitalId]);
                if (!$hospitalId || !$h->fetchColumn()) {
                    return self::result(false, 'admin.err.hospital');
                }
            }
            if ($role === 'coordinator') {
                $r = $pdo->prepare('SELECT 1 FROM regions WHERE region_id = ?');
                $r->execute([(int)$regionId]);
                if (!$regionId || !$r->fetchColumn()) {
                    return self::result(false, 'admin.err.region');
                }
            }
            if ($u['role'] === $role && (int)$u['hospital_id'] === (int)$hospitalId && (int)$u['region_id'] === (int)$regionId) {
                return self::result(false, 'admin.err.already');
            }
            $pdo->prepare('UPDATE users SET role = ?, hospital_id = ?, region_id = ? WHERE user_id = ?')
                ->execute([$role, $hospitalId, $regionId, $userId]);
            logAction($pdo, 'user_role', 'users', $userId, $u['role'], $role,
                      ['hospital_id' => $hospitalId, 'region_id' => $regionId]);
            return self::result(true, 'admin.ok.role');
        });
    }

    // Clears the 5-wrong-passwords lock.
    public static function unlock(PDO $pdo, int $userId): array
    {
        if (!self::isAdmin()) {
            return self::result(false, 'admin.err.denied');
        }
        return self::atomic($pdo, function () use ($pdo, $userId) {
            if (!self::lockUser($pdo, $userId)) {
                return self::result(false, 'admin.err.notfound');
            }
            $failed = self::COL_FAILED;
            $locked = self::COL_LOCKED;
            $pdo->prepare("UPDATE users SET $failed = 0, $locked = NULL WHERE user_id = ?")->execute([$userId]);
            logAction($pdo, 'user_unlock', 'users', $userId, 'locked', 'unlocked');
            return self::result(true, 'admin.ok.unlocked');
        });
    }

    public static function disable(PDO $pdo, int $userId): array
    {
        return self::setActive($pdo, $userId, false);
    }

    public static function enable(PDO $pdo, int $userId): array
    {
        return self::setActive($pdo, $userId, true);
    }

    private static function setActive(PDO $pdo, int $userId, bool $active): array
    {
        if (!self::isAdmin()) {
            return self::result(false, 'admin.err.denied');
        }
        if (!$active && $userId === (int)($_SESSION['user_id'] ?? 0)) {   // can't disable yourself
            return self::result(false, 'admin.err.self');
        }
        return self::atomic($pdo, function () use ($pdo, $userId, $active) {
            $u = self::lockUser($pdo, $userId);
            if (!$u) {
                return self::result(false, 'admin.err.notfound');
            }
            if ((int)$u['is_active'] === ($active ? 1 : 0)) {
                return self::result(false, 'admin.err.already');
            }
            $pdo->prepare('UPDATE users SET is_active = ? WHERE user_id = ?')->execute([$active ? 1 : 0, $userId]);
            logAction($pdo, $active ? 'user_enable' : 'user_disable', 'users', $userId,
                      $active ? '0' : '1', $active ? '1' : '0');
            return self::result(true, $active ? 'admin.ok.enabled' : 'admin.ok.disabled');
        });
    }
}
