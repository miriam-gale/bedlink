<?php
// admin/users.php (Miriam): search every account, then change role, unlock, disable or enable it
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/User.php';
requireRole(['system_admin']);

// Same list as User::ALL_ROLES. User.php checks it again, so a fake role is always refused.
$roles = ['registered_user', 'ambulance_crew', 'dispatcher', 'community_driver', 'ward_nurse', 'doctor',
          'blood_bank', 'midwife', 'hospital_admin', 'coordinator', 'nbs_officer', 'analyst', 'system_admin'];

$q = trim($_GET['q'] ?? '');                                   // the search box

// 1. A button was clicked: do it, remember the result, reload with GET (Post/Redirect/Get)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $id = (int)($_POST['id'] ?? 0);
    $_SESSION['flash'] = match ($_POST['action'] ?? '') {
        'role'    => User::setRole($pdo, $id, $_POST['role'] ?? '',
                         ($_POST['hospital_id'] ?? '') !== '' ? (int)$_POST['hospital_id'] : null,
                         ($_POST['region_id'] ?? '') !== '' ? (int)$_POST['region_id'] : null),
        'unlock'  => User::unlock($pdo, $id),
        'disable' => User::disable($pdo, $id),
        'enable'  => User::enable($pdo, $id),
        default   => ['ok' => false, 'key' => 'admin.err.denied'],
    };
    header('Location: /bedlink/admin/users.php' . ($q !== '' ? '?q=' . urlencode($q) : ''));
    exit;
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// 2. The list (User.php limits it to 100 and makes the search safe)
$users = User::listUsers($pdo, $q);

// 3. "Change role" opens a small panel for ONE user (?edit=ID)
$edit = null;
if (isset($_GET['edit'])) {
    $st = $pdo->prepare('SELECT user_id, full_name, role, hospital_id, region_id FROM users WHERE user_id = ?');
    $st->execute([(int)$_GET['edit']]);
    $edit = $st->fetch() ?: null;
}
$hospitals = $edit ? $pdo->query('SELECT hospital_id, name FROM hospitals WHERE is_approved = 1 AND is_active = 1 ORDER BY name')->fetchAll() : [];
$regions   = $edit ? $pdo->query('SELECT region_id, name FROM regions ORDER BY name')->fetchAll() : [];

$me = (int)$_SESSION['user_id'];
$back = '/bedlink/admin/users.php' . ($q !== '' ? '?q=' . urlencode($q) : '');

