<?php
require_once __DIR__ . '/includes/auth.php';
$page_title = 'FAQs — Eventra';
include __DIR__ . '/includes/header.php';
$faqs = [
    ['How do I book an event?', 'Browse our Events page, pick the one you love, and click Book Now. Choose how many tickets you need and confirm — your e-ticket is generated instantly.'],
    ['Can I download my ticket?', 'Yes. After booking, head to your dashboard and open Booking History. Each booking has a Download Ticket button that opens a printable PDF-style ticket.'],
    ['What is the refund policy?', 'Tickets are refundable up to 7 days before the event. After that, bookings are non-refundable but transferrable to another guest.'],
    ['Can I attend an event without registering?', 'You can browse events as a guest, but booking and ticket downloads require a free user account.'],
    ['I forgot my password — what do I do?', 'Use the Forgot Password link on the login page. We will verify your identity using a security question and let you set a new password.'],
    ['Do you offer custom event planning?', 'Absolutely — get in touch via the Contact page and our team will design something completely bespoke.'],
    ['Are there any group discounts?', 'Yes, we run a Group Booking 10% offer when you book 5 or more tickets together. Check the Offers section on the home page.'],
    ['How early should I arrive?', 'We recommend arriving 30 minutes before the start time so you can settle in comfortably.'],
];
?>
<section class="page">
  <h1>Frequently asked questions</h1>
  <p class="page-sub">Everything you need to know before booking your next celebration.</p>
  <div class="faq-list">
    <?php foreach ($faqs as $f): ?>
      <details class="faq">
        <summary><?= e($f[0]) ?></summary>
        <p><?= e($f[1]) ?></p>
      </details>
    <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>
