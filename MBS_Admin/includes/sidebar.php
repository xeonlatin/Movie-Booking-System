<?php
$current  = basename($_SERVER['PHP_SELF']);
$dir      = basename(dirname($_SERVER['PHP_SELF']));
$isRoot   = ($dir === 'mbs_admin' || $dir === '');   // dashboard, profile, login
$base     = $isRoot ? '' : '../';                     // prefix for root-level pages

function isActive(array $pages, array $dirs = []): string {
    global $current, $dir;
    return (in_array($current, $pages) || in_array($dir, $dirs)) ? 'active' : '';
}

$adminAvatar = $_SESSION['admin_avatar'] ?? 'default-avatar.png';
$adminName   = $_SESSION['admin_name']   ?? 'Admin';
$adminRole   = $_SESSION['admin_role']   ?? 'admin';
$adminAvatarSrc = 'https://ui-avatars.com/api/?name=' . urlencode($adminName) . '&background=e50914&color=fff&size=80';
$localAvatar = $base . 'uploads/avatars/' . $adminAvatar;
?>
<aside class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <div class="sidebar-logo-icon"><i class="fas fa-film"></i></div>
    <div class="sidebar-logo-text">Cine<span>Max</span>
      <small style="font-size:0.55rem;color:var(--text-3);font-weight:400;display:block;line-height:1;margin-top:2px;">ADMIN PANEL</small>
    </div>
  </div>

  <nav class="sidebar-nav">
    <div class="sidebar-section-title sidebar-label">Overview</div>

    <div class="sidebar-item">
      <a href="<?= $base ?>dashboard.php" class="<?= isActive(['dashboard.php']) ?>">
        <i class="fas fa-th-large"></i>
        <span class="sidebar-label">Dashboard</span>
      </a>
    </div>

    <div class="sidebar-section-title sidebar-label" style="margin-top:10px;">Cinema</div>

    <div class="sidebar-item">
      <a href="<?= $base ?>theaters/index.php" class="<?= isActive(['index.php','add.php','edit.php'], ['theaters']) ?>">
        <i class="fas fa-building"></i>
        <span class="sidebar-label">Theaters</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="<?= $base ?>movies/index.php" class="<?= isActive(['index.php','add.php','edit.php'], ['movies']) ?>">
        <i class="fas fa-film"></i>
        <span class="sidebar-label">Movies</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="<?= $base ?>kids_movies/index.php" class="<?= isActive(['index.php','add.php','edit.php'], ['kids_movies']) ?>">
        <i class="fas fa-film"></i>
        <span class="sidebar-label">Kids Movies</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="<?= $base ?>showtimes/index.php" class="<?= isActive(['index.php','add.php','edit.php'], ['showtimes']) ?>">
        <i class="fas fa-clock"></i>
        <span class="sidebar-label">Showtimes</span>
      </a>
    </div>

    <div class="sidebar-section-title sidebar-label" style="margin-top:10px;">People & Sales</div>

    <div class="sidebar-item">
      <a href="<?= $base ?>users/index.php" class="<?= isActive(['index.php','view.php'], ['users']) ?>">
        <i class="fas fa-users"></i>
        <span class="sidebar-label">Users</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="<?= $base ?>bookings/index.php" class="<?= isActive(['index.php','view.php'], ['bookings']) ?>">
        <i class="fas fa-ticket-alt"></i>
        <span class="sidebar-label">Bookings</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="<?= $base ?>promo_codes/index.php" class="<?= isActive(['index.php','add.php','edit.php'], ['promo_codes']) ?>">
        <i class="fas fa-tag"></i>
        <span class="sidebar-label">Promo Codes</span>
      </a>
    </div>

    <div class="sidebar-section-title sidebar-label" style="margin-top:10px;">Account</div>

    <div class="sidebar-item">
      <a href="<?= $base ?>profile.php" class="<?= isActive(['profile.php']) ?>">
        <i class="fas fa-user-circle"></i>
        <span class="sidebar-label">My Profile</span>
      </a>
    </div>

    <div class="sidebar-item">
      <a href="<?= $base ?>logout.php" style="color:var(--danger);">
        <i class="fas fa-sign-out-alt"></i>
        <span class="sidebar-label">Logout</span>
      </a>
    </div>
  </nav>

  <div class="sidebar-footer">
    <div class="sidebar-admin-card">
      <img src="<?= htmlspecialchars($localAvatar) ?>"
           class="sidebar-admin-avatar" alt="Avatar"
           onerror="this.src='<?= $adminAvatarSrc ?>'">
      <div class="sidebar-admin-info sidebar-label">
        <div class="sidebar-admin-name"><?= htmlspecialchars($adminName) ?></div>
        <div class="sidebar-admin-role"><?= ucfirst(str_replace('_',' ',$adminRole)) ?></div>
      </div>
    </div>
  </div>
</aside>
<div class="mobile-overlay" id="mobileOverlay"></div>
