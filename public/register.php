<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

if (current_user()) { header('Location: ' . u('/user/dashboard.php')); exit; }

$questions = [
    'What is your favourite color?',
    'What is your pet name?',
    'What is your mother\'s maiden name?',
    'In which city were you born?',
    'What was the name of your first school?',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm'] ?? '';
    $sq = $_POST['security_question'] ?? '';
    $sa = trim($_POST['security_answer'] ?? '');

    $err = null;
    if (strlen($name) < 2) $err = 'Name is too short.';
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) $err = 'Invalid email.';
    elseif (!preg_match('/^\d{10}$/', $phone)) $err = 'Phone must be exactly 10 digits.';
    elseif (strlen($password) < 6) $err = 'Password must be at least 6 characters.';
    elseif ($password !== $confirm) $err = 'Passwords do not match.';
    elseif (!in_array($sq, $questions, true)) $err = 'Please pick a security question.';
    elseif (strlen($sa) < 2) $err = 'Please answer the security question.';

    if (!$err) {
        $exists = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $exists->execute([$email]);
        if ($exists->fetch()) {
            $err = 'An account with this email already exists.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password_hash, role, security_question, security_answer_hash)
                VALUES (?,?,?,?, 'user', ?, ?)");
            $stmt->execute([
                $name, $email, $phone,
                password_hash($password, PASSWORD_DEFAULT),
                $sq, password_hash(strtolower($sa), PASSWORD_DEFAULT)
            ]);
            flash('success', 'Account created! You can log in now.');
            header('Location: ' . u('/login.php')); exit;
        }
    }
    if ($err) flash('error', $err);
}

$page_title = 'Register — Eventra';
include __DIR__ . '/includes/header.php';
?>
<section class="auth-wrap">
  <div class="auth-card fade-in" style="max-width:560px">
    <h2>Create your account</h2>
    <p class="lead">Free forever. Book events in a few clicks.</p>
    <form method="post" id="regForm" onsubmit="return validateRegister()" novalidate>
      <div class="form-row">
        <label>Full name</label>
        <input type="text" name="name" id="rName">
        <span class="err" id="rNameErr"></span>
      </div>
      <div class="form-row">
        <label>Email</label>
        <input type="email" name="email" id="rEmail">
        <span class="err" id="rEmailErr"></span>
      </div>
      <div class="form-row">
        <label>Phone (10 digits)</label>
        <input type="text" name="phone" id="rPhone" maxlength="10">
        <span class="err" id="rPhoneErr"></span>
      </div>
      <div class="form-row">
        <label>Password</label>
        <input type="password" name="password" id="rPass">
        <span class="err" id="rPassErr"></span>
      </div>
      <div class="form-row">
        <label>Confirm password</label>
        <input type="password" name="confirm" id="rConfirm">
        <span class="err" id="rConfirmErr"></span>
      </div>
      <div class="form-row">
        <label>Security question</label>
        <select name="security_question" id="rSQ">
          <option value="">— Select a question —</option>
          <?php foreach ($questions as $q): ?>
            <option value="<?= e($q) ?>"><?= e($q) ?></option>
          <?php endforeach; ?>
        </select>
        <span class="err" id="rSQErr"></span>
      </div>
      <div class="form-row">
        <label>Your answer</label>
        <input type="text" name="security_answer" id="rSA">
        <span class="err" id="rSAErr"></span>
      </div>
      <button type="submit" class="btn btn-primary btn-block">Create Account</button>
    </form>
    <div class="auth-foot">
      Already a member? <a href="<?= u('/login.php') ?>">Login</a>
    </div>
  </div>
</section>
<script>
function validateRegister(){
  var ok=true;
  var name=document.getElementById('rName').value.trim();
  var email=document.getElementById('rEmail').value.trim();
  var phone=document.getElementById('rPhone').value.trim();
  var pw=document.getElementById('rPass').value;
  var cf=document.getElementById('rConfirm').value;
  var sq=document.getElementById('rSQ').value;
  var sa=document.getElementById('rSA').value.trim();
  ['rNameErr','rEmailErr','rPhoneErr','rPassErr','rConfirmErr','rSQErr','rSAErr'].forEach(function(i){document.getElementById(i).textContent=''});
  if(name.length<2){document.getElementById('rNameErr').textContent='Enter your full name';ok=false}
  if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){document.getElementById('rEmailErr').textContent='Enter a valid email';ok=false}
  if(!/^\d{10}$/.test(phone)){document.getElementById('rPhoneErr').textContent='Phone must be exactly 10 digits';ok=false}
  if(pw.length<6){document.getElementById('rPassErr').textContent='Password must be at least 6 characters';ok=false}
  else if(!/[A-Za-z]/.test(pw)||!/\d/.test(pw)){document.getElementById('rPassErr').textContent='Password must contain letters and numbers';ok=false}
  if(cf!==pw){document.getElementById('rConfirmErr').textContent='Passwords do not match';ok=false}
  if(!sq){document.getElementById('rSQErr').textContent='Select a security question';ok=false}
  if(sa.length<2){document.getElementById('rSAErr').textContent='Please provide your answer';ok=false}
  return ok;
}
</script>
<?php include __DIR__ . '/includes/footer.php'; ?>
