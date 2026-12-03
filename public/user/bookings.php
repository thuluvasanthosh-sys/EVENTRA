<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
$u = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_id'])) {
    $bid = (int)$_POST['cancel_id'];
    $pdo->prepare("UPDATE bookings SET status='cancelled' WHERE id=? AND user_id=?")->execute([$bid, $u['id']]);
    flash('success', 'Booking cancelled.');
    header('Location: ' . u('/user/bookings.php')); exit;
}

$stmt = $pdo->prepare("SELECT b.*, e.title, e.event_date, e.venue, e.category FROM bookings b JOIN events e ON e.id=b.event_id WHERE b.user_id=? ORDER BY b.created_at DESC");
$stmt->execute([$u['id']]); $bookings = $stmt->fetchAll();

$page_title = 'Booking History — Eventra';
include __DIR__ . '/../includes/header.php';
$active = 'bookings';
?>
<section class="dash">
  <?php include __DIR__ . '/_sidebar.php'; ?>
  <div class="dash-main">
    <h1>Booking history</h1>
    <p class="lead">All your past and upcoming bookings, in one place.</p>
    <?php if (!$bookings): ?>
      <div class="panel"><p style="color:var(--muted)">No bookings yet. <a href="<?= u('/events.php') ?>" style="color:var(--primary)">Browse events</a>.</p></div>
    <?php else: ?>
    <div class="table-wrap">
      <table class="data">
        <thead><tr><th>Event</th><th>Category</th><th>Date</th><th>Venue</th><th>Tickets</th><th>Total</th><th>Code</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
          <?php foreach ($bookings as $b): ?>
          <tr>
            <td><?= e($b['title']) ?></td>
            <td><span class="badge badge-user"><?= e($b['category']) ?></span></td>
            <td><?= e(date('d M Y · g:i A', strtotime($b['event_date']))) ?></td>
            <td><?= e($b['venue']) ?></td>
            <td><?= (int)$b['tickets'] ?></td>
            <td>₹<?= number_format($b['total']) ?></td>
            <td><span class="badge badge-ok"><?= e($b['booking_code']) ?></span></td>
            <td><span class="badge <?= $b['status']==='confirmed'?'badge-ok':'badge-admin' ?>"><?= e($b['status']) ?></span></td>
            <td style="display:flex;gap:6px;flex-wrap:wrap">
              <a class="btn btn-secondary btn-sm" href="<?= u('/user/ticket.php') ?>?id=<?= (int)$b['id'] ?>">Ticket</a>
              <?php if ($b['status']==='confirmed'): ?>
              <form method="post" style="display:inline" onsubmit="return confirm('Cancel this booking?')">
                <input type="hidden" name="cancel_id" value="<?= (int)$b['id'] ?>">
                <button class="btn btn-danger btn-sm" type="submit">Cancel</button>
              </form>
              <?php endif; ?>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?php endif; ?>
  </div>
</section>
<?php include __DIR__ . '/../includes/footer.php'; ?>
