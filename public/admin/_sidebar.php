<?php
$active = $active ?? '';
$u = current_user();
?>
<aside class="sidebar">
  <div class="who">
    <div class="nm"><?= e($u['name']) ?></div>
    <div class="em">Administrator</div>
  </div>
  <a href="<?= u('/admin/dashboard.php') ?>" class="<?= $active==='dashboard'?'active':'' ?>">Dashboard</a>
  <a href="<?= u('/admin/users.php') ?>" class="<?= $active==='users'?'active':'' ?>">Manage Users</a>
  <a href="<?= u('/admin/events.php') ?>" class="<?= $active==='events'?'active':'' ?>">Manage Events</a>
  <a href="<?= u('/admin/offers.php') ?>" class="<?= $active==='offers'?'active':'' ?>">Offers</a>
  <a href="<?= u('/admin/ratings.php') ?>" class="<?= $active==='ratings'?'active':'' ?>">Ratings & Reviews</a>
  <a href="<?= u('/admin/messages.php') ?>" class="<?= $active==='messages'?'active':'' ?>">Contact Messages</a>
  <a href="<?= u('/logout.php') ?>">Logout</a>
</aside>
