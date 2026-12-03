<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
$u = current_user();

$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT b.*, e.title, e.event_date, e.venue, e.category FROM bookings b JOIN events e ON e.id=b.event_id WHERE b.id=? AND b.user_id=?");
$stmt->execute([$id, $u['id']]);
$b = $stmt->fetch();
if (!$b) { http_response_code(404); echo 'Ticket not found'; exit; }

$page_title = 'E-Ticket ' . $b['booking_code'];
include __DIR__ . '/../includes/header.php';
?>
<div class="ticket-actions">
  <button class="btn btn-primary" onclick="window.print()">Download / Print Ticket</button>
  <a class="btn btn-ghost" href="<?= u('/user/bookings.php') ?>">Back to bookings</a>
</div>
<div class="ticket">
  <div class="stub">
    <div>
      <div style="font-family:'Playfair Display',serif;font-size:28px;line-height:1.1;margin-bottom:6px">Eventra</div>
      <div style="opacity:.85;font-size:13px">Official E-Ticket</div>
    </div>
    <div>
      <div style="opacity:.8;font-size:12px;text-transform:uppercase;letter-spacing:1.5px">Booking Code</div>
      <div class="code"><?= e($b['booking_code']) ?></div>
    </div>
    <div style="opacity:.85;font-size:12px"><?= e($b['category']) ?></div>
  </div>
  <div class="body">
    <h2><?= e($b['title']) ?></h2>
    <div class="row"><span>Date & Time</span><span><?= e(date('d M Y · g:i A', strtotime($b['event_date']))) ?></span></div>
    <div class="row"><span>Venue</span><span><?= e($b['venue']) ?></span></div>
    <div class="row"><span>Guest</span><span><?= e($u['name']) ?></span></div>
    <div class="row"><span>Tickets</span><span><?= (int)$b['tickets'] ?></span></div>
    <div class="row"><span>Total Paid</span><span>₹<?= number_format($b['total']) ?></span></div>
    <div class="row"><span>Status</span><span style="text-transform:capitalize"><?= e($b['status']) ?></span></div>
    <p style="margin-top:18px;color:#888;font-size:12px">Please show this ticket at the venue entrance. Arrive 30 minutes before the event begins.</p>
  </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
