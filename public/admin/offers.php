<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_role('admin');

$editing = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM offers WHERE id=?");
    $stmt->execute([(int)$_GET['edit']]);
    $editing = $stmt->fetch() ?: null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['delete_id'])) {
        $pdo->prepare("DELETE FROM offers WHERE id=?")->execute([(int)$_POST['delete_id']]);
        flash('success', 'Offer deleted.');
        header('Location: ' . u('/admin/offers.php')); exit;
    }
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $disc = (int)($_POST['discount_percent'] ?? 0);
    $valid = trim($_POST['valid_until'] ?? '');
    $id = (int)($_POST['id'] ?? 0);
    if (!$title || !$description || $disc < 1 || $disc > 90 || !$valid) {
        flash('error', 'Please fill all fields correctly (discount 1-90).');
    } elseif ($id) {
        $pdo->prepare("UPDATE offers SET title=?,description=?,discount_percent=?,valid_until=? WHERE id=?")
            ->execute([$title, $description, $disc, $valid, $id]);
        flash('success', 'Offer updated.');
    } else {
        $pdo->prepare("INSERT INTO offers (title, description, discount_percent, valid_until) VALUES (?,?,?,?)")
            ->execute([$title, $description, $disc, $valid]);
        flash('success', 'Offer added.');
    }
    header('Location: ' . u('/admin/offers.php')); exit;
}

$offers = $pdo->query("SELECT * FROM offers ORDER BY id DESC")->fetchAll();

$page_title = 'Offers — Admin';
include __DIR__ . '/../includes/header.php';
$active = 'offers';
?>
<section class="dash">
  <?php include __DIR__ . '/_sidebar.php'; ?>
  <div class="dash-main">
    <h1>Manage offers</h1>
    <p class="lead">Run promotions to drive more bookings.</p>

    <form method="post" class="panel" onsubmit="return validateOffer()" novalidate>
      <h2><?= $editing ? 'Edit offer' : 'Add new offer' ?></h2>
      <input type="hidden" name="id" value="<?= $editing ? (int)$editing['id'] : '' ?>">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:18px">
        <div class="form-row">
          <label>Title</label>
          <input type="text" name="title" id="ofTitle" value="<?= $editing ? e($editing['title']) : '' ?>">
          <span class="err" id="ofTitleErr"></span>
        </div>
        <div class="form-row">
          <label>Discount % (1-90)</label>
          <input type="number" name="discount_percent" id="ofDisc" min="1" max="90" value="<?= $editing ? (int)$editing['discount_percent'] : '10' ?>">
          <span class="err" id="ofDiscErr"></span>
        </div>
        <div class="form-row" style="grid-column:1/-1">
          <label>Description</label>
          <textarea name="description" id="ofDesc" rows="3"><?= $editing ? e($editing['description']) : '' ?></textarea>
          <span class="err" id="ofDescErr"></span>
        </div>
        <div class="form-row">
          <label>Valid until</label>
          <input type="date" name="valid_until" id="ofDate" value="<?= $editing ? e($editing['valid_until']) : '' ?>">
          <span class="err" id="ofDateErr"></span>
        </div>
      </div>
      <button class="btn btn-primary" type="submit"><?= $editing ? 'Update Offer' : 'Add Offer' ?></button>
      <?php if ($editing): ?><a href="<?= u('/admin/offers.php') ?>" class="btn btn-ghost" style="margin-left:8px">Cancel</a><?php endif; ?>
    </form>

    <div class="panel">
      <h2>All offers</h2>
      <div class="table-wrap" style="margin-top:6px">
        <table class="data">
          <thead><tr><th>Title</th><th>Discount</th><th>Description</th><th>Valid until</th><th>Actions</th></tr></thead>
          <tbody>
            <?php foreach ($offers as $o): ?>
            <tr>
              <td><?= e($o['title']) ?></td>
              <td><span class="badge badge-admin"><?= (int)$o['discount_percent'] ?>%</span></td>
              <td style="max-width:380px"><?= e($o['description']) ?></td>
              <td><?= e(date('d M Y', strtotime($o['valid_until']))) ?></td>
              <td style="display:flex;gap:6px">
                <a href="<?= u('/admin/offers.php') ?>?edit=<?= (int)$o['id'] ?>" class="btn btn-secondary btn-sm">Edit</a>
                <form method="post" onsubmit="return confirm('Delete this offer?')">
                  <input type="hidden" name="delete_id" value="<?= (int)$o['id'] ?>">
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
function validateOffer(){
  var ok=true;
  var t=document.getElementById('ofTitle').value.trim();
  var ds=document.getElementById('ofDesc').value.trim();
  var d=parseInt(document.getElementById('ofDisc').value,10);
  var dt=document.getElementById('ofDate').value;
  ['ofTitleErr','ofDescErr','ofDiscErr','ofDateErr'].forEach(function(i){document.getElementById(i).textContent=''});
  if(t.length<3){document.getElementById('ofTitleErr').textContent='Enter a title (3+ chars)';ok=false}
  if(ds.length<10){document.getElementById('ofDescErr').textContent='Description must be at least 10 characters';ok=false}
  if(isNaN(d)||d<1||d>90){document.getElementById('ofDiscErr').textContent='Discount must be 1-90';ok=false}
  if(!dt){document.getElementById('ofDateErr').textContent='Pick an expiry date';ok=false}
  return ok;
}
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
