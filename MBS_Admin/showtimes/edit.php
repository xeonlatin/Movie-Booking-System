<?php
session_start();
require_once '../includes/auth_guard.php';
require_once '../includes/db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: index.php"); exit(); }

$show = $conn->query("SELECT * FROM showtimes WHERE id=$id")->fetch_assoc();
if (!$show) { header("Location: index.php?error=Showtime+not+found"); exit(); }

$movies = $conn->query("SELECT m.id, m.title, m.duration, t.name AS theater FROM movies m JOIN theaters t ON m.theater_id=t.id ORDER BY m.title");
$errors = [];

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

        $stmt = $conn->prepare("UPDATE showtimes SET movie_id=?,show_date=?,start_time=?,end_time=?,screen_no=?,price=?,vip_price=?,total_seats=?,status=? WHERE id=?");
        $stmt->bind_param("isssiddisi", $mid, $sd, $st2, $endTime, $sn, $pr, $vp, $ts, $st, $id);
        if ($stmt->execute()) {
            header("Location: index.php?success=" . urlencode("Showtime updated successfully."));
            exit();
        } else {
            $errors[] = "Database error: " . $conn->error;
        }
    }
    $show = array_merge($show, $_POST);
}

$pageTitle   = 'Edit Showtime';
$breadcrumbs = [
    ['label'=>'Dashboard','url'=>'../dashboard.php'],
    ['label'=>'Showtimes','url'=>'index.php'],
    ['label'=>'Edit Showtime']
];
$depth = 1;
include '../includes/header.php';
?>
<div class="page-header">
  <div class="page-title"><h1>Edit Showtime</h1></div>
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
                  <?= $show['movie_id']==$m['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($m['title']) ?> — <?= htmlspecialchars($m['theater']) ?>
          </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label">Show Date <span class="req">*</span></label>
        <input type="date" name="show_date" class="form-control"
               value="<?= htmlspecialchars($show['show_date']) ?>" required>
      </div>

      <div class="form-group">
        <label class="form-label">Start Time <span class="req">*</span></label>
        <input type="time" name="start_time" class="form-control"
               value="<?= substr($show['start_time'], 0, 5) ?>" required id="startTime">
      </div>

      <div class="form-group">
        <label class="form-label">Est. End Time</label>
        <input type="time" class="form-control" id="endTimeDisplay"
               value="<?= substr($show['end_time'] ?? '', 0, 5) ?>" disabled>
      </div>

      <div class="form-group">
        <label class="form-label">Screen No.</label>
        <input type="number" name="screen_no" class="form-control"
               value="<?= (int)$show['screen_no'] ?>" min="1" max="30">
      </div>

      <div class="form-group">
        <label class="form-label">Standard Price ($)</label>
        <div class="input-icon-wrap">
          <i class="fas fa-dollar-sign input-icon"></i>
          <input type="number" name="price" class="form-control"
                 value="<?= number_format((float)$show['price'], 2) ?>" step="0.01">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">VIP Price ($)</label>
        <div class="input-icon-wrap">
          <i class="fas fa-star input-icon"></i>
          <input type="number" name="vip_price" class="form-control"
                 value="<?= number_format((float)$show['vip_price'], 2) ?>" step="0.01">
        </div>
      </div>

      <div class="form-group">
        <label class="form-label">Total Seats</label>
        <input type="number" name="total_seats" class="form-control"
               value="<?= (int)$show['total_seats'] ?>">
      </div>

      <div class="form-group">
        <label class="form-label">Booked Seats (read-only)</label>
        <input type="text" class="form-control" value="<?= $show['booked_seats'] ?> booked" disabled>
      </div>

      <div class="form-group">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
          <?php foreach (['active','cancelled','housefull','completed'] as $sv): ?>
          <option value="<?= $sv ?>" <?= $show['status']===$sv ? 'selected' : '' ?>>
            <?= ucfirst($sv) ?>
          </option>
          <?php endforeach; ?>
        </select>
      </div>

    </div>
  </div>
</div>
<div class="btn-group">
  <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Showtime</button>
  <a href="index.php" class="btn btn-secondary">Cancel</a>
  <a href="#" class="btn btn-danger" style="margin-left:auto;"
     data-delete="Showtime #<?= $id ?>"
     data-href="index.php?delete=<?= $id ?>">
    <i class="fas fa-trash"></i> Delete
  </a>
</div>
</form>

<script>
function updateEndTime() {
    const sel = document.getElementById('movieSelect');
    const opt = sel.options[sel.selectedIndex];
    const dur = parseInt(opt.dataset.duration) || 0;
    const start = document.getElementById('startTime').value;
    if (dur && start) {
        const [h, m] = start.split(':').map(Number);
        const end = new Date(2000, 0, 1, h, m + dur);
        document.getElementById('endTimeDisplay').value =
            String(end.getHours()).padStart(2,'0') + ':' + String(end.getMinutes()).padStart(2,'0');
    }
}
document.getElementById('movieSelect').addEventListener('change', updateEndTime);
document.getElementById('startTime').addEventListener('change', updateEndTime);
</script>
<?php include '../includes/footer.php'; ?>
