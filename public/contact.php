<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $msg = trim($_POST['message'] ?? '');
    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($msg) >= 10) {
        $pdo->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?,?,?)")
            ->execute([$name, $email, $msg]);
        flash('success', 'Thank you! We will get back to you within 24 hours.');
        header('Location: ' . u('/contact.php')); exit;
    } else {
        flash('error', 'Please fill all fields correctly.');
    }
}

$page_title = 'Contact — Eventra';
include __DIR__ . '/includes/header.php';
?>
<section class="page">
  <h1>Get in touch</h1>
  <p class="page-sub">Tell us about your event — we'd love to make it remarkable.</p>

  <div style="display:grid;grid-template-columns:1.3fr 1fr;gap:40px" class="grid">
    <form method="post" class="panel" id="contactForm" onsubmit="return validateContact()" novalidate>
      <h2>Send a message</h2>
      <div class="form-row">
        <label>Full name</label>
        <input type="text" name="name" id="cName">
        <span class="err" id="cNameErr"></span>
      </div>
      <div class="form-row">
        <label>Email</label>
        <input type="email" name="email" id="cEmail">
        <span class="err" id="cEmailErr"></span>
      </div>
      <div class="form-row">
        <label>Your message</label>
        <textarea name="message" id="cMsg" rows="5"></textarea>
        <span class="err" id="cMsgErr"></span>
      </div>
      <button class="btn btn-primary btn-block" type="submit">Send Message</button>
    </form>
    <div class="panel">
      <h2>Reach us directly</h2>
      <p style="color:var(--muted);margin-top:10px"><strong style="color:#fff">Address</strong><br>123 Celebration Street,<br>Bandra West, Mumbai · 400050</p>
      <p style="color:var(--muted);margin-top:18px"><strong style="color:#fff">Phone</strong><br>+91 98765 43210</p>
      <p style="color:var(--muted);margin-top:18px"><strong style="color:#fff">Email</strong><br>hello@eventra.example</p>
      <p style="color:var(--muted);margin-top:18px"><strong style="color:#fff">Hours</strong><br>Mon — Sat · 10:00 AM to 8:00 PM</p>
    </div>
  </div>
</section>
<script>
function validateContact(){
  var ok=true;
  var name=document.getElementById('cName').value.trim();
  var email=document.getElementById('cEmail').value.trim();
  var msg=document.getElementById('cMsg').value.trim();
  document.getElementById('cNameErr').textContent='';
  document.getElementById('cEmailErr').textContent='';
  document.getElementById('cMsgErr').textContent='';
  if(name.length<2){document.getElementById('cNameErr').textContent='Please enter your name (min 2 characters)';ok=false}
  if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){document.getElementById('cEmailErr').textContent='Enter a valid email address';ok=false}
  if(msg.length<10){document.getElementById('cMsgErr').textContent='Message must be at least 10 characters';ok=false}
  return ok;
}
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
