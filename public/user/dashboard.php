<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
$u = current_user();

$stmt = $pdo->prepare("SELECT COUNT(*) c, COALESCE(SUM(tickets),0) t, COALESCE(SUM(total),0) s FROM bookings WHERE user_id = ?");
$stmt->execute([$u['id']]); $kpi = $stmt->fetch();

$stmt = $pdo->prepare("SELECT COUNT(*) c FROM reviews WHERE user_id = ?");
$stmt->execute([$u['id']]); $rcount = $stmt->fetch()['c'];

$stmt = $pdo->prepare("SELECT b.*, e.title, e.event_date, e.venue FROM bookings b JOIN events e ON e.id=b.event_id WHERE b.user_id = ? ORDER BY b.created_at DESC LIMIT 5");
$stmt->execute([$u['id']]); $recent = $stmt->fetchAll();

$page_title = 'My Dashboard — Eventra';
include __DIR__ . '/../includes/header.php';
$active = 'dashboard';
?>
<section class="dash">
  <?php include __DIR__ . '/_sidebar.php'; ?>
  <div class="dash-main">
    <h1>Welcome, <?= e(explode(' ', $u['name'])[0]) ?></h1>
    <p class="lead">Here is an overview of your bookings and activity.</p>
    <div class="kpi">
      <div class="kpi-card acc-1"><div class="lbl">Total Bookings</div><div class="val"><?= (int)$kpi['c'] ?></div></div>
      <div class="kpi-card acc-2"><div class="lbl">Tickets Booked</div><div class="val"><?= (int)$kpi['t'] ?></div></div>
      <div class="kpi-card acc-3"><div class="lbl">Total Spent</div><div class="val">₹<?= number_format($kpi['s']) ?></div></div>
      <div class="kpi-card acc-4"><div class="lbl">Reviews Posted</div><div class="val"><?= (int)$rcount ?></div></div>
    </div>
    <div class="panel">
      <h2>Recent bookings</h2>
      <?php if (!$recent): ?>
        <p style="color:var(--muted)">No bookings yet. <a href="<?= u('/events.php') ?>" style="color:var(--primary)">Browse events</a>.</p>
      <?php else: ?>
      <div class="table-wrap" style="margin-top:6px">
        <table class="data">
          <thead><tr><th>Event</th><th>Date</th><th>Tickets</th><th>Total</th><th>Code</th><th></th></tr></thead>
          <tbody>
            <?php foreach ($recent as $b): ?>
            <tr>
              <td><?= e($b['title']) ?></td>
              <td><?= e(date('d M Y', strtotime($b['event_date']))) ?></td>
              <td><?= (int)$b['tickets'] ?></td>
              <td>₹<?= number_format($b['total']) ?></td>
              <td><span class="badge badge-ok"><?= e($b['booking_code']) ?></span></td>
              <td><a class="btn btn-secondary btn-sm" href="<?= u('/user/ticket.php') ?>?id=<?= (int)$b['id'] ?>">Ticket</a></td>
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
