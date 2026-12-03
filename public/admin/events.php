<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');

$editing = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM events WHERE id=?");
    $stmt->execute([(int)$_GET['edit']]);
    $editing = $stmt->fetch() ?: null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        $pdo->prepare("DELETE FROM events WHERE id=?")->execute([(int)$_POST['delete_id']]);
        flash('success', 'Event deleted.');
        header('Location: ' . u('/admin/events.php')); exit;
    }

    $title = trim($_POST['title'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $venue = trim($_POST['venue'] ?? '');
    $event_date = trim($_POST['event_date'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $capacity = (int)($_POST['capacity'] ?? 0);
    $image = trim($_POST['image'] ?? '') ?: ('https://picsum.photos/seed/' . urlencode($title ?: 'event') . '/800/500');
    $id = (int)($_POST['id'] ?? 0);

    if (!$title || !$category || !$venue || !$event_date || $price < 0 || $capacity < 1) {
        flash('error', 'Please fill all fields correctly.');
        header('Location: ' . u('/admin/events.php') . ($id ? '?edit=' . $id : '')); exit;
    }

    if ($id) {
        $pdo->prepare("UPDATE events SET title=?, category=?, description=?, venue=?, event_date=?, price=?, capacity=?, image=? WHERE id=?")
            ->execute([$title, $category, $description, $venue, $event_date, $price, $capacity, $image, $id]);
        flash('success', 'Event updated.');
    } else {
        $pdo->prepare("INSERT INTO events (title, category, description, venue, event_date, price, capacity, image) VALUES (?,?,?,?,?,?,?,?)")
            ->execute([$title, $category, $description, $venue, $event_date, $price, $capacity, $image]);
        flash('success', 'Event added.');
    }
    header('Location: ' . u('/admin/events.php')); exit;
}

$events = $pdo->query("SELECT * FROM events ORDER BY event_date DESC")->fetchAll();

$page_title = 'Manage Events — Admin';
include __DIR__ . '/../includes/header.php';
$active = 'events';
?>
<section class="dash">
  <?php include __DIR__ . '/_sidebar.php'; ?>
  <div class="dash-main">
    <h1>Manage events</h1>
    <p class="lead">Add, edit, or remove events from the catalogue.</p>

    <form method="post" class="panel" onsubmit="return validateEvent()" novalidate>
      <h2><?= $editing ? 'Edit event' : 'Add new event' ?></h2>
      <input type="hidden" name="id" value="<?= $editing ? (int)$editing['id'] : '' ?>">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px">
        <div class="form-row">
          <label>Title</label>
          <input type="text" name="title" id="evTitle" value="<?= $editing ? e($editing['title']) : '' ?>">
          <span class="err" id="evTitleErr"></span>
        </div>
        <div class="form-row">
          <label>Category</label>
          <select name="category" id="evCat">
            <?php $cats = ['Wedding','Birthday','Concert','Corporate','Anniversary','Festival','Other']; ?>
            <option value="">— Select —</option>
            <?php foreach ($cats as $c): ?>
              <option value="<?= e($c) ?>" <?= $editing && $editing['category']===$c?'selected':'' ?>><?= e($c) ?></option>
            <?php endforeach; ?>
          </select>
          <span class="err" id="evCatErr"></span>
        </div>
        <div class="form-row">
          <label>Venue</label>
          <input type="text" name="venue" id="evVenue" value="<?= $editing ? e($editing['venue']) : '' ?>">
          <span class="err" id="evVenueErr"></span>
        </div>
        <div class="form-row">
          <label>Date & time</label>
          <input type="datetime-local" name="event_date" id="evDate" value="<?= $editing ? e(date('Y-m-d\TH:i', strtotime($editing['event_date']))) : '' ?>">
          <span class="err" id="evDateErr"></span>
        </div>
        <div class="form-row">
          <label>Price (₹)</label>
          <input type="number" name="price" id="evPrice" min="0" step="50" value="<?= $editing ? e($editing['price']) : '0' ?>">
          <span class="err" id="evPriceErr"></span>
        </div>
        <div class="form-row">
          <label>Capacity</label>
          <input type="number" name="capacity" id="evCap" min="1" value="<?= $editing ? (int)$editing['capacity'] : '100' ?>">
          <span class="err" id="evCapErr"></span>
        </div>
        <div class="form-row" style="grid-column:1/-1">
          <label>Image URL (optional)</label>
          <input type="text" name="image" value="<?= $editing ? e($editing['image']) : '' ?>" placeholder="https://...">
        </div>
        <div class="form-row" style="grid-column:1/-1">
          <label>Description</label>
          <textarea name="description" id="evDesc" rows="3"><?= $editing ? e($editing['description']) : '' ?></textarea>
          <span class="err" id="evDescErr"></span>
        </div>
      </div>
      <button class="btn btn-primary" type="submit"><?= $editing ? 'Update Event' : 'Add Event' ?></button>
      <?php if ($editing): ?>
        <a href="<?= u('/admin/events.php') ?>" class="btn btn-ghost" style="margin-left:8px">Cancel</a>
      <?php endif; ?>
    </form>

    <div class="panel">
      <h2>All events</h2>
      <div class="table-wrap" style="margin-top:6px">
        <table class="data">
          <thead><tr><th>Title</th><th>Category</th><th>Date</th><th>Venue</th><th>Price</th><th>Capacity</th><th>Actions</th></tr></thead>
          <tbody>
            <?php foreach ($events as $ev): ?>
            <tr>
              <td><?= e($ev['title']) ?></td>
              <td><span class="badge badge-user"><?= e($ev['category']) ?></span></td>
              <td><?= e(date('d M Y · g:i A', strtotime($ev['event_date']))) ?></td>
              <td><?= e($ev['venue']) ?></td>
              <td>₹<?= number_format($ev['price']) ?></td>
              <td><?= (int)$ev['capacity'] ?></td>
              <td style="display:flex;gap:6px;flex-wrap:wrap">
                <a href="<?= u('/admin/events.php') ?>?edit=<?= (int)$ev['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                <form method="post" onsubmit="return confirm('Delete this event?')">
                  <input type="hidden" name="delete_id" value="<?= (int)$ev['id'] ?>">
                  <button class="btn btn-danger btn-sm" type="submit">Delete</button>
                </form>
              </td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</section>
<script>
function validateEvent(){
  var ok=true;
  var t=document.getElementById('evTitle').value.trim();
  var c=document.getElementById('evCat').value;
  var v=document.getElementById('evVenue').value.trim();
  var d=document.getElementById('evDate').value;
  var p=parseFloat(document.getElementById('evPrice').value);
  var cp=parseInt(document.getElementById('evCap').value,10);
  var ds=document.getElementById('evDesc').value.trim();
  ['evTitleErr','evCatErr','evVenueErr','evDateErr','evPriceErr','evCapErr','evDescErr'].forEach(function(i){document.getElementById(i).textContent=''});
  if(t.length<3){document.getElementById('evTitleErr').textContent='Enter a title (3+ chars)';ok=false}
  if(!c){document.getElementById('evCatErr').textContent='Pick a category';ok=false}
  if(v.length<2){document.getElementById('evVenueErr').textContent='Enter the venue';ok=false}
  if(!d){document.getElementById('evDateErr').textContent='Pick a date and time';ok=false}
  if(isNaN(p)||p<0){document.getElementById('evPriceErr').textContent='Enter a valid price';ok=false}
  if(isNaN(cp)||cp<1){document.getElementById('evCapErr').textContent='Capacity must be at least 1';ok=false}
  if(ds.length<10){document.getElementById('evDescErr').textContent='Description must be at least 10 characters';ok=false}
  return ok;
}
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
