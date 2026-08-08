<?php
session_start();
require_once 'includes/auth_guard.php';
require_once 'includes/db.php';

$adminId = $_SESSION['admin_id'];
$admin   = $conn->query("SELECT * FROM admins WHERE id=$adminId")->fetch_assoc();

$success = $errors = [];

// ── Profile Update ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {

    if ($_POST['action'] === 'update_profile') {
        $fn = trim($_POST['full_name'] ?? '');
        $em = trim($_POST['email'] ?? '');
        $un = trim($_POST['username'] ?? '');
        if (empty($fn)) $errors[] = 'Full name is required.';
        if (empty($em)) $errors[] = 'Email is required.';
        if (!$errors) {
            // avatar upload
            $avatar = $admin['avatar'];
            if (!empty($_FILES['avatar']['name'])) {
                $uploadDir = 'uploads/avatars/';
                if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
                $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
                if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
                    $avatar = 'avatar_'.$adminId.'_'.time().'.'.$ext;
                    move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadDir.$avatar);
                }
            }
            $stmt = $conn->prepare("UPDATE admins SET full_name=?,email=?,username=?,avatar=? WHERE id=?");
            $stmt->bind_param("ssssi",$fn,$em,$un,$avatar,$adminId);
            if ($stmt->execute()) {
                $_SESSION['admin_name']   = $fn;
                $_SESSION['admin_email']  = $em;
                $_SESSION['admin_avatar'] = $avatar;
                $_SESSION['admin_username'] = $un;
                $_SESSION['admin_last_refresh'] = 0;
                $admin = $conn->query("SELECT * FROM admins WHERE id=$adminId")->fetch_assoc();
                $success[] = 'Profile updated successfully!';
            } else { $errors[] = 'Database error: '.$conn->error; }
        }
    }

    if ($_POST['action'] === 'change_password') {
        $cur  = $_POST['current_password'] ?? '';
        $new  = $_POST['new_password'] ?? '';
        $conf = $_POST['confirm_password'] ?? '';
        if (!password_verify($cur, $admin['password'])) $errors[] = 'Current password is incorrect.';
        if (strlen($new) < 6)  $errors[] = 'New password must be at least 6 characters.';
        if ($new !== $conf)     $errors[] = 'New passwords do not match.';
        if (!$errors) {
            $hash = password_hash($new, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("UPDATE admins SET password=? WHERE id=?");
            $stmt->bind_param("si",$hash,$adminId);
            if ($stmt->execute()) $success[] = 'Password changed successfully!';
            else $errors[] = 'Database error.';
        }
    }
}

$avatarSrc = ($admin['avatar'] && $admin['avatar'] !== 'default-avatar.png' && file_exists('uploads/avatars/'.$admin['avatar']))
    ? 'uploads/avatars/'.htmlspecialchars($admin['avatar'])
    : 'https://ui-avatars.com/api/?name='.urlencode($admin['full_name']).'&background=e50914&color=fff&size=160';

$pageTitle = 'My Profile';
$breadcrumbs = [['label'=>'Dashboard','url'=>'dashboard.php'],['label'=>'My Profile']];
$depth = 0;
include 'includes/header.php';
?>

<!-- Profile Hero -->
<div class="page-header">
  <div class="page-title"><h1>My Profile</h1><p>Manage your account settings and credentials.</p></div>
</div>

<?php foreach ($success as $msg): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i><?= htmlspecialchars($msg) ?></div><?php endforeach; ?>
<?php foreach ($errors as $e):   ?><div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($e) ?></div><?php endforeach; ?>

<!-- Hero Banner -->
<div class="profile-hero">
  <div class="profile-hero-avatar">
    <img src="<?= $avatarSrc ?>" id="avatarPreview" alt="Avatar"
         onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($admin['full_name']) ?>&background=e50914&color=fff&size=160'">
    <label for="avatarInputHero" class="edit-avatar-btn" title="Change photo"><i class="fas fa-camera"></i></label>
  </div>
  <div class="profile-hero-info">
    <h2><?= htmlspecialchars($admin['full_name']) ?></h2>
    <span class="role-badge"><i class="fas fa-shield-alt" style="margin-right:4px;"></i><?= ucfirst(str_replace('_',' ',$admin['role'])) ?></span>
    <p>@<?= htmlspecialchars($admin['username']) ?> &bull; <?= htmlspecialchars($admin['email']) ?></p>
    <p style="font-size:0.8rem;color:var(--text-3);margin-top:4px;"><i class="fas fa-calendar-alt" style="margin-right:4px;"></i>Member since <?= date('F j, Y', strtotime($admin['created_at'])) ?></p>
  </div>
