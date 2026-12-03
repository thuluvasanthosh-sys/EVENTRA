<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

$step = (int)($_POST['step'] ?? $_GET['step'] ?? 1);
$user = null;
$question = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($step === 1) {
        $email = trim($_POST['email'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            flash('error', 'Enter a valid email address.');
        } else {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();
            if (!$user) { flash('error', 'No account found with that email.'); }
            else { $_SESSION['fp_email'] = $email; $step = 2; $question = $user['security_question']; }
        }
    } elseif ($step === 2) {
        $email = $_SESSION['fp_email'] ?? '';
        $answer = trim($_POST['answer'] ?? '');
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        if ($user && password_verify(strtolower($answer), $user['security_answer_hash'])) {
            $_SESSION['fp_verified'] = true; $step = 3;
        } else {
            flash('error', 'That answer is incorrect.');
            $step = 2; $question = $user['security_question'] ?? '';
        }
    } elseif ($step === 3) {
        if (empty($_SESSION['fp_verified']) || empty($_SESSION['fp_email'])) {
            flash('error', 'Session expired. Start again.');
            header('Location: ' . u('/forgot.php')); exit;
        }
        $pw = $_POST['password'] ?? '';
        $cf = $_POST['confirm'] ?? '';
        if (strlen($pw) < 6) { flash('error', 'Password must be at least 6 characters.'); }
        elseif ($pw !== $cf)  { flash('error', 'Passwords do not match.'); }
        else {
            $stmt = $pdo->prepare("UPDATE users SET password_hash = ? WHERE email = ?");
            $stmt->execute([password_hash($pw, PASSWORD_DEFAULT), $_SESSION['fp_email']]);
            unset($_SESSION['fp_email'], $_SESSION['fp_verified']);
            flash('success', 'Password updated! You can log in now.');
            header('Location: ' . u('/login.php')); exit;
        }
    }
}

if ($step === 2 && !$question && !empty($_SESSION['fp_email'])) {
    $stmt = $pdo->prepare("SELECT security_question FROM users WHERE email = ?");
    $stmt->execute([$_SESSION['fp_email']]);
    $r = $stmt->fetch();
    $question = $r['security_question'] ?? '';
}

$page_title = 'Forgot Password — Eventra';
include __DIR__ . '/includes/header.php';
?>
<section class="auth-wrap">
  <div class="auth-card fade-in">
    <h2>Reset your password</h2>
    <p class="lead">We will verify your identity using your security question.</p>

    <?php if ($step === 1): ?>
      <form method="post" onsubmit="return validateFP1()" novalidate>
        <input type="hidden" name="step" value="1">
        <div class="form-row">
          <label>Email address</label>
          <input type="email" name="email" id="fEmail">
          <span class="err" id="fEmailErr"></span>
        </div>
        <button class="btn btn-primary btn-block" type="submit">Continue</button>
      </form>
    <?php elseif ($step === 2): ?>
      <form method="post" onsubmit="return validateFP2()" novalidate>
        <input type="hidden" name="step" value="2">
        <div class="form-row">
          <label>Security question</label>
          <input type="text" value="<?= e($question) ?>" disabled>
        </div>
        <div class="form-row">
          <label>Your answer</label>
          <input type="text" name="answer" id="fAns">
          <span class="err" id="fAnsErr"></span>
        </div>
        <button class="btn btn-primary btn-block" type="submit">Verify</button>
      </form>
    <?php elseif ($step === 3): ?>
      <form method="post" onsubmit="return validateFP3()" novalidate>
        <input type="hidden" name="step" value="3">
        <div class="form-row">
          <label>New password</label>
          <input type="password" name="password" id="fPass">
          <span class="err" id="fPassErr"></span>
        </div>
        <div class="form-row">
          <label>Confirm new password</label>
          <input type="password" name="confirm" id="fConfirm">
          <span class="err" id="fConfirmErr"></span>
        </div>
        <button class="btn btn-primary btn-block" type="submit">Update Password</button>
      </form>
    <?php endif; ?>
    <div class="auth-foot"><a href="<?= u('/login.php') ?>">Back to login</a></div>
  </div>
</section>
<script>
function validateFP1(){
  var em=document.getElementById('fEmail').value.trim();
  document.getElementById('fEmailErr').textContent='';
  if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(em)){document.getElementById('fEmailErr').textContent='Enter a valid email';return false}
  return true;
}
function validateFP2(){
  var a=document.getElementById('fAns').value.trim();
  document.getElementById('fAnsErr').textContent='';
  if(a.length<2){document.getElementById('fAnsErr').textContent='Please answer the security question';return false}
  return true;
}
function validateFP3(){
  var ok=true;
  var p=document.getElementById('fPass').value;
  var c=document.getElementById('fConfirm').value;
  document.getElementById('fPassErr').textContent='';
  document.getElementById('fConfirmErr').textContent='';
  if(p.length<6){document.getElementById('fPassErr').textContent='Password must be at least 6 characters';ok=false}
  if(c!==p){document.getElementById('fConfirmErr').textContent='Passwords do not match';ok=false}
  return ok;
}
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
