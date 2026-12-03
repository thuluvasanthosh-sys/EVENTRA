<?php
require_once __DIR__ . '/auth.php';
$u = current_user();
$page_title = $page_title ?? 'Eventra — Premium Event Management';
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($page_title) ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= u('/css/style.css') ?>">
</head>
<body>
<header class="navbar">
  <div class="nav-container">
    <a href="<?= u('/index.php') ?>" class="logo">
      <span class="logo-mark">E</span>
      <span class="logo-text">Eventra</span>
    </a>
    <input type="checkbox" id="nav-toggle" class="nav-toggle">
    <label for="nav-toggle" class="nav-toggle-label"><span></span></label>
    <nav class="nav-links">
      <a href="<?= u('/index.php') ?>">Home</a>
      <a href="<?= u('/events.php') ?>">Events</a>
      <a href="<?= u('/gallery.php') ?>">Gallery</a>
      <a href="<?= u('/about.php') ?>">About</a>
      <a href="<?= u('/faqs.php') ?>">FAQs</a>
      <a href="<?= u('/contact.php') ?>">Contact</a>
      <?php if ($u): ?>
        <?php if ($u['role'] === 'admin'): ?>
          <a href="<?= u('/admin/dashboard.php') ?>" class="nav-cta">Admin</a>
        <?php else: ?>
          <a href="<?= u('/user/dashboard.php') ?>" class="nav-cta">My Account</a>
        <?php endif; ?>
        <a href="<?= u('/logout.php') ?>" class="nav-link-ghost">Logout</a>
      <?php else: ?>
        <a href="<?= u('/login.php') ?>">Login</a>
        <a href="<?= u('/register.php') ?>" class="nav-cta">Register</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<?php if ($msg = flash('success')): ?>
  <div class="flash flash-success"><?= e($msg) ?></div>
<?php endif; ?>
<?php if ($msg = flash('error')): ?>
  <div class="flash flash-error"><?= e($msg) ?></div>
<?php endif; ?>
<main class="main-content">
