<?php
session_start();
if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php"); exit();
}
require_once 'includes/db.php';

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = 'Please fill in all fields.';
    } else {
        $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $admin = $stmt->get_result()->fetch_assoc();

        if ($admin && password_verify($password, $admin['password'])) {
            $_SESSION['admin_id']       = $admin['id'];
            $_SESSION['admin_name']     = $admin['full_name'];
            $_SESSION['admin_email']    = $admin['email'];
            $_SESSION['admin_avatar']   = $admin['avatar'];
            $_SESSION['admin_role']     = $admin['role'];
            $_SESSION['admin_username'] = $admin['username'];
            header("Location: dashboard.php"); exit();
        } else {
            $error = 'Invalid email or password. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — CineMax</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="css/admin.css">
</head>
<body>
<div class="login-page">
  <div class="login-bg"></div>
  <div class="login-grid"></div>

  <!-- Floating film reel decorations -->
  <div style="position:absolute;top:10%;left:5%;font-size:5rem;color:rgba(229,9,20,0.04);transform:rotate(-20deg);pointer-events:none;"><i class="fas fa-film"></i></div>
  <div style="position:absolute;bottom:10%;right:5%;font-size:7rem;color:rgba(229,9,20,0.04);transform:rotate(15deg);pointer-events:none;"><i class="fas fa-video"></i></div>
  <div style="position:absolute;top:50%;left:2%;font-size:4rem;color:rgba(229,9,20,0.03);pointer-events:none;"><i class="fas fa-ticket-alt"></i></div>

  <div class="login-box">
    <div class="login-logo">
      <div class="login-logo-icon"><i class="fas fa-film"></i></div>
      <div class="login-logo-text">Cine<span>Max</span></div>
    </div>
    <div class="login-subtitle"><i class="fas fa-lock" style="margin-right:6px;"></i>Admin Control Panel</div>

    <div class="login-form">
      <h2>Welcome back</h2>
      <p>Sign in to manage your cinema platform</p>

      <?php if ($error): ?>
        <div class="alert alert-danger" style="margin-bottom:20px;">
          <i class="fas fa-exclamation-circle"></i>
          <span><?= htmlspecialchars($error) ?></span>
        </div>
      <?php endif; ?>

      <form method="POST" action="">
        <div class="form-group" style="margin-bottom:16px;">
          <label class="form-label">Email Address</label>
          <div class="input-icon-wrap">
            <i class="fas fa-envelope input-icon"></i>
            <input type="email" name="email" class="form-control"
                   placeholder="admin@moviebooking.com"
                   value="<?= htmlspecialchars($email) ?>" required autofocus>
          </div>
        </div>

        <div class="form-group" style="margin-bottom:24px;">
          <label class="form-label">Password</label>
          <div class="pw-wrap">
            <i class="fas fa-lock input-icon" style="position:absolute;left:12px;top:50%;transform:translateY(-50%);color:var(--text-3);font-size:0.9rem;"></i>
            <input type="password" name="password" class="form-control"
                   placeholder="••••••••"
                   style="padding-left:38px;padding-right:40px;" required>
            <i class="fas fa-eye pw-eye"></i>
          </div>
        </div>

        <button type="submit" class="login-btn">
          <i class="fas fa-sign-in-alt"></i> Sign In to Dashboard
        </button>
      </form>
    </div>

    <div class="login-footer">
      <a href="../mbs_fixed/index.php" style="color:var(--text-3);font-size:0.78rem;">
        <i class="fas fa-arrow-left" style="margin-right:4px;"></i>Back to CineMax Website
      </a>
    </div>
  </div>
</div>
<script src="js/admin.js"></script>
<script>
document.querySelectorAll('.pw-eye').forEach(eye => {
  eye.addEventListener('click', function() {
    const inp = this.closest('.pw-wrap').querySelector('input');
    if (inp.type === 'password') { inp.type = 'text'; this.classList.replace('fa-eye','fa-eye-slash'); }
    else { inp.type = 'password'; this.classList.replace('fa-eye-slash','fa-eye'); }
  });
});
</script>
</body>
</html>
