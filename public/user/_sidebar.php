<?php
$active = $active ?? '';
$u = current_user();
?>
<aside class="sidebar">
  <div class="who" style="display:flex;align-items:center;gap:12px">
    <?= avatar_html($u, 48) ?>
    <div style="min-width:0;flex:1">
      <div class="nm" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= e($u['name']) ?></div>
      <div class="em" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis"><?= e($u['email']) ?></div>
    </div>
  </div>
  <a href="<?= u('/user/dashboard.php') ?>" class="<?= $active==='dashboard'?'active':'' ?>">Dashboard</a>
  <a href="<?= u('/user/profile.php') ?>" class="<?= $active==='profile'?'active':'' ?>">Update Profile</a>
  <a href="<?= u('/user/bookings.php') ?>" class="<?= $active==='bookings'?'active':'' ?>">Booking History</a>
  <a href="<?= u('/user/review.php') ?>" class="<?= $active==='review'?'active':'' ?>">My Reviews</a>
  <a href="<?= u('/events.php') ?>">Browse Events</a>
  <a href="<?= u('/logout.php') ?>">Logout</a>
</aside>
