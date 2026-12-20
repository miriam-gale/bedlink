<?php
// classes/Account.php (Mimi): the "My account" page (account/index.php).
// A logged-in person changes THEIR OWN details only: the user id always comes from the session,
// never from the form. Every method returns
//   ['ok' => true, 'key' => 'acc.ok.…']   or   ['ok' => false, 'errors' => ['field' => 'acc.err.…']]
// so the page can show t($key). Needs User.php (for normalisePhone) and logAction() from functions.php.
class Account
{
    // Everyone who can log in may open their account page.
    public const ROLES = ['registered_user', 'ambulance_crew', 'dispatcher', 'community_driver',
                          'ward_nurse', 'doctor', 'blood_bank', 'midwife', 'hospital_admin',
                          'coordinator', 'nbs_officer', 'analyst', 'system_admin'];

    public const BLOOD_GROUPS = ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'];
    public const MAX_CONTACTS = 3;                       // the schema says "max 3"

    private const NAME_RULE = '/^\p{L}[\p{L}\s.\'-]{1,99}$/u';  // same rule as sign up

    // The row for the page. Never the password hash.
    public static function get(PDO $pdo, int $userId): ?array
    {
        $st = $pdo->prepare(
            'SELECT u.user_id, u.full_name, u.email, u.phone, u.role, u.emergency_contacts,
                    u.blood_group, u.conditions, u.health_consent_at, u.must_change_password,
                    h.name AS hospital_name
             FROM users u LEFT JOIN hospitals h ON h.hospital_id = u.hospital_id
             WHERE u.user_id = ?'
        );
        $st->execute([$userId]);
        $u = $st->fetch();
        if (!$u) {
            return null;
        }
        $u['contacts'] = self::decodeContacts($u['emergency_contacts']);
        unset($u['emergency_contacts']);
        return $u;
    }

    // Saved JSON -> always a clean list of ['name' => .., 'phone' => ..]
    public static function decodeContacts(?string $json): array
    {
        $list = json_decode($json ?? '[]', true);
        if (!is_array($list)) {
            return [];
        }
        $out = [];
        foreach ($list as $c) {
            if (is_array($c) && isset($c['name'], $c['phone'])) {
                $out[] = ['name' => (string)$c['name'], 'phone' => (string)$c['phone']];
            }
        }
        return array_slice($out, 0, self::MAX_CONTACTS);
    }

    // ---------- 1. Name, email, phone ----------
    public static function updateDetails(PDO $pdo, int $userId, array $in): array
    {
        $name  = trim((string)($in['full_name'] ?? ''));
        $email = strtolower(trim((string)($in['email'] ?? '')));
        $phone = User::normalisePhone((string)($in['phone'] ?? ''));

        $errors = [];
        if (!preg_match(self::NAME_RULE, $name)) {
            $errors['full_name'] = 'reg.err.name';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
            $errors['email'] = 'reg.err.email';
        }
        if ($phone === '') {
            $errors['phone'] = 'reg.err.phone';
        }
        if ($errors) {
            return ['ok' => false, 'errors' => $errors];
        }

        try {
            $pdo->beginTransaction();
            $pdo->prepare('UPDATE users SET full_name = ?, email = ?, phone = ? WHERE user_id = ?')
                ->execute([$name, $email, $phone, $userId]);
            logAction($pdo, 'account_details', 'users', $userId, null, null);
            $pdo->commit();
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            if ($e->getCode() === '23000') {             // UNIQUE: someone else already uses it
                return ['ok' => false, 'errors' => ['email' => 'acc.err.taken']];
            }
            throw $e;
        }
        $_SESSION['name'] = $name;                       // the header shows the new name straight away
        return ['ok' => true, 'key' => 'acc.ok.details'];
    }

