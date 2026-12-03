<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

if (current_user()) {
    header('Location: ' . u(current_user()['role'] === 'admin' ? '/admin/dashboard.php' : '/user/dashboard.php'));
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($email && $password) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password_hash'])) {
            unset($user['password_hash'], $user['security_answer_hash']);
            $_SESSION['user'] = $user;
            flash('success', 'Welcome back, ' . $user['name'] . '!');
            header('Location: ' . u($user['role'] === 'admin' ? '/admin/dashboard.php' : '/user/dashboard.php'));
            exit;
        } else {
            flash('error', 'Invalid email or password.');
        }
    } else {
        flash('error', 'Please fill in all fields.');
    }
}

$page_title = 'Login — Eventra';
include __DIR__ . '/includes/header.php';
?>
<section class="auth-wrap">
  <div class="auth-card fade-in">
    <h2>Welcome back</h2>
    <p class="lead">Login to manage your bookings and reviews.</p>
    <form method="post" id="loginForm" onsubmit="return validateLogin()" novalidate>
      <div class="form-row">
        <label>Email address</label>
        <input type="email" name="email" id="lEmail" autocomplete="email">
        <span class="err" id="lEmailErr"></span>
      </div>
      <div class="form-row">
        <label>Password</label>
        <input type="password" name="password" id="lPass" autocomplete="current-password">
        <span class="err" id="lPassErr"></span>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Login</button>
    </form>
    <div class="auth-foot">
      <a href="<?= u('/forgot.php') ?>">Forgot password?</a>
      <p style="margin-top:14px">Don't have an account? <a href="<?= u('/register.php') ?>">Register</a></p>
      <p style="margin-top:14px;font-size:12.5px;color:var(--muted)">Demo: admin@events.com / Admin@123 &nbsp;·&nbsp; user@events.com / User@123</p>
    </div>
  </div>
</section>
<script>
function validateLogin(){
  var ok=true;
  var em=document.getElementById('lEmail').value.trim();
  var pw=document.getElementById('lPass').value;
  document.getElementById('lEmailErr').textContent='';
  document.getElementById('lPassErr').textContent='';
  if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(em)){document.getElementById('lEmailErr').textContent='Enter a valid email';ok=false}
  if(pw.length<6){document.getElementById('lPassErr').textContent='Password must be at least 6 characters';ok=false}
  return ok;
}
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
