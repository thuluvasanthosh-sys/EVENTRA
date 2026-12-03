<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
$u = current_user();

$eid = (int)($_GET['event_id'] ?? $_POST['event_id'] ?? 0);
if (!$eid) { header('Location: ' . u('/events.php')); exit; }

$stmt = $pdo->prepare("SELECT * FROM events WHERE id=?");
$stmt->execute([$eid]); $event = $stmt->fetch();
if (!$event) { http_response_code(404); echo 'Event not found'; exit; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tickets = (int)($_POST['tickets'] ?? 0);
    if ($tickets < 1 || $tickets > 10) {
        flash('error', 'Please select between 1 and 10 tickets.');
    } else {
        $total = $tickets * $event['price'];
        $code = 'EVT-' . generate_code(8);
        $pdo->prepare("INSERT INTO bookings (user_id, event_id, tickets, total, booking_code) VALUES (?,?,?,?,?)")
            ->execute([$u['id'], $eid, $tickets, $total, $code]);
        $bid = $pdo->lastInsertId();
        flash('success', 'Booking confirmed! Your code is ' . $code);
        header('Location: ' . u('/user/ticket.php') . '?id=' . $bid); exit;
    }
}

$page_title = 'Book — ' . $event['title'];
include __DIR__ . '/../includes/header.php';
?>
<section class="page" style="max-width:920px">
  <h1>Book your tickets</h1>
  <p class="page-sub">Confirm the number of tickets and complete your booking.</p>

  <div class="detail-grid">
    <div class="panel">
      <img src="<?= e($event['image']) ?>" alt="" style="border-radius:14px;width:100%;aspect-ratio:16/10;object-fit:cover;margin-bottom:18px">
      <span class="card-tag"><?= e($event['category']) ?></span>
      <h2 style="margin-top:8px;font-size:24px"><?= e($event['title']) ?></h2>
      <div class="card-meta" style="margin-top:10px">
        <span>◷ <?= e(date('d M Y · g:i A', strtotime($event['event_date']))) ?></span>
        <span>⌖ <?= e($event['venue']) ?></span>
      </div>
      <p style="color:var(--muted);margin-top:14px"><?= e($event['description']) ?></p>
    </div>

    <form method="post" class="panel" id="bookForm" onsubmit="return validateBook()" novalidate>
      <input type="hidden" name="event_id" value="<?= (int)$eid ?>">
      <h2 style="font-size:22px;margin-bottom:10px">Order summary</h2>
      <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid rgba(255,255,255,.06)">
        <span style="color:var(--muted)">Price per ticket</span>
        <strong id="ppt" data-p="<?= (float)$event['price'] ?>">₹<?= number_format($event['price']) ?></strong>
      </div>
      <div class="form-row" style="margin-top:18px">
        <label>Number of tickets (1-10)</label>
        <input type="number" name="tickets" id="bTickets" min="1" max="10" value="1" oninput="updateTotal()">
        <span class="err" id="bTicketsErr"></span>
      </div>
      <div style="display:flex;justify-content:space-between;padding:14px 0;border-top:1px solid rgba(255,255,255,.06)">
        <span style="color:var(--muted)">Total</span>
        <strong id="bTotal" style="color:var(--primary-2);font-size:22px">₹<?= number_format($event['price']) ?></strong>
      </div>
      <button class="btn btn-primary btn-block" type="submit" style="margin-top:18px">Confirm Booking</button>
    </form>
  </div>
</section>
<script>
function updateTotal(){
  var t=parseInt(document.getElementById('bTickets').value,10)||0;
  var p=parseFloat(document.getElementById('ppt').getAttribute('data-p'))||0;
  var tot=Math.max(0,t*p);
  document.getElementById('bTotal').textContent='₹'+tot.toLocaleString('en-IN');
}
function validateBook(){
  var t=parseInt(document.getElementById('bTickets').value,10);
  document.getElementById('bTicketsErr').textContent='';
  if(isNaN(t)||t<1||t>10){document.getElementById('bTicketsErr').textContent='Choose between 1 and 10 tickets';return false}
  return true;
}
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
