<?php
session_start();
require_once 'includes/auth_guard.php';
require_once 'includes/db.php';

// Stats
$stats = [];
$stats['movies']   = $conn->query("SELECT COUNT(*) c FROM movies")->fetch_assoc()['c'];
$stats['theaters'] = $conn->query("SELECT COUNT(*) c FROM theaters WHERE status='active'")->fetch_assoc()['c'];
$stats['users']    = $conn->query("SELECT COUNT(*) c FROM users WHERE status='active'")->fetch_assoc()['c'];
$stats['bookings'] = $conn->query("SELECT COUNT(*) c FROM bookings")->fetch_assoc()['c'];
$stats['revenue']  = $conn->query("SELECT COALESCE(SUM(total_amount),0) s FROM bookings WHERE status='confirmed'")->fetch_assoc()['s'];
$stats['showtimes_active'] = $conn->query("SELECT COUNT(*) c FROM showtimes WHERE status='active'")->fetch_assoc()['c'];

// Monthly bookings (last 6 months)
$monthlyData = [];
for ($i = 5; $i >= 0; $i--) {
    $m = date('Y-m', strtotime("-$i months"));
    $res = $conn->query("SELECT COUNT(*) c, COALESCE(SUM(total_amount),0) r FROM bookings WHERE DATE_FORMAT(created_at,'%Y-%m')='$m'");
    $row = $res->fetch_assoc();
    $monthlyData[] = ['month' => date('M', strtotime($m.'-01')), 'count' => (int)$row['c'], 'revenue' => (float)$row['r']];
}

