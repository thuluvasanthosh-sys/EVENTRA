<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');
$me = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        $id = (int)$_POST['delete_id'];
        if ($id !== (int)$me['id']) {
            $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
            flash('success', 'User deleted.');
        } else {
            flash('error', 'You cannot delete your own account.');
        }
    } elseif (isset($_POST['role_id'])) {
        $id = (int)$_POST['role_id'];
        $role = $_POST['role'] === 'admin' ? 'admin' : 'user';
        $pdo->prepare("UPDATE users SET role=? WHERE id=?")->execute([$role, $id]);
        flash('success', 'Role updated.');
    }
    header('Location: ' . u('/admin/users.php')); exit;
}

$users = $pdo->query("SELECT * FROM users ORDER BY created_at DESC")->fetchAll();

$page_title = 'Manage Users — Admin';
include __DIR__ . '/../includes/header.php';
$active = 'users';
?>
<section class="dash">
  <?php include __DIR__ . '/_sidebar.php'; ?>
  <div class="dash-main">
    <h1>Manage users</h1>
    <p class="lead">Promote, demote, or remove users from the platform.</p>
    <div class="table-wrap">
      <table class="data">
        <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Joined</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($users as $u): ?>
          <tr>
            <td>#<?= (int)$u['id'] ?></td>
            <td><?= e($u['name']) ?></td>
            <td><?= e($u['email']) ?></td>
            <td><?= e($u['phone']) ?></td>
            <td><span class="badge badge-<?= $u['role']==='admin'?'admin':'user' ?>"><?= e($u['role']) ?></span></td>
            <td><?= e(date('d M Y', strtotime($u['created_at']))) ?></td>
            <td style="display:flex;gap:6px;flex-wrap:wrap">
              <?php if ((int)$u['id'] !== (int)$me['id']): ?>
              <form method="post">
                <input type="hidden" name="role_id" value="<?= (int)$u['id'] ?>">
                <input type="hidden" name="role" value="<?= $u['role']==='admin'?'user':'admin' ?>">
                <button class="btn btn-secondary btn-sm" type="submit">
                  Make <?= $u['role']==='admin'?'User':'Admin' ?>
                </button>
              </form>
              <form method="post" onsubmit="return confirm('Delete this user and all their bookings?')">
                <input type="hidden" name="delete_id" value="<?= (int)$u['id'] ?>">
                <button class="btn btn-danger btn-sm" type="submit">Delete</button>
              </form>
              <?php else: ?>
                <span style="color:var(--muted);font-size:13px">— You —</span>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
