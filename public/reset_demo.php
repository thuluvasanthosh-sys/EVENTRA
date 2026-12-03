<?php
// =====================================================
//  Eventra — Reset / re-create the demo accounts
// =====================================================
//  Visit this file ONCE in your browser to (re)create:
//      admin@events.com  /  Admin@123   (security: blue)
//      user@events.com   /  User@123    (security: tommy)
//  After login works, you can delete this file.
// =====================================================

require_once __DIR__ . '/includes/db.php';

$accounts = [
    [
        'name' => 'Site Admin',
        'email' => 'admin@events.com',
        'phone' => '9999999999',
        'password' => 'Admin@123',
        'role' => 'admin',
        'question' => 'What is your favourite color?',
        'answer' => 'blue',
    ],
    [
        'name' => 'Demo User',
        'email' => 'user@events.com',
        'phone' => '8888888888',
        'password' => 'User@123',
        'role' => 'user',
        'question' => 'What is your pet name?',
        'answer' => 'tommy',
    ],
];

$results = [];

foreach ($accounts as $a) {
    $pwd = password_hash($a['password'], PASSWORD_DEFAULT);
    $ans = password_hash(strtolower($a['answer']), PASSWORD_DEFAULT);

    $exists = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $exists->execute([$a['email']]);
    $row = $exists->fetch();

    if ($row) {
        $upd = $pdo->prepare("UPDATE users SET name=?, phone=?, password_hash=?, role=?, security_question=?, security_answer_hash=? WHERE email=?");
        $upd->execute([$a['name'], $a['phone'], $pwd, $a['role'], $a['question'], $ans, $a['email']]);
        $results[] = "Updated: {$a['email']}  (password reset to {$a['password']})";
    } else {
        $ins = $pdo->prepare("INSERT INTO users (name, email, phone, password_hash, role, security_question, security_answer_hash) VALUES (?,?,?,?,?,?,?)");
        $ins->execute([$a['name'], $a['email'], $a['phone'], $pwd, $a['role'], $a['question'], $ans]);
        $results[] = "Created: {$a['email']}  (password = {$a['password']})";
    }
}
?>
<!DOCTYPE html>
<html><head><meta charset="UTF-8"><title>Reset Demo Accounts</title>
<style>
body{font-family:system-ui,Arial,sans-serif;max-width:680px;margin:60px auto;padding:24px;background:#0d0f1a;color:#eee;border-radius:14px}
h1{color:#ffb86b}
.ok{background:#163c2a;border-left:4px solid #2ecc71;padding:12px 16px;margin:10px 0;border-radius:6px}
a{color:#9ad8ff}
code{background:#1d2030;padding:2px 8px;border-radius:4px}
.warn{background:#3a1d1d;border-left:4px solid #ff5555;padding:14px;border-radius:6px;margin-top:24px}
</style></head>
<body>
  <h1>✓ Demo accounts ready</h1>
  <?php foreach ($results as $r): ?>
    <div class="ok"><?= htmlspecialchars($r) ?></div>
  <?php endforeach; ?>

  <p style="margin-top:22px">You can now log in:</p>
  <ul>
    <li><strong>Admin</strong> &mdash; <code>admin@events.com</code> / <code>Admin@123</code></li>
    <li><strong>User</strong> &mdash; <code>user@events.com</code> / <code>User@123</code></li>
  </ul>

  <p><a href="login.php">→ Go to login page</a></p>

  <div class="warn">
    <strong>Security note:</strong> delete this file (<code>reset_demo.php</code>)
    after you've successfully logged in — anyone who knows the URL can reset
    these accounts.
  </div>
</body></html>
