<?php
// admin/approvals.php (Mimi): accounts and hospitals waiting for a system admin to approve them
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/i18n.php';
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../classes/User.php';
requireRole(['system_admin']);

// 1. A button was clicked: do the action, remember the result, then reload with GET
//    (Post/Redirect/Get: refreshing the page will not approve twice)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    checkCsrf();
    $id = (int)($_POST['id'] ?? 0);
    $_SESSION['flash'] = match ($_POST['action'] ?? '') {
        'approve_user'     => User::approve($pdo, $id),
        'approve_hospital' => User::approveHospital($pdo, $id),
        default            => ['ok' => false, 'key' => 'admin.err.denied'],
    };
    header('Location: /bedlink/admin/approvals.php');
    exit;
}

// 2. Show the message from the last click once, then forget it
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

// 3. What is waiting?
$users     = User::pendingApprovals($pdo);
$hospitals = User::pendingHospitals($pdo);

$pageTitle = t('admin.approvals.title');
$bodyClass = 'page-admin';
require __DIR__ . '/../includes/header.php';
?>
<main class="admin-page">
  <h1><?= e(t('admin.approvals.title')) ?></h1>

  <?php if ($flash): ?>
    <p class="admin-flash admin-flash--<?= $flash['ok'] ? 'ok' : 'err' ?>" role="status">
      <?= e(t($flash['key'])) ?>
    </p>
  <?php endif; ?>

  <!-- Accounts waiting -->
  <section class="admin-panel">
    <h2><?= e(t('admin.approvals.users')) ?> <span class="admin-count"><?= count($users) ?></span></h2>

    <?php if (!$users): ?>
      <p class="admin-empty"><?= e(t('admin.approvals.none_users')) ?></p>
    <?php else: ?>
      <div class="admin-table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th><?= e(t('admin.col.name')) ?></th>
              <th><?= e(t('admin.col.email')) ?></th>
              <th><?= e(t('admin.col.phone')) ?></th>
              <th><?= e(t('admin.col.role')) ?></th>
              <th><?= e(t('admin.col.workplace')) ?></th>
              <th><?= e(t('admin.col.requested')) ?></th>
              <th><span class="sr-only"><?= e(t('admin.col.action')) ?></span></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($users as $u): ?>
              <tr>
                <td><?= e($u['full_name']) ?></td>
                <td><?= e($u['email']) ?></td>
                <td><?= e($u['phone']) ?></td>
                <td><?= e(t('role.' . $u['role'])) ?></td>
                <td><?= e($u['hospital_name'] ?? $u['organisation'] ?? $u['unit_name'] ?? '-') ?></td>
                <td><?= e(date('j M Y', strtotime($u['created_at']))) ?></td>
                <td>
                  <form method="post">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="approve_user">
                    <input type="hidden" name="id" value="<?= (int)$u['user_id'] ?>">
                    <button class="btn btn--primary admin-btn"><?= e(t('admin.btn.approve')) ?></button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </section>

  <!-- Hospitals waiting -->
  <section class="admin-panel">
    <h2><?= e(t('admin.approvals.hospitals')) ?> <span class="admin-count"><?= count($hospitals) ?></span></h2>

    <?php if (!$hospitals): ?>
      <p class="admin-empty"><?= e(t('admin.approvals.none_hospitals')) ?></p>
    <?php else: ?>
      <div class="admin-table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th><?= e(t('admin.col.hospital')) ?></th>
              <th><?= e(t('admin.col.town')) ?></th>
              <th><?= e(t('admin.col.region')) ?></th>
              <th><?= e(t('admin.col.level')) ?></th>
              <th><?= e(t('admin.col.ownership')) ?></th>
              <th><?= e(t('admin.col.requested')) ?></th>
              <th><span class="sr-only"><?= e(t('admin.col.action')) ?></span></th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($hospitals as $h): ?>
              <tr>
                <td><?= e($h['name']) ?></td>
                <td><?= e($h['town']) ?></td>
                <td><?= e($h['region_name']) ?></td>
                <td><?= e($h['level']) ?></td>
                <td><?= e($h['ownership']) ?></td>
                <td><?= e(date('j M Y', strtotime($h['created_at']))) ?></td>
                <td>
                  <form method="post">
                    <?= csrfField() ?>
                    <input type="hidden" name="action" value="approve_hospital">
                    <input type="hidden" name="id" value="<?= (int)$h['hospital_id'] ?>">
                    <button class="btn btn--primary admin-btn"><?= e(t('admin.btn.approve')) ?></button>
                  </form>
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