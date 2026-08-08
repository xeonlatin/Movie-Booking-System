<?php
session_start();
require_once '../includes/auth_guard.php';
require_once '../includes/db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: index.php"); exit(); }
$user = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();
if (!$user) { header("Location: index.php?error=User+not+found"); exit(); }

$bookings = $conn->query("
    SELECT b.*, m.title AS movie_title, s.show_date, s.start_time
    FROM bookings b
    JOIN showtimes s ON b.showtime_id = s.id
    JOIN movies m ON s.movie_id = m.id
    WHERE b.user_id=$id ORDER BY b.created_at DESC
");

$pageTitle = htmlspecialchars($user['full_name']);
$breadcrumbs=[['label'=>'Dashboard','url'=>'../dashboard.php'],['label'=>'Users','url'=>'index.php'],['label'=>htmlspecialchars($user['full_name'])]];
$depth=1;
include '../includes/header.php';

$avatarSrc = ($user['avatar'] && $user['avatar'] !== 'default-avatar.png')
  ? '../uploads/avatars/'.htmlspecialchars($user['avatar'])
  : 'https://ui-avatars.com/api/?name='.urlencode($user['full_name']).'&background=e50914&color=fff&size=160';
$sc = ['active'=>'success','inactive'=>'muted','banned'=>'danger'][$user['status']] ?? 'muted';
?>
<div class="page-header">
  <div class="page-title"><h1>User Profile</h1></div>
  <div class="page-actions"><a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> All Users</a></div>
</div>

<div class="profile-hero">
  <div class="profile-hero-avatar">
    <img src="<?= $avatarSrc ?>" alt="Avatar" onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($user['full_name']) ?>&background=e50914&color=fff&size=160'">
  </div>
  <div class="profile-hero-info">
    <h2><?= htmlspecialchars($user['full_name']) ?></h2>
    <span class="badge badge-<?= $sc ?>" style="margin-bottom:8px;"><span class="dot dot-<?= $sc ?>"></span><?= ucfirst($user['status']) ?></span>
    <p>@<?= htmlspecialchars($user['username']) ?> &bull; Member since <?= date('F Y', strtotime($user['created_at'])) ?></p>
    <div style="margin-top:10px;display:flex;gap:8px;flex-wrap:wrap;">
      <?php if ($user['status'] !== 'banned'): ?>
      <a href="index.php?ban=<?= $id ?>" class="btn btn-warning btn-sm" onclick="return confirm('Ban this user?')"><i class="fas fa-ban"></i> Ban User</a>
      <?php else: ?>
      <a href="index.php?activate=<?= $id ?>" class="btn btn-success btn-sm" onclick="return confirm('Activate this user?')"><i class="fas fa-check"></i> Activate</a>
      <?php endif; ?>
      <a href="#" class="btn btn-danger btn-sm"
         data-delete="<?= htmlspecialchars($user['full_name']) ?>"
         data-href="index.php?delete=<?= $id ?>"><i class="fas fa-trash"></i> Delete</a>
    </div>
  </div>
</div>

<div class="chart-row">
  <div class="panel">
    <div class="panel-header"><h2><i class="fas fa-id-card"></i> Account Details</h2></div>
    <div class="panel-body">
      <div class="detail-grid">
        <div class="detail-item"><span class="detail-label">Full Name</span><span class="detail-value"><?= htmlspecialchars($user['full_name']) ?></span></div>
        <div class="detail-item"><span class="detail-label">Username</span><span class="detail-value">@<?= htmlspecialchars($user['username']) ?></span></div>
        <div class="detail-item"><span class="detail-label">Email</span><span class="detail-value"><?= htmlspecialchars($user['email']) ?></span></div>
        <div class="detail-item"><span class="detail-label">Phone</span><span class="detail-value"><?= htmlspecialchars($user['phone'] ?? '—') ?></span></div>
        <div class="detail-item"><span class="detail-label">Registered</span><span class="detail-value"><?= date('F j, Y', strtotime($user['created_at'])) ?></span></div>
        <div class="detail-item"><span class="detail-label">Last Updated</span><span class="detail-value"><?= date('F j, Y', strtotime($user['updated_at'])) ?></span></div>
      </div>
    </div>
  </div>
  <div class="panel">
    <div class="panel-header"><h2><i class="fas fa-chart-bar"></i> Booking Stats</h2></div>
    <div class="panel-body">
      <?php
      $totalB  = $conn->query("SELECT COUNT(*) c FROM bookings WHERE user_id=$id")->fetch_assoc()['c'];
      $totalR  = $conn->query("SELECT COALESCE(SUM(total_amount),0) s FROM bookings WHERE user_id=$id AND status='confirmed'")->fetch_assoc()['s'];
      $lastB   = $conn->query("SELECT created_at FROM bookings WHERE user_id=$id ORDER BY created_at DESC LIMIT 1")->fetch_assoc();
      ?>
      <div class="stat-grid" style="margin-bottom:0;">
        <div class="stat-card" data-color="gold" style="padding:16px;">
          <div class="stat-value" style="font-size:1.6rem;"><?= $totalB ?></div>
          <div class="stat-label">Total Bookings</div>
        </div>
        <div class="stat-card" data-color="green" style="padding:16px;">
          <div class="stat-value" style="font-size:1.6rem;">$<?= number_format($totalR,2) ?></div>
          <div class="stat-label">Total Spent</div>
        </div>
      </div>
      <?php if ($lastB): ?>
      <p style="font-size:0.8rem;color:var(--text-3);margin-top:14px;"><i class="fas fa-clock" style="margin-right:5px;"></i>Last booking: <?= date('M j, Y', strtotime($lastB['created_at'])) ?></p>
      <?php endif; ?>
    </div>
  </div>
</div>

<div class="panel">
  <div class="panel-header"><h2><i class="fas fa-ticket-alt"></i> Booking History</h2></div>
  <div class="table-wrap">
    <table>
      <thead><tr><th>Ref</th><th>Movie</th><th>Show Date</th><th>Seats</th><th>Amount</th><th>Status</th><th>Booked</th></tr></thead>
      <tbody>
        <?php if ($bookings->num_rows === 0): ?>
        <tr><td colspan="7"><div class="empty-state"><i class="fas fa-ticket-alt"></i><h3>No bookings yet</h3></div></td></tr>
        <?php else: while ($b = $bookings->fetch_assoc()):
          $sc2 = ['confirmed'=>'success','pending'=>'warning','cancelled'=>'danger','refunded'=>'info'][$b['status']] ?? 'muted';
        ?>
        <tr>
          <td><code style="color:var(--primary);font-size:0.75rem;"><?= htmlspecialchars($b['booking_ref']) ?></code></td>
          <td><?= htmlspecialchars($b['movie_title']) ?></td>
          <td style="font-size:0.82rem;"><?= date('M j, Y', strtotime($b['show_date'])) ?> <?= date('g:i A', strtotime($b['start_time'])) ?></td>
          <td><?= $b['seats'] ?></td>
          <td><strong>$<?= number_format($b['total_amount'],2) ?></strong></td>
          <td><span class="badge badge-<?= $sc2 ?>"><?= ucfirst($b['status']) ?></span></td>
          <td style="font-size:0.8rem;color:var(--text-3);"><?= date('M j, Y', strtotime($b['created_at'])) ?></td>
        </tr>
        <?php endwhile; endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
