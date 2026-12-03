<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');

$users = $pdo->query("SELECT COUNT(*) c FROM users WHERE role='user'")->fetch()['c'];
$events = $pdo->query("SELECT COUNT(*) c FROM events")->fetch()['c'];
$bookings = $pdo->query("SELECT COUNT(*) c FROM bookings")->fetch()['c'];
$revenue = $pdo->query("SELECT COALESCE(SUM(total),0) s FROM bookings WHERE status='confirmed'")->fetch()['s'];
$offers = $pdo->query("SELECT COUNT(*) c FROM offers")->fetch()['c'];
$reviews = $pdo->query("SELECT COUNT(*) c FROM reviews")->fetch()['c'];

$recentBookings = $pdo->query("SELECT b.*, u.name as user_name, e.title FROM bookings b JOIN users u ON u.id=b.user_id JOIN events e ON e.id=b.event_id ORDER BY b.created_at DESC LIMIT 6")->fetchAll();

$page_title = 'Admin Dashboard — Eventra';
include __DIR__ . '/../includes/header.php';
$active = 'dashboard';
?>
<section class="dash">
  <?php include __DIR__ . '/_sidebar.php'; ?>
  <div class="dash-main">
    <h1>Admin overview</h1>
    <p class="lead">A snapshot of how Eventra is performing today.</p>
    <div class="kpi">
      <div class="kpi-card acc-1"><div class="lbl">Users</div><div class="val"><?= (int)$users ?></div></div>
      <div class="kpi-card acc-2"><div class="lbl">Events</div><div class="val"><?= (int)$events ?></div></div>
      <div class="kpi-card acc-3"><div class="lbl">Bookings</div><div class="val"><?= (int)$bookings ?></div></div>
      <div class="kpi-card acc-4"><div class="lbl">Revenue</div><div class="val">₹<?= number_format($revenue) ?></div></div>
      <div class="kpi-card acc-1"><div class="lbl">Active Offers</div><div class="val"><?= (int)$offers ?></div></div>
      <div class="kpi-card acc-2"><div class="lbl">Reviews</div><div class="val"><?= (int)$reviews ?></div></div>
    </div>
    <div class="panel">
      <h2>Latest bookings</h2>
      <?php if (!$recentBookings): ?>
        <p style="color:var(--muted)">No bookings yet.</p>
      <?php else: ?>
      <div class="table-wrap" style="margin-top:6px">
        <table class="data">
          <thead><tr><th>User</th><th>Event</th><th>Tickets</th><th>Total</th><th>Code</th><th>Date</th></tr></thead>
          <tbody>
            <?php foreach ($recentBookings as $b): ?>
            <tr>
              <td><?= e($b['user_name']) ?></td>
              <td><?= e($b['title']) ?></td>
              <td><?= (int)$b['tickets'] ?></td>
              <td>₹<?= number_format($b['total']) ?></td>
              <td><span class="badge badge-ok"><?= e($b['booking_code']) ?></span></td>
              <td><?= e(date('d M Y', strtotime($b['created_at']))) ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
