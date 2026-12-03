<?php
require_once __DIR__ . '/includes/auth.php';
$page_title = 'About — Eventra';
include __DIR__ . '/includes/header.php';
?>
<section class="page">
  <h1>Our story</h1>
  <p class="page-sub">A team of dreamers, designers and storytellers — devoted to one thing: making your moments unforgettable.</p>

  <div style="display:grid;grid-template-columns:1.2fr 1fr;gap:50px;align-items:center" class="grid">
    <div>
      <h2 style="font-size:28px;margin-bottom:16px">Twelve years. A thousand celebrations.</h2>
      <p style="color:var(--muted);margin-bottom:14px">Eventra began in 2014 with a simple belief — that every milestone deserves to be celebrated with intention. From quiet anniversaries to stadium-scale concerts, our craft has always been about the details.</p>
      <p style="color:var(--muted)">Today we're a passionate team across India that designs, plans and executes celebrations end-to-end. We obsess over flowers, lighting, sound, hospitality, and every guest's smile.</p>
    </div>
    <img src="https://picsum.photos/seed/eventra-team/700/520" alt="Our team" style="border-radius:22px;width:100%">
  </div>

  <div class="grid grid-3" style="margin-top:70px">
    <div class="feature"><div class="feature-icon">✦</div><h3>Craft</h3><p>Bespoke design that reflects your story, not a template.</p></div>
    <div class="feature"><div class="feature-icon">♥</div><h3>Care</h3><p>A dedicated planner from first call to final goodbye.</p></div>
    <div class="feature"><div class="feature-icon">⚡</div><h3>Execution</h3><p>On-time, on-brief, and always above expectations.</p></div>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
