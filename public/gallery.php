<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';
$page_title = 'Gallery — Eventra';
include __DIR__ . '/includes/header.php';
$images = [
    ['gal1','Royal Wedding · Mumbai'], ['gal2','Sunset Birthday · Goa'],
    ['gal3','Rockstorm Concert'], ['gal4','Diwali Cultural Night'],
    ['gal5','Corporate Summit'], ['gal6','Anniversary Dinner · Udaipur'],
    ['gal7','Sangeet Night'], ['gal8','EDM Festival'],
    ['gal9','Beach Wedding'], ['gal10','Birthday Theme Party'],
    ['gal11','Floral Decor'], ['gal12','Live Band'],
];
?>
<section class="page">
  <h1>Moments we crafted</h1>
  <p class="page-sub">A glimpse into the celebrations Eventra has had the honour of producing.</p>
  <div class="gallery-grid">
    <?php foreach ($images as $img): ?>
      <figure>
        <img src="https://picsum.photos/seed/<?= e($img[0]) ?>/600/<?= 400 + (crc32($img[0]) % 200) ?>" alt="<?= e($img[1]) ?>" loading="lazy">
        <figcaption><?= e($img[1]) ?></figcaption>
      </figure>
    <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
