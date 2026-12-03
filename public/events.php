<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id = ?");
    $stmt->execute([$id]);
    $event = $stmt->fetch();
    if (!$event) { http_response_code(404); echo 'Event not found'; exit; }

    // Aggregate ratings
    $stmt = $pdo->prepare("SELECT AVG(rating) avg, COUNT(*) c FROM reviews WHERE event_id = ?");
    $stmt->execute([$id]);
    $rate = $stmt->fetch();
    $avg = $rate['avg'] ? round($rate['avg'], 1) : null;

    $stmt = $pdo->prepare("SELECT r.*, u.name FROM reviews r JOIN users u ON u.id = r.user_id WHERE r.event_id = ? ORDER BY r.created_at DESC");
    $stmt->execute([$id]);
    $reviews = $stmt->fetchAll();

    $page_title = $event['title'] . ' — Eventra';
    include __DIR__ . '/includes/header.php';
    ?>
    <section class="page">
      <div class="detail-grid">
        <div>
          <img src="<?= e($event['image']) ?>" alt="<?= e($event['title']) ?>" style="border-radius:18px;width:100%;aspect-ratio:16/10;object-fit:cover">
          <span class="card-tag" style="margin-top:24px"><?= e($event['category']) ?></span>
          <h1 style="margin-top:10px"><?= e($event['title']) ?></h1>
          <div class="card-meta" style="font-size:15px;margin:14px 0 22px">
            <span>◷ <?= e(date('d M Y · g:i A', strtotime($event['event_date']))) ?></span>
            <span>⌖ <?= e($event['venue']) ?></span>
            <?php if ($avg !== null): ?><span class="stars"><?= str_repeat('★', (int)round($avg)) . str_repeat('☆', 5 - (int)round($avg)) ?> <span style="color:var(--muted);font-size:13px">(<?= $rate['c'] ?>)</span></span><?php endif; ?>
          </div>
          <p style="color:var(--muted);font-size:16px;line-height:1.8"><?= nl2br(e($event['description'])) ?></p>

          <h2 style="margin-top:48px;font-size:26px">Guest Reviews</h2>
          <?php if (!$reviews): ?>
            <p style="color:var(--muted);margin-top:14px">No reviews yet. Be the first to share your experience.</p>
          <?php else: foreach ($reviews as $rv): ?>
            <div class="panel" style="margin-top:18px">
              <div style="display:flex;justify-content:space-between;align-items:center">
                <strong><?= e($rv['name']) ?></strong>
                <span class="stars"><?= str_repeat('★', (int)$rv['rating']) . str_repeat('☆', 5 - (int)$rv['rating']) ?></span>
              </div>
              <p style="color:var(--muted);margin-top:10px"><?= nl2br(e($rv['comment'])) ?></p>
              <div style="color:var(--muted);font-size:12px;margin-top:8px"><?= e(date('d M Y', strtotime($rv['created_at']))) ?></div>
            </div>
          <?php endforeach; endif; ?>
        </div>
        <aside>
          <div class="booking-card">
            <h3 style="font-size:22px;margin-bottom:6px">Book your spot</h3>
            <p style="color:var(--muted);font-size:13.5px;margin-bottom:18px">Secure your tickets in seconds.</p>
            <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid rgba(255,255,255,.06)">
              <span style="color:var(--muted)">Price / ticket</span>
              <strong>₹<?= number_format($event['price']) ?></strong>
            </div>
            <div style="display:flex;justify-content:space-between;padding:12px 0;border-bottom:1px solid rgba(255,255,255,.06)">
              <span style="color:var(--muted)">Capacity</span>
              <strong><?= (int)$event['capacity'] ?> seats</strong>
            </div>
            <a href="<?= u('/user/book.php') ?>?event_id=<?= (int)$event['id'] ?>" class="btn btn-primary btn-block" style="margin-top:22px">Book Now</a>
            <?php if (!current_user()): ?>
              <p style="color:var(--muted);font-size:12.5px;text-align:center;margin-top:10px">You'll need to log in to confirm booking.</p>
            <?php endif; ?>
          </div>
        </aside>
      </div>
    </section>
    <?php
    include __DIR__ . '/includes/footer.php';
    exit;
}

// Listing
$cat = $_GET['cat'] ?? '';
$q = $_GET['q'] ?? '';
$sql = "SELECT * FROM events WHERE 1=1";
$params = [];
if ($cat) { $sql .= " AND category = ?"; $params[] = $cat; }
if ($q)   { $sql .= " AND (title LIKE ? OR venue LIKE ?)"; $params[] = "%$q%"; $params[] = "%$q%"; }
$sql .= " ORDER BY event_date ASC";
$stmt = $pdo->prepare($sql); $stmt->execute($params);
$events = $stmt->fetchAll();
$cats = $pdo->query("SELECT DISTINCT category FROM events ORDER BY category")->fetchAll(PDO::FETCH_COLUMN);

$page_title = 'All Events — Eventra';
include __DIR__ . '/includes/header.php';
?>
<section class="page">
  <h1>Discover Events</h1>
  <p class="page-sub">Explore weddings, birthdays, concerts and more — find the perfect celebration to attend.</p>

  <form method="get" style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:30px">
    <input name="q" value="<?= e($q) ?>" placeholder="Search by title or venue..." style="flex:1;min-width:220px;padding:13px 16px;border-radius:11px;background:var(--bg-2);border:1px solid rgba(255,255,255,.08);color:#fff;font-family:inherit">
    <select name="cat" style="padding:13px 16px;border-radius:11px;background:var(--bg-2);border:1px solid rgba(255,255,255,.08);color:#fff;font-family:inherit">
      <option value="">All Categories</option>
      <?php foreach ($cats as $c): ?>
        <option value="<?= e($c) ?>" <?= $c === $cat ? 'selected' : '' ?>><?= e($c) ?></option>
      <?php endforeach; ?>
    </select>
    <button class="btn btn-primary" type="submit">Filter</button>
  </form>

  <?php if (!$events): ?>
    <p style="color:var(--muted)">No events match your search.</p>
  <?php else: ?>
  <div class="grid grid-3">
    <?php foreach ($events as $ev): ?>
      <div class="card">
        <img class="card-img" src="<?= e($ev['image']) ?>" alt="<?= e($ev['title']) ?>">
        <div class="card-body">
          <span class="card-tag"><?= e($ev['category']) ?></span>
          <h3 class="card-title"><?= e($ev['title']) ?></h3>
          <div class="card-meta">
            <span>◷ <?= e(date('d M Y', strtotime($ev['event_date']))) ?></span>
            <span>⌖ <?= e($ev['venue']) ?></span>
          </div>
          <div class="card-foot">
            <span class="price">₹<?= number_format($ev['price']) ?></span>
            <a href="<?= u('/events.php') ?>?id=<?= (int)$ev['id'] ?>" class="btn btn-secondary btn-sm">View</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