$pageTitle = t('admin.users.title');
$bodyClass = 'page-admin';
require __DIR__ . '/../includes/header.php';
?>
<main class="admin-page">
  <h1><?= e(t('admin.users.title')) ?></h1>

  <?php if ($flash): ?>
    <p class="admin-flash admin-flash--<?= $flash['ok'] ? 'ok' : 'err' ?>" role="status"><?= e(t($flash['key'])) ?></p>
  <?php endif; ?>

  <!-- Search -->
  <form method="get" class="admin-search" role="search">
    <label for="q" class="sr-only"><?= e(t('admin.users.search')) ?></label>
    <input id="q" name="q" type="search" value="<?= e($q) ?>" placeholder="<?= e(t('admin.users.search_ph')) ?>">
    <button class="btn btn--primary admin-btn"><?= e(t('admin.users.search')) ?></button>
  </form>

  <!-- Change role panel (only when ?edit=ID) -->
  <?php if ($edit): ?>
    <section class="admin-panel admin-edit">
      <h2><?= e(t('admin.users.change_role', ['name' => $edit['full_name']])) ?></h2>
      <form method="post" action="<?= e($back) ?>" class="admin-edit__form">
        <?= csrfField() ?>
        <input type="hidden" name="action" value="role">
        <input type="hidden" name="id" value="<?= (int)$edit['user_id'] ?>">

        <label><?= e(t('admin.col.role')) ?>
          <select name="role">
            <?php foreach ($roles as $r): ?>
              <option value="<?= e($r) ?>" <?= $r === $edit['role'] ? 'selected' : '' ?>><?= e(t('role.' . $r)) ?></option>
            <?php endforeach; ?>
          </select>
        </label>

        <label><?= e(t('admin.col.hospital')) ?> <small>(<?= e(t('admin.users.hospital_hint')) ?>)</small>
          <select name="hospital_id">
            <option value="">-</option>
            <?php foreach ($hospitals as $h): ?>
              <option value="<?= (int)$h['hospital_id'] ?>" <?= (int)$h['hospital_id'] === (int)$edit['hospital_id'] ? 'selected' : '' ?>><?= e($h['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>

        <label><?= e(t('admin.col.region')) ?> <small>(<?= e(t('admin.users.region_hint')) ?>)</small>
          <select name="region_id">
            <option value="">-</option>
            <?php foreach ($regions as $r): ?>
              <option value="<?= (int)$r['region_id'] ?>" <?= (int)$r['region_id'] === (int)$edit['region_id'] ? 'selected' : '' ?>><?= e($r['name']) ?></option>
            <?php endforeach; ?>
          </select>
        </label>

        <div class="admin-edit__buttons">
          <button class="btn btn--primary admin-btn"><?= e(t('admin.btn.save')) ?></button>
          <a class="btn admin-btn" href="<?= e($back) ?>"><?= e(t('ui.cancel')) ?></a>
        </div>
      </form>
    </section>
  <?php endif; ?>

  <!-- All accounts -->
  <section class="admin-panel">
    <h2><?= e(t('admin.users.list')) ?> <span class="admin-count"><?= count($users) ?></span></h2>

    <?php if (!$users): ?>
      <p class="admin-empty"><?= e(t('admin.users.none')) ?></p>
    <?php else: ?>
      <div class="admin-table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th><?= e(t('admin.col.name')) ?></th>
              <th><?= e(t('admin.col.email')) ?></th>
              <th><?= e(t('admin.col.role')) ?></th>
              <th><?= e(t('admin.col.workplace')) ?></th>
              <th><?= e(t('admin.col.status')) ?></th>
              <th><?= e(t('admin.col.last_login')) ?></th>
              <th><span class="sr-only"><?= e(t('admin.col.action')) ?></span></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($users as $u): $uid = (int)$u['user_id']; ?>
              <tr>
                <td><?= e($u['full_name']) ?><?= $uid === $me ? ' <span class="admin-tag">' . e(t('admin.users.you')) . '</span>' : '' ?></td>
                <td><?= e($u['email']) ?></td>
                <td><?= e(t('role.' . $u['role'])) ?></td>
                <td><?= e($u['hospital_name'] ?? '-') ?></td>
                <td>
                  <?php if (!$u['is_active']): ?>
                    <span class="admin-status admin-status--off"><?= e(t('admin.status.disabled')) ?></span>
                  <?php elseif ($u['is_locked']): ?>
                    <span class="admin-status admin-status--warn"><?= e(t('admin.status.locked')) ?></span>
                  <?php elseif (!$u['is_approved']): ?>
                    <span class="admin-status admin-status--warn"><?= e(t('admin.status.pending')) ?></span>
                  <?php else: ?>
                    <span class="admin-status admin-status--ok"><?= e(t('admin.status.active')) ?></span>
                  <?php endif; ?>
                </td>
                <td><?= $u['last_login_at'] ? e(date('j M Y, H:i', strtotime($u['last_login_at']))) : '-' ?></td>
                <td class="admin-actions">
                  <?php if ($uid !== $me): ?>
                    <a class="btn admin-btn" href="?<?= e(http_build_query(['q' => $q, 'edit' => $uid])) ?>"><?= e(t('admin.btn.role')) ?></a>

                    <?php if ($u['is_locked']): ?>
                      <form method="post" action="<?= e($back) ?>">
                        <?= csrfField() ?>
                        <input type="hidden" name="action" value="unlock">
                        <input type="hidden" name="id" value="<?= $uid ?>">
                        <button class="btn admin-btn"><?= e(t('admin.btn.unlock')) ?></button>
                      </form>
                    <?php endif; ?>

                    <form method="post" action="<?= e($back) ?>">
                      <?= csrfField() ?>
                      <input type="hidden" name="action" value="<?= $u['is_active'] ? 'disable' : 'enable' ?>">
                      <input type="hidden" name="id" value="<?= $uid ?>">
                      <button class="btn admin-btn <?= $u['is_active'] ? 'btn--danger' : '' ?>">
                        <?= e(t($u['is_active'] ? 'admin.btn.disable' : 'admin.btn.enable')) ?>
                      </button>
                    </form>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>
</main>
<?php require __DIR__ . '/../includes/footer.php'; ?>