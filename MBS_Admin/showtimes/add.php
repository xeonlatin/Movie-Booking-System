<?php
session_start();
require_once '../includes/auth_guard.php';
require_once '../includes/db.php';

$movies = $conn->query("SELECT m.id, m.title, m.duration, t.name AS theater FROM movies m JOIN theaters t ON m.theater_id=t.id ORDER BY m.title");
$errors = [];
$d = [
    'movie_id'   => '',
    'show_date'  => date('Y-m-d'),
    'start_time' => '',
    'screen_no'  => 1,
    'price'      => 12.50,
    'vip_price'  => 25.00,
    'total_seats'=> 100,
    'status'     => 'active'
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = $_POST;
    if (empty($d['movie_id']))   $errors[] = 'Movie is required.';
    if (empty($d['show_date']))  $errors[] = 'Show date is required.';
    if (empty($d['start_time'])) $errors[] = 'Start time is required.';

    if (!$errors) {
        $mid = (int)$d['movie_id'];
        $movieRow = $conn->query("SELECT duration FROM movies WHERE id=$mid")->fetch_assoc();
        $endTime  = $movieRow ? date('H:i:s', strtotime($d['start_time']) + $movieRow['duration'] * 60) : null;

        $sd  = $d['show_date'];
        $st2 = $d['start_time'];
        $sn  = (int)$d['screen_no'];
        $pr  = (float)$d['price'];
        $vp  = (float)$d['vip_price'];
        $ts  = (int)$d['total_seats'];
        $st  = $d['status'];

        $stmt = $conn->prepare("INSERT INTO showtimes (movie_id,show_date,start_time,end_time,screen_no,price,vip_price,total_seats,status) VALUES (?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("isssiddis", $mid, $sd, $st2, $endTime, $sn, $pr, $vp, $ts, $st);
        if ($stmt->execute()) {
            header("Location: index.php?success=" . urlencode("Showtime added successfully."));
            exit();
        } else {
            $errors[] = "Database error: " . $conn->error;
        }
    }
}

$pageTitle   = 'Add Showtime';
$breadcrumbs = [
    ['label'=>'Dashboard','url'=>'../dashboard.php'],
    ['label'=>'Showtimes','url'=>'index.php'],
    ['label'=>'Add Showtime']
];
$depth = 1;
include '../includes/header.php';
?>
<div class="page-header">
  <div class="page-title"><h1>Add Showtime</h1><p>Schedule a new show for a movie.</p></div>
  <div class="page-actions"><a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a></div>
</div>

<?php foreach ($errors as $e): ?>
<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<form method="POST" class="dirty-track">
<div class="panel">
  <div class="panel-header"><h2><i class="fas fa-clock"></i> Showtime Details</h2></div>
  <div class="panel-body">
    <div class="form-grid">

      <div class="form-group form-full">
        <label class="form-label">Movie <span class="req">*</span></label>
        <select name="movie_id" class="form-control" required id="movieSelect">
          <option value="">— Select Movie —</option>
          <?php $movies->data_seek(0); while ($m = $movies->fetch_assoc()): ?>
          <option value="<?= $m['id'] ?>" data-duration="<?= $m['duration'] ?>"
                  <?= $d['movie_id']==$m['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($m['title']) ?> — <?= htmlspecialchars($m['theater']) ?>
          </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label">Show Date <span class="req">*</span></label>
        <input type="date" name="show_date" class="form-control"
               value="<?= htmlspecialchars($d['show_date']) ?>" required>
      </div>

      <div class="form-group">
        <label class="form-label">Start Time <span class="req">*</span></label>
        <input type="time" name="start_time" class="form-control"
               value="<?= htmlspecialchars($d['start_time']) ?>" required id="startTime">
      </div>

      <div class="form-group">
        <label class="form-label">Est. End Time</label>
        <input type="time" class="form-control" id="endTimeDisplay" disabled placeholder="Auto-calculated">
        <span class="form-hint">Automatically calculated from movie duration</span>
      </div>

      <div class="form-group">
        <label class="form-label">Screen No.</label>
        <input type="number" name="screen_no" class="form-control"
               value="<?= (int)$d['screen_no'] ?>" min="1" max="30">
      </div>

      <div class="form-group">
        <label class="form-label">Standard Price ($)</label>
        <div class="input-icon-wrap">
          <i class="fas fa-dollar-sign input-icon"></i>
          <input type="number" name="price" class="form-control"
                 value="<?= number_format((float)$d['price'], 2) ?>" min="0" step="0.01">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">VIP Price ($)</label>
        <div class="input-icon-wrap">
          <i class="fas fa-star input-icon"></i>
          <input type="number" name="vip_price" class="form-control"
                 value="<?= number_format((float)$d['vip_price'], 2) ?>" min="0" step="0.01">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Total Seats</label>
        <input type="number" name="total_seats" class="form-control"
               value="<?= (int)$d['total_seats'] ?>" min="1">
      </div>

      <div class="form-group">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
          <option value="active"    <?= $d['status']==='active'    ? 'selected' : '' ?>>Active</option>
          <option value="cancelled" <?= $d['status']==='cancelled' ? 'selected' : '' ?>>Cancelled</option>
        </select>
      </div>

    </div>
  </div>
</div>
<div class="btn-group">
  <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Showtime</button>
  <a href="index.php" class="btn btn-secondary">Cancel</a>
</div>
</form>

<script>
function updateEndTime() {
    const sel = document.getElementById('movieSelect');
    const opt = sel.options[sel.selectedIndex];
    const dur = parseInt(opt.dataset.duration) || 0;
    const start = document.getElementById('startTime').value;
    const endDisp = document.getElementById('endTimeDisplay');
    if (dur && start) {
        const [h, m] = start.split(':').map(Number);
        const end = new Date(2000, 0, 1, h, m + dur);
        endDisp.value = String(end.getHours()).padStart(2,'0') + ':' + String(end.getMinutes()).padStart(2,'0');
    } else {
        endDisp.value = '';
    }
}
document.getElementById('movieSelect').addEventListener('change', updateEndTime);
document.getElementById('startTime').addEventListener('change', updateEndTime);
updateEndTime();
</script>
<?php include '../includes/footer.php'; ?>
