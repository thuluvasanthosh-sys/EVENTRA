<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $pdo->prepare("DELETE FROM contact_messages WHERE id=?")->execute([(int)$_POST['delete_id']]);
    flash('success', 'Message deleted.');
    header('Location: ' . u('/admin/messages.php')); exit;
}

$msgs = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll();
$page_title = 'Contact Messages — Admin';
include __DIR__ . '/../includes/header.php';
$active = 'messages';
?>
<section class="dash">
  <?php include __DIR__ . '/_sidebar.php'; ?>
  <div class="dash-main">
    <h1>Contact messages</h1>
    <p class="lead">Inbox of guest enquiries from the contact page.</p>
    <div class="panel">
      <?php if (!$msgs): ?>
        <p style="color:var(--muted)">No messages yet.</p>
      <?php else: foreach ($msgs as $m): ?>
        <div style="padding:16px 0;border-bottom:1px solid rgba(255,255,255,.06)">
          <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px">
            <strong><?= e($m['name']) ?> &nbsp;<span style="color:var(--muted);font-weight:400">&lt;<?= e($m['email']) ?>&gt;</span></strong>
            <span style="color:var(--muted);font-size:12px"><?= e(date('d M Y · g:i A', strtotime($m['created_at']))) ?></span>
          </div>
          <p style="color:var(--muted);margin:10px 0"><?= nl2br(e($m['message'])) ?></p>
          <form method="post" onsubmit="return confirm('Delete this message?')">
            <input type="hidden" name="delete_id" value="<?= (int)$m['id'] ?>">
            <button class="btn btn-danger btn-sm" type="submit">Delete</button>
          </form>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
