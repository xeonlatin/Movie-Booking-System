<?php
session_start();
require_once '../includes/auth_guard.php';
require_once '../includes/db.php';

// Ban/Unban/Delete
if (isset($_GET['ban'])) {
    $conn->query("UPDATE users SET status='banned' WHERE id=".(int)$_GET['ban']);
    header("Location: index.php?success=".urlencode("User banned.")); exit();
}
if (isset($_GET['activate'])) {
    $conn->query("UPDATE users SET status='active' WHERE id=".(int)$_GET['activate']);
    header("Location: index.php?success=".urlencode("User activated.")); exit();
}
if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM users WHERE id=".(int)$_GET['delete']);
    header("Location: index.php?success=".urlencode("User deleted.")); exit();
}

$users = $conn->query("
    SELECT u.*, COUNT(b.id) AS booking_count
    FROM users u
    LEFT JOIN bookings b ON b.user_id = u.id
    GROUP BY u.id ORDER BY u.created_at DESC
");

$pageTitle='Users';
$breadcrumbs=[['label'=>'Dashboard','url'=>'../dashboard.php'],['label'=>'Users']];
$depth=1;
include '../includes/header.php';
?>
<div class="page-header">
  <div class="page-title"><h1>Registered Users</h1><p>View and manage all user accounts.</p></div>
</div>

<div class="filter-bar">
  <div class="search-wrap">
    <i class="fas fa-search si"></i>
    <input type="text" id="tableSearch" placeholder="Search name, email, username…">
  </div>
  <select class="filter-select" id="statusFilter">
    <option value="">All Status</option>
    <option value="active">Active</option>
    <option value="inactive">Inactive</option>
    <option value="banned">Banned</option>
  </select>
  <span style="color:var(--text-3);font-size:0.82rem;">Total: <strong id="rowCount"><?= $users->num_rows ?></strong> users</span>
</div>

<div class="panel">
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>User</th><th>Email</th><th>Phone</th><th>Bookings</th><th>Joined</th><th>Status</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php while ($u = $users->fetch_assoc()):
          $sc = ['active'=>'success','inactive'=>'muted','banned'=>'danger'][$u['status']] ?? 'muted';
          $avatarSrc = $u['avatar'] && $u['avatar'] !== 'default-avatar.png'
            ? '../uploads/avatars/'.htmlspecialchars($u['avatar'])
            : 'https://ui-avatars.com/api/?name='.urlencode($u['full_name']).'&background=333&color=fff&size=80';
        ?>
        <tr data-status="<?= $u['status'] ?>">
          <td style="color:var(--text-3);"><?= $u['id'] ?></td>
          <td>
            <div style="display:flex;align-items:center;gap:10px;">
              <img src="<?= $avatarSrc ?>" class="table-avatar" alt=""
                   onerror="this.src='https://ui-avatars.com/api/?name=<?= urlencode($u['full_name']) ?>&background=333&color=fff&size=80'">
              <div>
                <div style="font-weight:600;"><?= htmlspecialchars($u['full_name']) ?></div>
                <div style="font-size:0.75rem;color:var(--text-3);">@<?= htmlspecialchars($u['username']) ?></div>
              </div>
            </div>
          </td>
          <td style="font-size:0.82rem;"><?= htmlspecialchars($u['email']) ?></td>
          <td style="font-size:0.82rem;color:var(--text-2);"><?= htmlspecialchars($u['phone'] ?? '—') ?></td>
          <td><span class="badge badge-muted"><i class="fas fa-ticket-alt"></i> <?= $u['booking_count'] ?></span></td>
          <td style="font-size:0.8rem;color:var(--text-3);"><?= date('M j, Y', strtotime($u['created_at'])) ?></td>
          <td><span class="badge badge-<?= $sc ?>"><span class="dot dot-<?= $sc ?>"></span><?= ucfirst($u['status']) ?></span></td>
          <td>
            <div class="btn-group">
              <a href="view.php?id=<?= $u['id'] ?>" class="btn btn-info btn-icon btn-sm" title="View"><i class="fas fa-eye"></i></a>
              <?php if ($u['status'] !== 'banned'): ?>
              <a href="index.php?ban=<?= $u['id'] ?>" class="btn btn-warning btn-icon btn-sm" title="Ban"
                 onclick="return confirm('Ban this user?')"><i class="fas fa-ban"></i></a>
              <?php else: ?>
              <a href="index.php?activate=<?= $u['id'] ?>" class="btn btn-success btn-icon btn-sm" title="Activate"
                 onclick="return confirm('Activate this user?')"><i class="fas fa-check"></i></a>
              <?php endif; ?>
              <a href="#" class="btn btn-danger btn-icon btn-sm" title="Delete"
                 data-delete="<?= htmlspecialchars($u['full_name']) ?>"
                 data-href="index.php?delete=<?= $u['id'] ?>"><i class="fas fa-trash"></i></a>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
