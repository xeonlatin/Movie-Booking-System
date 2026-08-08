<?php
session_start();
require_once '../includes/auth_guard.php';
require_once '../includes/db.php';

if (isset($_GET['cancel'])) {
    $conn->query("UPDATE bookings SET status='cancelled' WHERE id=".(int)$_GET['cancel']);
    header("Location: index.php?success=".urlencode("Booking cancelled.")); exit();
}
if (isset($_GET['confirm'])) {
    $conn->query("UPDATE bookings SET status='confirmed' WHERE id=".(int)$_GET['confirm']);
    header("Location: index.php?success=".urlencode("Booking confirmed.")); exit();
}

$bookings = $conn->query("
    SELECT b.*, u.full_name AS user_name, u.email AS user_email,
           m.title AS movie_title, s.show_date, s.start_time
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN showtimes s ON b.showtime_id = s.id
    JOIN movies m ON s.movie_id = m.id
    ORDER BY b.created_at DESC
");

$pageTitle='Bookings';
$breadcrumbs=[['label'=>'Dashboard','url'=>'../dashboard.php'],['label'=>'Bookings']];
$depth=1;
include '../includes/header.php';
?>
<div class="page-header">
  <div class="page-title"><h1>All Bookings</h1><p>View and manage customer reservations.</p></div>
</div>

<div class="filter-bar">
  <div class="search-wrap">
    <i class="fas fa-search si"></i>
    <input type="text" id="tableSearch" placeholder="Search booking ref, user, movie…">
  </div>
  <select class="filter-select" id="statusFilter">
    <option value="">All Status</option>
    <option value="pending">Pending</option>
    <option value="confirmed">Confirmed</option>
    <option value="cancelled">Cancelled</option>
    <option value="refunded">Refunded</option>
  </select>
  <span style="color:var(--text-3);font-size:0.82rem;">Showing <strong id="rowCount"><?= $bookings->num_rows ?></strong></span>
</div>

<div class="panel">
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Ref</th><th>User</th><th>Movie</th><th>Show</th><th>Seats</th><th>Amount</th><th>Status</th><th>Date</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php while ($b = $bookings->fetch_assoc()):
          $sc = ['confirmed'=>'success','pending'=>'warning','cancelled'=>'danger','refunded'=>'info'][$b['status']] ?? 'muted';
        ?>
        <tr data-status="<?= $b['status'] ?>">
          <td><code style="font-size:0.75rem;color:var(--primary);"><?= htmlspecialchars($b['booking_ref']) ?></code></td>
          <td>
            <div style="font-weight:600;font-size:0.85rem;"><?= htmlspecialchars($b['user_name']) ?></div>
            <div style="font-size:0.73rem;color:var(--text-3);"><?= htmlspecialchars($b['user_email']) ?></div>
          </td>
          <td style="font-size:0.85rem;"><?= htmlspecialchars($b['movie_title']) ?></td>
          <td style="font-size:0.8rem;color:var(--text-2);"><?= date('M j',strtotime($b['show_date'])) ?> <?= date('g:i A',strtotime($b['start_time'])) ?></td>
          <td><?= $b['seats'] ?></td>
          <td><strong style="color:var(--success);">$<?= number_format($b['total_amount'],2) ?></strong></td>
          <td><span class="badge badge-<?= $sc ?>"><span class="dot dot-<?= $sc ?>"></span><?= ucfirst($b['status']) ?></span></td>
          <td style="font-size:0.78rem;color:var(--text-3);"><?= date('M j, Y', strtotime($b['created_at'])) ?></td>
          <td>
            <div class="btn-group">
              <a href="view.php?id=<?= $b['id'] ?>" class="btn btn-info btn-icon btn-sm" title="View"><i class="fas fa-eye"></i></a>
              <?php if ($b['status'] === 'pending'): ?>
              <a href="index.php?confirm=<?= $b['id'] ?>" class="btn btn-success btn-icon btn-sm" title="Confirm" onclick="return confirm('Confirm this booking?')"><i class="fas fa-check"></i></a>
              <?php endif; ?>
              <?php if ($b['status'] === 'confirmed' || $b['status'] === 'pending'): ?>
              <a href="index.php?cancel=<?= $b['id'] ?>" class="btn btn-danger btn-icon btn-sm" title="Cancel" onclick="return confirm('Cancel this booking?')"><i class="fas fa-times"></i></a>
              <?php endif; ?>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