</div>

<!-- Two-column layout -->
<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;" id="profileCols">

  <!-- LEFT: Edit Profile -->
  <div>
    <div class="panel">
      <div class="panel-header">
        <h2><i class="fas fa-user-edit"></i> Edit Profile</h2>
      </div>
      <div class="panel-body">
        <form method="POST" enctype="multipart/form-data" class="dirty-track">
          <input type="hidden" name="action" value="update_profile">

          <!-- Avatar Upload -->
          <div class="form-group" style="margin-bottom:22px;">
            <label class="form-label">Profile Photo</label>
            <div class="avatar-upload">
              <img src="<?= $avatarSrc ?>" class="avatar-preview" id="avatarPreview2"
                   onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($admin['full_name']) ?>&background=e50914&color=fff&size=160'">
              <div>
                <label for="avatarInput" class="avatar-upload-btn">
                  <i class="fas fa-upload"></i> Upload Photo
                </label>
                <input type="file" name="avatar" id="avatarInput" accept="image/*">
                <p style="font-size:0.75rem;color:var(--text-3);margin-top:6px;">JPG, PNG, WEBP. Max 2MB.</p>
              </div>
            </div>
          </div>

          <div class="form-grid" style="grid-template-columns:1fr;">
            <div class="form-group">
              <label class="form-label">Full Name <span class="req">*</span></label>
              <div class="input-icon-wrap"><i class="fas fa-user input-icon"></i>
              <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($admin['full_name']) ?>" required></div>
            </div>
            <div class="form-group">
              <label class="form-label">Username</label>
              <div class="input-icon-wrap"><i class="fas fa-at input-icon"></i>
              <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($admin['username']) ?>"></div>
            </div>
            <div class="form-group">
              <label class="form-label">Email Address <span class="req">*</span></label>
              <div class="input-icon-wrap"><i class="fas fa-envelope input-icon"></i>
              <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($admin['email']) ?>" required></div>
            </div>
            <div class="form-group">
              <label class="form-label">Role</label>
              <input type="text" class="form-control" value="<?= ucfirst(str_replace('_',' ',$admin['role'])) ?>" disabled>
              <span class="form-hint">Role cannot be changed from this panel.</span>
            </div>
          </div>
          <hr class="divider">
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Changes</button>
        </form>
      </div>
    </div>
  </div>

  <!-- RIGHT: Change Password + Activity -->
  <div style="display:flex;flex-direction:column;gap:24px;">
    <div class="panel">
      <div class="panel-header">
        <h2><i class="fas fa-lock"></i> Change Password</h2>
      </div>
      <div class="panel-body">
        <form method="POST" id="passwordForm">
          <input type="hidden" name="action" value="change_password">
          <div class="form-grid" style="grid-template-columns:1fr;">
            <div class="form-group">
              <label class="form-label">Current Password <span class="req">*</span></label>
              <div class="pw-wrap input-icon-wrap"><i class="fas fa-lock input-icon"></i>
              <input type="password" name="current_password" class="form-control" placeholder="••••••••" style="padding-left:38px;padding-right:40px;" required>
              <i class="fas fa-eye pw-eye"></i></div>
            </div>
            <div class="form-group">
              <label class="form-label">New Password <span class="req">*</span></label>
              <div class="pw-wrap input-icon-wrap"><i class="fas fa-key input-icon"></i>
              <input type="password" name="new_password" id="new_password" class="form-control" placeholder="Min. 6 characters" style="padding-left:38px;padding-right:40px;" required>
              <i class="fas fa-eye pw-eye"></i></div>
              <!-- Strength bar -->
              <div style="margin-top:8px;">
                <div style="background:#222;border-radius:4px;height:4px;overflow:hidden;">
                  <div id="pwStrengthBar" style="height:100%;width:0;border-radius:4px;transition:all 0.3s;"></div>
                </div>
                <span id="pwStrengthText" style="font-size:0.72rem;color:var(--text-3);margin-top:3px;display:block;"></span>
              </div>
            </div>
            <div class="form-group">
              <label class="form-label">Confirm New Password <span class="req">*</span></label>
              <div class="pw-wrap input-icon-wrap"><i class="fas fa-key input-icon"></i>
              <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="Repeat new password" style="padding-left:38px;padding-right:40px;" required>
              <i class="fas fa-eye pw-eye"></i></div>
            </div>
          </div>
          <hr class="divider">
          <button type="submit" class="btn btn-primary"><i class="fas fa-key"></i> Change Password</button>
        </form>
      </div>
    </div>

    <!-- Account Stats -->
    <div class="panel">
      <div class="panel-header"><h2><i class="fas fa-chart-pie"></i> Account Overview</h2></div>
      <div class="panel-body">
        <?php
        $totalMovies   = $conn->query("SELECT COUNT(*) c FROM movies")->fetch_assoc()['c'];
        $totalUsers    = $conn->query("SELECT COUNT(*) c FROM users")->fetch_assoc()['c'];
        $totalBookings = $conn->query("SELECT COUNT(*) c FROM bookings")->fetch_assoc()['c'];
        $totalRevenue  = $conn->query("SELECT COALESCE(SUM(total_amount),0) s FROM bookings WHERE status='confirmed'")->fetch_assoc()['s'];
        ?>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
          <div style="background:rgba(229,9,20,0.06);border:1px solid rgba(229,9,20,0.15);border-radius:8px;padding:14px;text-align:center;">
            <div style="font-size:1.6rem;font-weight:800;color:var(--primary);"><?= $totalMovies ?></div>
            <div style="font-size:0.75rem;color:var(--text-3);">Movies</div>
          </div>
          <div style="background:rgba(70,211,105,0.06);border:1px solid rgba(70,211,105,0.15);border-radius:8px;padding:14px;text-align:center;">
            <div style="font-size:1.6rem;font-weight:800;color:var(--success);"><?= $totalUsers ?></div>
            <div style="font-size:0.75rem;color:var(--text-3);">Users</div>
          </div>
          <div style="background:rgba(245,166,35,0.06);border:1px solid rgba(245,166,35,0.15);border-radius:8px;padding:14px;text-align:center;">
            <div style="font-size:1.6rem;font-weight:800;color:var(--warning);"><?= $totalBookings ?></div>
            <div style="font-size:0.75rem;color:var(--text-3);">Bookings</div>
          </div>
          <div style="background:rgba(79,163,224,0.06);border:1px solid rgba(79,163,224,0.15);border-radius:8px;padding:14px;text-align:center;">
            <div style="font-size:1.4rem;font-weight:800;color:var(--info);">$<?= number_format($totalRevenue,0) ?></div>
            <div style="font-size:0.75rem;color:var(--text-3);">Revenue</div>
          </div>
        </div>
      </div>
    </div>
  </div>

</div><!-- /profileCols -->

<script>
// sync both avatar previews
document.getElementById('avatarInput').addEventListener('change', function() {
  if (this.files && this.files[0]) {
    const reader = new FileReader();
    reader.onload = e => {
      document.getElementById('avatarPreview').src  = e.target.result;
      document.getElementById('avatarPreview2').src = e.target.result;
    };
    reader.readAsDataURL(this.files[0]);
  }
});
document.getElementById('avatarInputHero').addEventListener('change', function() {
  document.getElementById('avatarInput').files = this.files;
  document.getElementById('avatarInput').dispatchEvent(new Event('change'));
});
// password match indicator
document.getElementById('confirm_password').addEventListener('input', function() {
  const nw = document.getElementById('new_password').value;
  this.style.borderColor = (this.value && this.value !== nw) ? 'var(--danger)' : '';
});
</script>
<input type="file" id="avatarInputHero" accept="image/*" style="display:none;">
<style>@media(max-width:900px){#profileCols{grid-template-columns:1fr!important;}}</style>
<?php include 'includes/footer.php'; ?>
