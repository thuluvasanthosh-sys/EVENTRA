<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
$page_title = 'Eventra — Where Every Moment Becomes a Memory';
$featured = $pdo->query("SELECT * FROM events ORDER BY event_date ASC LIMIT 3")->fetchAll();
$offers = $pdo->query("SELECT * FROM offers ORDER BY id DESC LIMIT 3")->fetchAll();
$totalEvents = $pdo->query("SELECT COUNT(*) c FROM events")->fetch()['c'];
$totalUsers = $pdo->query("SELECT COUNT(*) c FROM users WHERE role='user'")->fetch()['c'];
$totalBookings = $pdo->query("SELECT COUNT(*) c FROM bookings")->fetch()['c'];
include __DIR__ . '/includes/header.php';
?>
<section class="hero">
  <div class="hero-floats">
    <div class="float-blob b1"></div>
    <div class="float-blob b2"></div>
  </div>
  <div class="hero-inner fade-in">
    <span class="eyebrow">Premium Event Management</span>
    <h1>Where every moment<br>becomes a memory.</h1>
    <p>From dreamy weddings and joyful birthdays to electrifying concerts and corporate galas — Eventra crafts experiences your guests will never forget.</p>
    <div class="hero-cta">
      <a href="<?= u('/events.php') ?>" class="btn btn-primary">Browse Events</a>
      <a href="<?= u('/about.php') ?>" class="btn btn-ghost">Our Story</a>
    </div>
    <div class="stats">
      <div class="stat"><div class="stat-num"><?= $totalEvents ?>+</div><div class="stat-lbl">Curated Events</div></div>
      <div class="stat"><div class="stat-num"><?= $totalUsers ?>+</div><div class="stat-lbl">Happy Guests</div></div>
      <div class="stat"><div class="stat-num"><?= $totalBookings ?>+</div><div class="stat-lbl">Bookings Made</div></div>
      <div class="stat"><div class="stat-num">12+</div><div class="stat-lbl">Years Experience</div></div>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="section-inner">
    <h2 class="section-title">What we do best</h2>
    <p class="section-sub">Every type of celebration, planned with precision and passion.</p>
    <div class="grid grid-4">
      <div class="feature">
        <div class="feature-icon">♥</div>
        <h3>Weddings</h3>
        <p>Timeless, elegant ceremonies tailored to your love story.</p>
      </div>
      <div class="feature">
        <div class="feature-icon">★</div>
        <h3>Birthdays</h3>
        <p>From intimate dinners to extravagant themes — every age, every vibe.</p>
      </div>
      <div class="feature">
        <div class="feature-icon">♪</div>
        <h3>Live Concerts</h3>
        <p>Festival-grade production for unforgettable musical nights.</p>
      </div>
      <div class="feature">
        <div class="feature-icon">⬢</div>
        <h3>Corporate</h3>
        <p>Polished summits, launches and team celebrations.</p>
      </div>
    </div>
  </div>
</section>

<section class="section">
  <div class="section-inner">
    <h2 class="section-title">Featured Events</h2>
    <p class="section-sub">Hand-picked celebrations happening soon.</p>
    <div class="grid grid-3">
      <?php foreach ($featured as $ev): ?>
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
  </div>
</section>

<?php if ($offers): ?>
<section class="section section-alt">
  <div class="section-inner">
    <h2 class="section-title">Live Offers</h2>
    <p class="section-sub">Save more on the celebrations you love.</p>
    <div class="grid grid-3">
      <?php foreach ($offers as $o): ?>
      <div class="card">
        <div class="card-body">
          <span class="card-tag" style="background:rgba(255,138,61,.18);color:#ffb27a">SAVE <?= (int)$o['discount_percent'] ?>%</span>
          <h3 class="card-title"><?= e($o['title']) ?></h3>
          <p style="color:var(--muted);margin-bottom:14px"><?= e($o['description']) ?></p>
          <div class="card-meta"><span>Valid until <?= e(date('d M Y', strtotime($o['valid_until']))) ?></span></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<?php include __DIR__ . '/includes/footer.php'; ?>
