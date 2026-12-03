<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_login();
$u = current_user();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $oldp = $_POST['old_password'] ?? '';
    $newp = $_POST['new_password'] ?? '';

    if (strlen($name) < 2 || !preg_match('/^\d{10}$/', $phone)) {
        flash('error', 'Please enter a valid name and 10-digit phone.');
    } else {
        // ----- Profile picture upload (optional) -----
        $newPic = null;
        if (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] === UPLOAD_ERR_OK) {
            $f = $_FILES['profile_pic'];
            $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
            $mime = mime_content_type($f['tmp_name']);
            if (!isset($allowed[$mime])) {
                flash('error', 'Profile picture must be a JPG, PNG, GIF or WEBP image.');
                header('Location: ' . u('/user/profile.php')); exit;
            }
            if ($f['size'] > 2 * 1024 * 1024) {
                flash('error', 'Profile picture must be smaller than 2 MB.');
                header('Location: ' . u('/user/profile.php')); exit;
            }
            $dir = __DIR__ . '/../uploads/avatars/';
            if (!is_dir($dir)) { mkdir($dir, 0777, true); }
            $newPic = 'u' . $u['id'] . '_' . time() . '.' . $allowed[$mime];
            if (!move_uploaded_file($f['tmp_name'], $dir . $newPic)) {
                flash('error', 'Could not save the uploaded image. Please try again.');
                header('Location: ' . u('/user/profile.php')); exit;
            }
            // Remove the old picture file (if any)
            if (!empty($u['profile_pic']) && file_exists($dir . $u['profile_pic'])) {
                @unlink($dir . $u['profile_pic']);
            }
        } elseif (isset($_FILES['profile_pic']) && $_FILES['profile_pic']['error'] !== UPLOAD_ERR_NO_FILE) {
            flash('error', 'Upload failed. Please choose a smaller image and try again.');
            header('Location: ' . u('/user/profile.php')); exit;
        }

        if ($newPic) {
            $pdo->prepare("UPDATE users SET name=?, phone=?, profile_pic=? WHERE id=?")
                ->execute([$name, $phone, $newPic, $u['id']]);
            $u['profile_pic'] = $newPic;
        } else {
            $pdo->prepare("UPDATE users SET name=?, phone=? WHERE id=?")
                ->execute([$name, $phone, $u['id']]);
        }
        $u['name'] = $name; $u['phone'] = $phone; $_SESSION['user'] = $u;

        if ($newp !== '') {
            $row = $pdo->prepare("SELECT password_hash FROM users WHERE id=?");
            $row->execute([$u['id']]); $row = $row->fetch();
            if (!password_verify($oldp, $row['password_hash'])) {
                flash('error', 'Current password is incorrect — other details updated, password unchanged.');
                header('Location: ' . u('/user/profile.php')); exit;
            }
            if (strlen($newp) < 6) {
                flash('error', 'New password must be at least 6 characters.');
                header('Location: ' . u('/user/profile.php')); exit;
            }
            $pdo->prepare("UPDATE users SET password_hash=? WHERE id=?")->execute([password_hash($newp, PASSWORD_DEFAULT), $u['id']]);
        }
        flash('success', 'Profile updated successfully.');
        header('Location: ' . u('/user/profile.php')); exit;
    }
}

$page_title = 'Update Profile — Eventra';
include __DIR__ . '/../includes/header.php';
$active = 'profile';
?>
<section class="dash">
  <?php include __DIR__ . '/_sidebar.php'; ?>
  <div class="dash-main">
    <h1>Update profile</h1>
    <p class="lead">Keep your details up to date.</p>
    <form method="post" class="panel" style="max-width:620px" enctype="multipart/form-data" onsubmit="return validateProfile()" novalidate>
      <div class="form-row" style="display:flex;align-items:center;gap:18px">
        <span id="avatarPreviewWrap"><?= avatar_html($u, 86) ?></span>
        <div style="flex:1">
          <label>Profile picture</label>
          <input type="file" name="profile_pic" id="pPic" accept="image/jpeg,image/png,image/gif,image/webp">
          <small style="color:var(--muted);font-size:12.5px">JPG, PNG, GIF or WEBP — up to 2 MB</small>
          <span class="err" id="pPicErr"></span>
        </div>
      </div>
      <div class="form-row">
        <label>Full name</label>
        <input type="text" name="name" id="pName" value="<?= e($u['name']) ?>">
        <span class="err" id="pNameErr"></span>
      </div>
      <div class="form-row">
        <label>Email (cannot be changed)</label>
        <input type="email" value="<?= e($u['email']) ?>" disabled>
      </div>
      <div class="form-row">
        <label>Phone (10 digits)</label>
        <input type="text" name="phone" id="pPhone" value="<?= e($u['phone']) ?>" maxlength="10">
        <span class="err" id="pPhoneErr"></span>
      </div>
      <hr style="border:none;border-top:1px solid rgba(255,255,255,.06);margin:24px 0">
      <p style="color:var(--muted);font-size:13.5px;margin-bottom:14px">Change password (optional — leave blank to keep current)</p>
      <div class="form-row">
        <label>Current password</label>
        <input type="password" name="old_password" id="pOld">
        <span class="err" id="pOldErr"></span>
      </div>
      <div class="form-row">
        <label>New password</label>
        <input type="password" name="new_password" id="pNew">
        <span class="err" id="pNewErr"></span>
      </div>
      <button class="btn btn-primary" type="submit">Save Changes</button>
    </form>
  </div>
</section>
<script>
function validateProfile(){
  var ok=true;
  var name=document.getElementById('pName').value.trim();
  var phone=document.getElementById('pPhone').value.trim();
  var old=document.getElementById('pOld').value;
  var nw=document.getElementById('pNew').value;
  var pic=document.getElementById('pPic');
  ['pNameErr','pPhoneErr','pOldErr','pNewErr','pPicErr'].forEach(function(i){document.getElementById(i).textContent=''});
  if(name.length<2){document.getElementById('pNameErr').textContent='Enter your name';ok=false}
  if(!/^\d{10}$/.test(phone)){document.getElementById('pPhoneErr').textContent='Phone must be exactly 10 digits';ok=false}
  if(pic && pic.files && pic.files.length){
    var f=pic.files[0];
    if(!/^image\/(jpeg|png|gif|webp)$/.test(f.type)){document.getElementById('pPicErr').textContent='Please choose a JPG, PNG, GIF or WEBP image';ok=false}
    else if(f.size > 2*1024*1024){document.getElementById('pPicErr').textContent='Image must be smaller than 2 MB';ok=false}
  }
  if(nw!==''){
    if(old===''){document.getElementById('pOldErr').textContent='Enter your current password';ok=false}
    if(nw.length<6){document.getElementById('pNewErr').textContent='New password must be at least 6 characters';ok=false}
  }
  return ok;
}
// Live preview of selected image
document.addEventListener('DOMContentLoaded',function(){
  var pic=document.getElementById('pPic');
  if(!pic) return;
  pic.addEventListener('change',function(){
    if(!pic.files || !pic.files.length) return;
    var f=pic.files[0];
    if(!/^image\/(jpeg|png|gif|webp)$/.test(f.type) || f.size > 2*1024*1024) return;
    var reader=new FileReader();
    reader.onload=function(e){
      var wrap=document.getElementById('avatarPreviewWrap');
      wrap.innerHTML='<img src="'+e.target.result+'" alt="preview" style="width:86px;height:86px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,.18)">';
    };
    reader.readAsDataURL(f);
  });
});
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
