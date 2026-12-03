<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
$u = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        $rid = (int)$_POST['delete_id'];
        $pdo->prepare("DELETE FROM reviews WHERE id=? AND user_id=?")->execute([$rid, $u['id']]);
        flash('success', 'Review deleted.');
        header('Location: ' . u('/user/review.php')); exit;
    }
    $eid = (int)($_POST['event_id'] ?? 0);
    $rating = (int)($_POST['rating'] ?? 0);
    $comment = trim($_POST['comment'] ?? '');
    if ($eid && $rating >= 1 && $rating <= 5 && strlen($comment) >= 5) {
        $pdo->prepare("INSERT INTO reviews (user_id, event_id, rating, comment) VALUES (?,?,?,?)")
            ->execute([$u['id'], $eid, $rating, $comment]);
        flash('success', 'Thanks for your review!');
        header('Location: ' . u('/user/review.php')); exit;
    } else {
        flash('error', 'Please pick an event, a rating and write a comment (5+ chars).');
    }
}

// Events the user has booked → eligible to review
$stmt = $pdo->prepare("SELECT DISTINCT e.id, e.title FROM bookings b JOIN events e ON e.id=b.event_id WHERE b.user_id=? ORDER BY e.title");
$stmt->execute([$u['id']]); $eligible = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT r.*, e.title FROM reviews r JOIN events e ON e.id=r.event_id WHERE r.user_id=? ORDER BY r.created_at DESC");
$stmt->execute([$u['id']]); $myReviews = $stmt->fetchAll();

$page_title = 'My Reviews — Eventra';
include __DIR__ . '/../includes/header.php';
$active = 'review';
?>
<section class="dash">
  <?php include __DIR__ . '/_sidebar.php'; ?>
  <div class="dash-main">
    <h1>Share your experience</h1>
    <p class="lead">Leave a review for events you've attended.</p>

    <form method="post" class="panel" onsubmit="return validateReview()" novalidate>
      <h2>Write a review</h2>
      <div class="form-row">
        <label>Event</label>
        <select name="event_id" id="rvEvent">
          <option value="">— Select an event you've booked —</option>
          <?php foreach ($eligible as $ev): ?>
            <option value="<?= (int)$ev['id'] ?>"><?= e($ev['title']) ?></option>
          <?php endforeach; ?>
        </select>
        <span class="err" id="rvEventErr"></span>
      </div>
      <div class="form-row">
        <label>Rating</label>
        <select name="rating" id="rvRating">
          <option value="">— Select rating —</option>
          <option value="5">★★★★★ — Outstanding</option>
          <option value="4">★★★★☆ — Great</option>
          <option value="3">★★★☆☆ — Good</option>
          <option value="2">★★☆☆☆ — Okay</option>
          <option value="1">★☆☆☆☆ — Poor</option>
        </select>
        <span class="err" id="rvRatingErr"></span>
      </div>
      <div class="form-row">
        <label>Your comments</label>
        <textarea name="comment" id="rvComment" rows="4" placeholder="What did you love?"></textarea>
        <span class="err" id="rvCommentErr"></span>
      </div>
      <button class="btn btn-primary" type="submit">Post Review</button>
    </form>

    <div class="panel">
      <h2>Your reviews</h2>
      <?php if (!$myReviews): ?>
        <p style="color:var(--muted)">You haven't posted any reviews yet.</p>
      <?php else: foreach ($myReviews as $r): ?>
        <div style="padding:16px 0;border-bottom:1px solid rgba(255,255,255,.06)">
          <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px">
            <strong><?= e($r['title']) ?></strong>
            <span class="stars"><?= str_repeat('★', (int)$r['rating']) . str_repeat('☆', 5-(int)$r['rating']) ?></span>
          </div>
          <p style="color:var(--muted);margin:8px 0"><?= nl2br(e($r['comment'])) ?></p>
          <div style="display:flex;justify-content:space-between;align-items:center">
            <span style="color:var(--muted);font-size:12px"><?= e(date('d M Y', strtotime($r['created_at']))) ?></span>
            <form method="post" onsubmit="return confirm('Delete this review?')">
              <input type="hidden" name="delete_id" value="<?= (int)$r['id'] ?>">
              <button class="btn btn-danger btn-sm" type="submit">Delete</button>
            </form>
          </div>
        </div>
      <?php endforeach; endif; ?>
    </div>
  </div>
</section>
<script>
function validateReview(){
  var ok=true;
  var ev=document.getElementById('rvEvent').value;
  var rt=document.getElementById('rvRating').value;
  var cm=document.getElementById('rvComment').value.trim();
  ['rvEventErr','rvRatingErr','rvCommentErr'].forEach(function(i){document.getElementById(i).textContent=''});
  if(!ev){document.getElementById('rvEventErr').textContent='Pick an event';ok=false}
  if(!rt){document.getElementById('rvRatingErr').textContent='Pick a rating';ok=false}
  if(cm.length<5){document.getElementById('rvCommentErr').textContent='Comment must be at least 5 characters';ok=false}
  return ok;
}
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
