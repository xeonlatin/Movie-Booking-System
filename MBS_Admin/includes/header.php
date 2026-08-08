<?php
// $pageTitle   — page title (required)
// $breadcrumbs — array of ['label','url'] (optional)
// $depth       — 0 = root (dashboard/profile), 1 = sub-folder (movies/ etc.)
$depth  = $depth ?? 1;
$base   = $depth === 0 ? '' : '../';
$adminAvBase = $base . 'uploads/avatars/';
$adminAv     = $_SESSION['admin_avatar'] ?? 'default-avatar.png';
$adminAvSrc  = 'https://ui-avatars.com/api/?name=' . urlencode($_SESSION['admin_name'] ?? 'A') . '&background=e50914&color=fff&size=40';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle ?? 'Admin') ?> — CineMax Admin</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="<?= $base ?>css/admin.css">
  <?= $extraHead ?? '' ?>
</head>
<body>
<div class="admin-layout">

<?php include __DIR__ . '/sidebar.php'; ?>

<div class="main-content" id="mainContent">

  <!-- Topbar -->
  <div class="topbar">
    <div class="topbar-left">
      <button class="sidebar-toggle" id="sidebarToggle" title="Toggle Sidebar">
        <i class="fas fa-bars"></i>
      </button>
      <nav class="breadcrumb">
        <?php if (!empty($breadcrumbs)): ?>
          <?php foreach ($breadcrumbs as $i => $bc): ?>
            <?php if ($i < count($breadcrumbs) - 1): ?>
              <a href="<?= htmlspecialchars($bc['url'] ?? '#') ?>"><?= htmlspecialchars($bc['label']) ?></a>
              <span class="sep"><i class="fas fa-chevron-right" style="font-size:0.6rem;"></i></span>
            <?php else: ?>
              <span class="current"><?= htmlspecialchars($bc['label']) ?></span>
            <?php endif; ?>
          <?php endforeach; ?>
        <?php else: ?>
          <span class="current"><?= htmlspecialchars($pageTitle ?? '') ?></span>
        <?php endif; ?>
      </nav>
    </div>

    <div class="topbar-right">
      <div class="topbar-search">
        <i class="fas fa-search search-icon"></i>
        <input type="text" id="tableSearch" placeholder="Search table…">
      </div>
      <a href="<?= $base ?>../mbs_fixed/index.php"
         class="topbar-btn" title="View Live Site" target="_blank">
        <i class="fas fa-external-link-alt"></i>
        <span style="font-size:0.78rem;">Live Site</span>
      </a>
      <div class="dropdown">
        <button class="topbar-btn">
          <img src="<?= htmlspecialchars($adminAvBase . $adminAv) ?>"
               style="width:26px;height:26px;border-radius:50%;object-fit:cover;border:2px solid var(--primary);"
               onerror="this.src='<?= $adminAvSrc ?>'">
          <span style="font-size:0.82rem;"><?= htmlspecialchars(explode(' ', $_SESSION['admin_name'] ?? 'Admin')[0]) ?></span>
          <i class="fas fa-chevron-down" style="font-size:0.65rem;"></i>
        </button>
        <div class="dropdown-menu-top">
          <a href="<?= $base ?>profile.php"><i class="fas fa-user-circle"></i> My Profile</a>
          <a href="<?= $base ?>dashboard.php"><i class="fas fa-th-large"></i> Dashboard</a>
          <hr class="sep">
          <a href="<?= $base ?>logout.php" style="color:var(--danger);"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Page Content -->
  <div class="page-content">