    // ---------- 2. Emergency contacts (texted by "Get help") ----------
    public static function updateContacts(PDO $pdo, int $userId, array $in): array
    {
        $names  = (array)($in['contact_name'] ?? []);
        $phones = (array)($in['contact_phone'] ?? []);

        $own = $pdo->prepare('SELECT phone FROM users WHERE user_id = ?');
        $own->execute([$userId]);
        $ownPhone = (string)$own->fetchColumn();

        $errors   = [];
        $contacts = [];
        $seen     = [];
        for ($i = 0; $i < self::MAX_CONTACTS; $i++) {
            $name     = trim((string)($names[$i] ?? ''));
            $rawPhone = trim((string)($phones[$i] ?? ''));
            if ($name === '' && $rawPhone === '') {
                continue;                                // an empty row is fine: it is skipped
            }
            $phone = User::normalisePhone($rawPhone);
            if (!preg_match(self::NAME_RULE, $name)) {
                $errors["contact_name_$i"] = 'reg.err.name';
            }
            if ($phone === '') {
                $errors["contact_phone_$i"] = 'reg.err.phone';
            } elseif ($phone === $ownPhone) {
                $errors["contact_phone_$i"] = 'acc.err.contact_self';
            } elseif (isset($seen[$phone])) {
                $errors["contact_phone_$i"] = 'acc.err.contact_twice';
            }
            $seen[$phone] = true;
            $contacts[]   = ['name' => $name, 'phone' => $phone];
        }
        if ($errors) {
            return ['ok' => false, 'errors' => $errors];
        }

        $pdo->beginTransaction();
        try {
            $pdo->prepare('UPDATE users SET emergency_contacts = ? WHERE user_id = ?')
                ->execute([$contacts ? json_encode($contacts, JSON_UNESCAPED_UNICODE) : null, $userId]);
            logAction($pdo, 'account_contacts', 'users', $userId, null, (string)count($contacts));
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
        return ['ok' => true, 'key' => 'acc.ok.contacts'];
    }

    // ---------- 3. Health information (optional, only with consent) ----------
    // "Save" needs the consent tick. "Delete" clears blood group, conditions and the consent date.
    public static function updateHealth(PDO $pdo, int $userId, array $in): array
    {
        $consent = !empty($in['health_consent']);
        $delete  = !empty($in['health_delete']);
        $group   = (string)($in['blood_group'] ?? '');
        $notes   = trim((string)($in['conditions'] ?? ''));

        if (!$delete && !$consent) {                     // filled in but forgot the tick: don't save, and don't delete
            return ['ok' => false, 'errors' => ['health_consent' => 'acc.err.consent']];
        }

        if ($delete) {
            $pdo->beginTransaction();
            try {
                $pdo->prepare('UPDATE users SET blood_group = NULL, conditions = NULL, health_consent_at = NULL
                               WHERE user_id = ?')->execute([$userId]);
                logAction($pdo, 'health_withdraw', 'users', $userId, null, null);   // never log the health data itself
                $pdo->commit();
            } catch (Throwable $e) {
                $pdo->rollBack();
                throw $e;
            }
            return ['ok' => true, 'key' => 'acc.ok.health_removed'];
        }

        $errors = [];
        if ($group !== '' && !in_array($group, self::BLOOD_GROUPS, true)) {
            $errors['blood_group'] = 'acc.err.blood_group';
        }
        if (mb_strlen($notes) > 255) {
            $errors['conditions'] = 'acc.err.conditions';
        }
        if ($errors) {
            return ['ok' => false, 'errors' => $errors];
        }

        $pdo->beginTransaction();
        try {
            $pdo->prepare('UPDATE users SET blood_group = ?, conditions = ?,
                                  health_consent_at = COALESCE(health_consent_at, NOW())
                           WHERE user_id = ?')
                ->execute([$group === '' ? null : $group, $notes === '' ? null : $notes, $userId]);
            logAction($pdo, 'health_update', 'users', $userId, null, null);
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
        return ['ok' => true, 'key' => 'acc.ok.health'];
    }

    // ---------- 4. Change password ----------
    public static function changePassword(PDO $pdo, int $userId, array $in): array
    {
        $current = (string)($in['current_password'] ?? '');
        $new     = (string)($in['new_password'] ?? '');
        $new2    = (string)($in['new_password2'] ?? '');
        $minLen  = max(8, (int)setting('min_password_length', 8));

        $st = $pdo->prepare('SELECT password_hash FROM users WHERE user_id = ?');
        $st->execute([$userId]);
        $hash = (string)$st->fetchColumn();

        if (!password_verify($current, $hash)) {
            // 5 wrong guesses in one session = log out, so nobody at an unlocked phone can keep guessing.
            $_SESSION['pw_fails'] = ($_SESSION['pw_fails'] ?? 0) + 1;
            if ($_SESSION['pw_fails'] >= 5) {
                return ['ok' => false, 'logout' => true, 'errors' => ['current_password' => 'acc.err.current']];
            }
            return ['ok' => false, 'errors' => ['current_password' => 'acc.err.current']];
        }

        $errors = [];
        if (strlen($new) < $minLen || strlen($new) > 72 || !preg_match('/[A-Za-z]/', $new) || !preg_match('/\d/', $new)) {
            $errors['new_password'] = 'reg.err.password';
        } elseif ($new === $current) {
            $errors['new_password'] = 'acc.err.same';
        } elseif ($new !== $new2) {
            $errors['new_password2'] = 'reg.err.match';
        }
        if ($errors) {
            return ['ok' => false, 'errors' => $errors];
        }

        $pdo->beginTransaction();
        try {
            $pdo->prepare('UPDATE users SET password_hash = ?, must_change_password = 0 WHERE user_id = ?')
                ->execute([password_hash($new, PASSWORD_DEFAULT), $userId]);
            logAction($pdo, 'password_change', 'users', $userId, null, null);   // never the password
            $pdo->commit();
        } catch (Throwable $e) {
            $pdo->rollBack();
            throw $e;
        }
        unset($_SESSION['pw_fails']);
        session_regenerate_id(true);                     // new session id after a password change
        $_SESSION['csrf'] = bin2hex(random_bytes(32));   // and a new security token
        return ['ok' => true, 'key' => 'acc.ok.password'];
    }
}
