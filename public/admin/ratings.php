<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $pdo->prepare("DELETE FROM reviews WHERE id=?")->execute([(int)$_POST['delete_id']]);
    flash('success', 'Review removed.');
    header('Location: ' . u('/admin/ratings.php')); exit;
}

$summary = $pdo->query("
  SELECT e.id, e.title, COUNT(r.id) as cnt, ROUND(AVG(r.rating),1) as avg
  FROM events e LEFT JOIN reviews r ON r.event_id = e.id
  GROUP BY e.id ORDER BY avg DESC, cnt DESC
")->fetchAll();

$reviews = $pdo->query("
  SELECT r.*, u.name as user_name, e.title as event_title
  FROM reviews r JOIN users u ON u.id=r.user_id JOIN events e ON e.id=r.event_id
  ORDER BY r.created_at DESC
")->fetchAll();

$page_title = 'Ratings & Reviews — Admin';
include __DIR__ . '/../includes/header.php';
$active = 'ratings';
?>
<section class="dash">
  <?php include __DIR__ . '/_sidebar.php'; ?>
  <div class="dash-main">
    <h1>Ratings & Reviews</h1>
    <p class="lead">See how guests are rating each event and moderate reviews.</p>

    <div class="panel">
      <h2>Per-event averages</h2>
      <div class="table-wrap" style="margin-top:6px">
        <table class="data">
          <thead><tr><th>Event</th><th>Reviews</th><th>Average</th><th>Visual</th></tr></thead>
          <tbody>
            <?php foreach ($summary as $s): ?>
            <tr>
              <td><?= e($s['title']) ?></td>
              <td><?= (int)$s['cnt'] ?></td>
              <td><?= $s['avg'] !== null ? e($s['avg']) : '—' ?></td>
              <td>
                <?php if ($s['avg'] !== null): $r = (int)round($s['avg']); ?>
                  <span class="stars"><?= str_repeat('★', $r) . str_repeat('☆', 5 - $r) ?></span>
                <?php else: ?>
                  <span style="color:var(--muted)">No reviews yet</span>
                <?php endif; ?>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

    <div class="panel">
      <h2>All reviews</h2>
      <?php if (!$reviews): ?>
        <p style="color:var(--muted)">No reviews yet.</p>
      <?php else: foreach ($reviews as $r): ?>
        <div style="padding:16px 0;border-bottom:1px solid rgba(255,255,255,.06)">
          <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
            <div>
              <strong><?= e($r['user_name']) ?></strong>
              <span style="color:var(--muted)"> · <?= e($r['event_title']) ?></span>
            </div>
            <span class="stars"><?= str_repeat('★', (int)$r['rating']) . str_repeat('☆', 5-(int)$r['rating']) ?></span>
          </div>
          <p style="color:var(--muted);margin:8px 0"><?= nl2br(e($r['comment'])) ?></p>
          <div style="display:flex;justify-content:space-between;align-items:center">
            <span style="color:var(--muted);font-size:12px"><?= e(date('d M Y', strtotime($r['created_at']))) ?></span>
            <form method="post" onsubmit="return confirm('Remove this review?')">
              <input type="hidden" name="delete_id" value="<?= (int)$r['id'] ?>">
              <button class="btn btn-danger btn-sm" type="submit">Remove</button>
            </form>
          </div>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
