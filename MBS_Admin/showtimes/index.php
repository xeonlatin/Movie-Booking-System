<?php
session_start();
require_once '../includes/auth_guard.php';
require_once '../includes/db.php';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM showtimes WHERE id=$id");
    header("Location: index.php?success=".urlencode("Showtime deleted.")); exit();
}

$showtimes = $conn->query("
    SELECT s.*, m.title AS movie_title, t.name AS theater_name
    FROM showtimes s
    JOIN movies m ON s.movie_id = m.id
    JOIN theaters t ON m.theater_id = t.id
    ORDER BY s.show_date DESC, s.start_time ASC
");

$pageTitle='Showtimes';
$breadcrumbs=[['label'=>'Dashboard','url'=>'../dashboard.php'],['label'=>'Showtimes']];
$depth=1;
include '../includes/header.php';
?>
<div class="page-header">
  <div class="page-title"><h1>Showtimes</h1><p>Manage all movie show schedules.</p></div>
  <div class="page-actions"><a href="add.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Showtime</a></div>
</div>

<div class="filter-bar">
  <div class="search-wrap">
    <i class="fas fa-search si"></i>
    <input type="text" id="tableSearch" placeholder="Search movie, theater…">
  </div>
  <select class="filter-select" id="statusFilter">
    <option value="">All Status</option>
    <option value="active">Active</option>
    <option value="cancelled">Cancelled</option>
    <option value="housefull">Housefull</option>
    <option value="completed">Completed</option>
  </select>
  <span style="color:var(--text-3);font-size:0.82rem;">Showing <strong id="rowCount"><?= $showtimes->num_rows ?></strong> showtimes</span>
</div>

<div class="panel">
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Movie</th><th>Theater</th><th>Date</th><th>Time</th><th>Screen</th><th>Price</th><th>VIP</th><th>Seats</th><th>Status</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php while ($s = $showtimes->fetch_assoc()):
          $sc = ['active'=>'success','cancelled'=>'danger','housefull'=>'warning','completed'=>'muted'][$s['status']] ?? 'muted';
          $occ = $s['total_seats'] > 0 ? round(($s['booked_seats']/$s['total_seats'])*100) : 0;
          $occColor = $occ >= 90 ? '#e50914' : ($occ >= 60 ? '#f5a623' : '#46d369');
        ?>
        <tr data-status="<?= $s['status'] ?>">
          <td style="color:var(--text-3);"><?= $s['id'] ?></td>
          <td style="font-weight:600;"><?= htmlspecialchars($s['movie_title']) ?></td>
          <td style="font-size:0.82rem;color:var(--text-2);"><?= htmlspecialchars($s['theater_name']) ?></td>
          <td style="font-size:0.85rem;"><?= date('M j, Y', strtotime($s['show_date'])) ?></td>
          <td style="font-size:0.85rem;"><?= date('g:i A', strtotime($s['start_time'])) ?><?= $s['end_time'] ? ' – '.date('g:i A', strtotime($s['end_time'])) : '' ?></td>
          <td><span class="badge badge-info">Screen <?= $s['screen_no'] ?></span></td>
          <td style="font-weight:600;">$<?= number_format($s['price'],2) ?></td>
          <td style="color:var(--warning);">$<?= number_format($s['vip_price'],2) ?></td>
          <td>
            <div style="display:flex;align-items:center;gap:8px;">
              <div class="occupancy-bar"><div class="occupancy-fill" style="width:<?= $occ ?>%;background:<?= $occColor ?>;"></div></div>
              <span style="font-size:0.75rem;color:var(--text-3);"><?= $s['booked_seats'] ?>/<?= $s['total_seats'] ?></span>
            </div>
          </td>
          <td><span class="badge badge-<?= $sc ?>"><span class="dot dot-<?= $sc ?>"></span><?= ucfirst($s['status']) ?></span></td>
          <td>
            <div class="btn-group">
              <a href="edit.php?id=<?= $s['id'] ?>" class="btn btn-warning btn-icon btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
              <a href="#" class="btn btn-danger btn-icon btn-sm" title="Delete"
                 data-delete="<?= htmlspecialchars($s['movie_title'].' @ '.date('M j',strtotime($s['show_date']))) ?>"
                 data-href="index.php?delete=<?= $s['id'] ?>"><i class="fas fa-trash"></i></a>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
