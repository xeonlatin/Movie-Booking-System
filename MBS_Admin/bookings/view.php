<?php
session_start();
require_once '../includes/auth_guard.php';
require_once '../includes/db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: index.php"); exit(); }

$booking = $conn->query("
    SELECT b.*, u.full_name AS user_name, u.email AS user_email, u.phone AS user_phone,
           m.title AS movie_title, m.genre, m.rating AS movie_rating,
           s.show_date, s.start_time, s.end_time, s.screen_no, s.price, s.vip_price,
           t.name AS theater_name, t.city
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN showtimes s ON b.showtime_id = s.id
    JOIN movies m ON s.movie_id = m.id
    JOIN theaters t ON m.theater_id = t.id
    WHERE b.id=$id
")->fetch_assoc();

if (!$booking) { header("Location: index.php?error=Booking+not+found"); exit(); }

$seats = $conn->query("SELECT seat FROM booked_seats WHERE showtime_id={$booking['showtime_id']} AND user_id=(SELECT user_id FROM bookings WHERE id=$id)");

$sc = ['confirmed'=>'success','pending'=>'warning','cancelled'=>'danger','refunded'=>'info'][$booking['status']] ?? 'muted';

$pageTitle='Booking #'.$booking['booking_ref'];
$breadcrumbs=[['label'=>'Dashboard','url'=>'../dashboard.php'],['label'=>'Bookings','url'=>'index.php'],['label'=>$booking['booking_ref']]];
$depth=1;
include '../includes/header.php';
?>
<div class="page-header">
  <div class="page-title"><h1>Booking Details</h1><p>Reference: <code style="color:var(--primary);"><?= htmlspecialchars($booking['booking_ref']) ?></code></p></div>
  <div class="page-actions">
    <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> All Bookings</a>
    <?php if ($booking['status']==='pending'): ?>
    <a href="index.php?confirm=<?= $id ?>" class="btn btn-success" onclick="return confirm('Confirm this booking?')"><i class="fas fa-check"></i> Confirm</a>
    <?php endif; ?>
    <?php if (in_array($booking['status'],['confirmed','pending'])): ?>
    <a href="index.php?cancel=<?= $id ?>" class="btn btn-danger" onclick="return confirm('Cancel this booking?')"><i class="fas fa-times"></i> Cancel</a>
    <?php endif; ?>
  </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;margin-bottom:24px;" class="detail-panel-row">
  <div class="panel">
    <div class="panel-header"><h2><i class="fas fa-ticket-alt"></i> Booking Info</h2></div>
    <div class="panel-body">
      <div class="detail-grid">
        <div class="detail-item"><span class="detail-label">Booking Ref</span><span class="detail-value" style="color:var(--primary);font-family:monospace;"><?= htmlspecialchars($booking['booking_ref']) ?></span></div>
        <div class="detail-item"><span class="detail-label">Status</span><span class="badge badge-<?= $sc ?>"><?= ucfirst($booking['status']) ?></span></div>
        <div class="detail-item"><span class="detail-label">Seats</span><span class="detail-value"><?= $booking['seats'] ?></span></div>
        <div class="detail-item"><span class="detail-label">Total Amount</span><span class="detail-value" style="color:var(--success);font-weight:700;font-size:1rem;">$<?= number_format($booking['total_amount'],2) ?></span></div>
        <div class="detail-item"><span class="detail-label">Booked On</span><span class="detail-value"><?= date('M j, Y g:i A', strtotime($booking['created_at'])) ?></span></div>
      </div>
      <?php if ($seats->num_rows > 0): ?>
      <div style="margin-top:14px;">
        <span class="detail-label" style="display:block;margin-bottom:6px;">Seat Numbers</span>
        <div style="display:flex;flex-wrap:wrap;gap:6px;">
          <?php while ($seat = $seats->fetch_assoc()): ?>
          <span class="badge badge-primary"><i class="fas fa-chair"></i> <?= htmlspecialchars($seat['seat']) ?></span>
          <?php endwhile; ?>
        </div>
      </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="panel">
    <div class="panel-header"><h2><i class="fas fa-user"></i> Customer</h2></div>
    <div class="panel-body">
      <div class="detail-grid">
        <div class="detail-item"><span class="detail-label">Name</span><span class="detail-value"><?= htmlspecialchars($booking['user_name']) ?></span></div>
        <div class="detail-item"><span class="detail-label">Email</span><span class="detail-value"><?= htmlspecialchars($booking['user_email']) ?></span></div>
        <div class="detail-item"><span class="detail-label">Phone</span><span class="detail-value"><?= htmlspecialchars($booking['user_phone'] ?? '—') ?></span></div>
      </div>
      <div style="margin-top:14px;">
        <a href="../users/view.php?id=<?= $booking['user_id'] ?>" class="btn btn-info btn-sm"><i class="fas fa-user"></i> View Full Profile</a>
      </div>
    </div>
  </div>
</div>

<div class="panel">
  <div class="panel-header"><h2><i class="fas fa-film"></i> Movie & Show Details</h2></div>
  <div class="panel-body">
    <div class="detail-grid" style="grid-template-columns:repeat(auto-fill,minmax(200px,1fr));">
      <div class="detail-item"><span class="detail-label">Movie</span><span class="detail-value"><?= htmlspecialchars($booking['movie_title']) ?></span></div>
      <div class="detail-item"><span class="detail-label">Genre</span><span class="detail-value"><?= htmlspecialchars($booking['genre']) ?></span></div>
      <div class="detail-item"><span class="detail-label">Rating</span><span class="badge badge-muted"><?= $booking['movie_rating'] ?></span></div>
      <div class="detail-item"><span class="detail-label">Theater</span><span class="detail-value"><?= htmlspecialchars($booking['theater_name']) ?></span></div>
      <div class="detail-item"><span class="detail-label">City</span><span class="detail-value"><?= htmlspecialchars($booking['city']) ?></span></div>
      <div class="detail-item"><span class="detail-label">Screen</span><span class="detail-value">Screen <?= $booking['screen_no'] ?></span></div>
      <div class="detail-item"><span class="detail-label">Show Date</span><span class="detail-value"><?= date('l, F j, Y', strtotime($booking['show_date'])) ?></span></div>
      <div class="detail-item"><span class="detail-label">Show Time</span><span class="detail-value"><?= date('g:i A', strtotime($booking['start_time'])) ?><?= $booking['end_time'] ? ' – '.date('g:i A', strtotime($booking['end_time'])) : '' ?></span></div>
      <div class="detail-item"><span class="detail-label">Ticket Price</span><span class="detail-value">Standard: $<?= number_format($booking['price'],2) ?> / VIP: $<?= number_format($booking['vip_price'],2) ?></span></div>
    </div>
  </div>
</div>
<style>@media(max-width:768px){.detail-panel-row{grid-template-columns:1fr!important;}}</style>
<?php include '../includes/footer.php'; ?>