// Recent bookings
$recentBookings = $conn->query("
    SELECT b.id, b.booking_ref, b.total_amount, b.status, b.created_at,
           u.full_name AS user_name, m.title AS movie_title
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN showtimes s ON b.showtime_id = s.id
    JOIN movies m ON s.movie_id = m.id
    ORDER BY b.created_at DESC LIMIT 8
");

// Genre distribution
$genreRows = $conn->query("SELECT genre, COUNT(*) c FROM movies GROUP BY genre ORDER BY c DESC LIMIT 6");
$genres = []; while ($g = $genreRows->fetch_assoc()) $genres[] = $g;

// Top movies by bookings
$topMovies = $conn->query("
    SELECT m.title, COUNT(b.id) cnt, COALESCE(SUM(b.total_amount),0) rev
    FROM movies m
    LEFT JOIN showtimes s ON s.movie_id = m.id
    LEFT JOIN bookings b ON b.showtime_id = s.id
    GROUP BY m.id ORDER BY cnt DESC LIMIT 5
");

$pageTitle  = 'Dashboard';
$breadcrumbs = [['label'=>'Dashboard']];
$depth = 0;
$extraHead = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>';
include 'includes/header.php';
?>

<!-- Stats -->
<div class="page-header">
  <div class="page-title">
    <h1>Dashboard Overview</h1>
    <p>Welcome back, <?= htmlspecialchars(explode(' ',$_SESSION['admin_name'])[0]) ?>! Here's what's happening today.</p>
  </div>
  <div class="page-actions">
    <a href="movies/add.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Movie</a>
    <a href="theaters/add.php" class="btn btn-secondary"><i class="fas fa-building"></i> Add Theater</a>
  </div>
</div>

<div class="stat-grid">
  <div class="stat-card" data-color="red">
    <div class="stat-card-top">
      <div class="stat-icon"><i class="fas fa-film"></i></div>
      <span class="stat-badge neutral"><i class="fas fa-database"></i> Total</span>
    </div>
    <div class="stat-value"><?= $stats['movies'] ?></div>
    <div class="stat-label">Movies</div>
  </div>
  <div class="stat-card" data-color="blue">
    <div class="stat-card-top">
      <div class="stat-icon"><i class="fas fa-building"></i></div>
      <span class="stat-badge up"><i class="fas fa-circle" style="font-size:0.5rem;"></i> Active</span>
    </div>
    <div class="stat-value"><?= $stats['theaters'] ?></div>
    <div class="stat-label">Active Theaters</div>
  </div>
  <div class="stat-card" data-color="green">
    <div class="stat-card-top">
      <div class="stat-icon"><i class="fas fa-users"></i></div>
      <span class="stat-badge up">Active</span>
    </div>
    <div class="stat-value"><?= $stats['users'] ?></div>
    <div class="stat-label">Registered Users</div>
  </div>
  <div class="stat-card" data-color="gold">
    <div class="stat-card-top">
      <div class="stat-icon"><i class="fas fa-ticket-alt"></i></div>
      <span class="stat-badge neutral">All Time</span>
    </div>
    <div class="stat-value"><?= $stats['bookings'] ?></div>
    <div class="stat-label">Total Bookings</div>
  </div>
  <div class="stat-card" data-color="green">
    <div class="stat-card-top">
      <div class="stat-icon"><i class="fas fa-dollar-sign"></i></div>
      <span class="stat-badge up">Confirmed</span>
    </div>
    <div class="stat-value">$<?= number_format($stats['revenue'], 0) ?></div>
    <div class="stat-label">Total Revenue</div>
  </div>
  <div class="stat-card" data-color="purple">
    <div class="stat-card-top">
      <div class="stat-icon"><i class="fas fa-clock"></i></div>
      <span class="stat-badge up">Live</span>
    </div>
    <div class="stat-value"><?= $stats['showtimes_active'] ?></div>
    <div class="stat-label">Active Showtimes</div>
  </div>
</div>

<!-- Charts -->
<div class="chart-row">
  <div class="panel">
    <div class="panel-header">
      <h2><i class="fas fa-chart-line"></i> Bookings (Last 6 Months)</h2>
    </div>
    <div class="panel-body">
      <div class="chart-wrap"><canvas id="bookingsChart"></canvas></div>
    </div>
  </div>
  <div class="panel">
    <div class="panel-header">
      <h2><i class="fas fa-chart-bar"></i> Revenue (Last 6 Months)</h2>
    </div>
    <div class="panel-body">
      <div class="chart-wrap"><canvas id="revenueChart"></canvas></div>
    </div>
  </div>
</div>

<div class="chart-row">
  <div class="panel">
    <div class="panel-header">
      <h2><i class="fas fa-chart-pie"></i> Movies by Genre</h2>
    </div>
    <div class="panel-body" style="display:flex;align-items:center;justify-content:center;">
      <div style="width:240px;height:240px;"><canvas id="genreChart"></canvas></div>
    </div>
  </div>
  <div class="panel">
    <div class="panel-header">
      <h2><i class="fas fa-fire"></i> Top Movies by Bookings</h2>
    </div>
    <div class="panel-body">
      <?php
      $topMovies->data_seek(0);
      $rank = 1;
      while ($tm = $topMovies->fetch_assoc()):
      ?>
      <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1px solid var(--border);">
        <div style="width:28px;height:28px;border-radius:50%;background:<?= $rank===1?'var(--primary)':($rank===2?'#666':'#333') ?>;display:flex;align-items:center;justify-content:center;font-size:0.75rem;font-weight:700;flex-shrink:0;"><?= $rank ?></div>
        <div style="flex:1;min-width:0;">
          <div style="font-weight:600;font-size:0.875rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($tm['title']) ?></div>
          <div style="font-size:0.75rem;color:var(--text-3);"><?= $tm['cnt'] ?> bookings &bull; $<?= number_format($tm['rev'],2) ?></div>
        </div>
        <div style="font-size:0.8rem;color:var(--success);font-weight:600;">$<?= number_format($tm['rev'],0) ?></div>
      </div>
      <?php $rank++; endwhile; ?>
    </div>
  </div>
</div>

<!-- Recent Bookings -->
<div class="panel">
  <div class="panel-header">
    <h2><i class="fas fa-history"></i> Recent Bookings</h2>
    <a href="bookings/index.php" class="btn btn-secondary btn-sm">View All</a>
  </div>
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Ref</th><th>User</th><th>Movie</th><th>Amount</th><th>Status</th><th>Date</th><th></th>
        </tr>
      </thead>
      <tbody>
        <?php while ($b = $recentBookings->fetch_assoc()): ?>
        <tr>
          <td><code style="font-size:0.75rem;color:var(--primary);"><?= htmlspecialchars($b['booking_ref']) ?></code></td>
          <td><?= htmlspecialchars($b['user_name']) ?></td>
          <td><?= htmlspecialchars($b['movie_title']) ?></td>
          <td><strong>$<?= number_format($b['total_amount'],2) ?></strong></td>
          <td>
            <?php
            $sc = ['confirmed'=>'success','pending'=>'warning','cancelled'=>'danger','refunded'=>'info'];
            $s = $b['status'];
            ?>
            <span class="badge badge-<?= $sc[$s]??'muted' ?>"><?= ucfirst($s) ?></span>
          </td>
          <td style="color:var(--text-3);font-size:0.8rem;"><?= date('M j, Y', strtotime($b['created_at'])) ?></td>
          <td><a href="bookings/view.php?id=<?= $b['id'] ?>" class="btn btn-info btn-icon btn-sm"><i class="fas fa-eye"></i></a></td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Quick Actions -->
<div class="panel">
  <div class="panel-header"><h2><i class="fas fa-bolt"></i> Quick Actions</h2></div>
  <div class="panel-body">
    <div style="display:flex;gap:12px;flex-wrap:wrap;">
      <a href="theaters/add.php"   class="btn btn-secondary"><i class="fas fa-building"></i> New Theater</a>
      <a href="movies/add.php"     class="btn btn-secondary"><i class="fas fa-film"></i> New Movie</a>
      <a href="showtimes/add.php"  class="btn btn-secondary"><i class="fas fa-clock"></i> New Showtime</a>
      <a href="promo_codes/add.php" class="btn btn-secondary"><i class="fas fa-tag"></i> New Promo</a>
      <a href="users/index.php"    class="btn btn-secondary"><i class="fas fa-users"></i> View Users</a>
      <a href="bookings/index.php" class="btn btn-secondary"><i class="fas fa-ticket-alt"></i> View Bookings</a>
    </div>
  </div>
</div>

<?php
$months    = json_encode(array_column($monthlyData, 'month'));
$bookingCounts = json_encode(array_column($monthlyData, 'count'));
$revenueCounts = json_encode(array_column($monthlyData, 'revenue'));
$genreLabels = json_encode(array_column($genres, 'genre'));
$genreCounts = json_encode(array_column($genres, 'c'));
$extraJs = <<<JS
<script>
const chartDefaults = {
  color: '#b3b3b3',
  font: { family: 'Inter' },
};
Chart.defaults.color = '#b3b3b3';
Chart.defaults.font.family = 'Inter';

// Bookings Line Chart
new Chart(document.getElementById('bookingsChart'), {
  type: 'line',
  data: {
    labels: $months,
    datasets: [{
      label: 'Bookings',
      data: $bookingCounts,
      borderColor: '#e50914',
      backgroundColor: 'rgba(229,9,20,0.1)',
      fill: true, tension: 0.4,
      pointBackgroundColor: '#e50914',
      pointRadius: 5,
    }]
  },
  options: {
    responsive: true, maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
      x: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#666' } },
      y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#666' }, beginAtZero: true }
    }
  }
});

// Revenue Bar Chart
new Chart(document.getElementById('revenueChart'), {
  type: 'bar',
  data: {
    labels: $months,
    datasets: [{
      label: 'Revenue (\$)',
      data: $revenueCounts,
      backgroundColor: 'rgba(70,211,105,0.2)',
      borderColor: '#46d369',
      borderWidth: 2, borderRadius: 6,
    }]
  },
  options: {
    responsive: true, maintainAspectRatio: false,
    plugins: { legend: { display: false } },
    scales: {
      x: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#666' } },
      y: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#666', callback: v => '\$'+v }, beginAtZero: true }
    }
  }
});

// Genre Doughnut
const genreColors = ['#e50914','#f5a623','#46d369','#4fa3e0','#9b59b6','#e67e22'];
new Chart(document.getElementById('genreChart'), {
  type: 'doughnut',
  data: {
    labels: $genreLabels,
    datasets: [{ data: $genreCounts, backgroundColor: genreColors, borderWidth: 0 }]
  },
  options: {
    responsive: true, maintainAspectRatio: false,
    plugins: {
      legend: { position: 'bottom', labels: { padding: 12, boxWidth: 12, font: { size: 11 } } }
    }
  }
});
</script>
JS;
include 'includes/footer.php';
?>
