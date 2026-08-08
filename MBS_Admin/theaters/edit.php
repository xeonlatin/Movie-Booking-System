<?php
session_start();
require_once '../includes/auth_guard.php';
require_once '../includes/db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: index.php"); exit(); }

$theater = $conn->query("SELECT * FROM theaters WHERE id=$id")->fetch_assoc();
if (!$theater) { header("Location: index.php?error=Theater+not+found"); exit(); }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = array_map('trim', $_POST);
    if (empty($d['name']))     $errors[] = 'Theater name is required.';
    if (empty($d['location'])) $errors[] = 'Location is required.';
    if (empty($d['city']))     $errors[] = 'City is required.';
    if (!$errors) {
        $n  = $d['name'];
        $l  = $d['location'];
        $c  = $d['city'];
        $ts = (int)$d['total_screens'];
        $am = $d['amenities'];
        $cp = $d['contact_phone'];
        $ce = $d['contact_email'];
        $st = $d['status'];
        $stmt = $conn->prepare("UPDATE theaters SET name=?,location=?,city=?,total_screens=?,amenities=?,contact_phone=?,contact_email=?,status=? WHERE id=?");
        $stmt->bind_param("sssissssi", $n, $l, $c, $ts, $am, $cp, $ce, $st, $id);
        if ($stmt->execute()) {
            header("Location: index.php?success=" . urlencode("Theater updated successfully."));
            exit();
        } else {
            $errors[] = "Database error: " . $conn->error;
        }
    }
    $theater = array_merge($theater, $_POST);
}

$pageTitle = 'Edit Theater';
$breadcrumbs = [
    ['label'=>'Dashboard','url'=>'../dashboard.php'],
    ['label'=>'Theaters','url'=>'index.php'],
    ['label'=>'Edit: '.htmlspecialchars($theater['name'])]
];
$depth = 1;
include '../includes/header.php';
?>
<div class="page-header">
  <div class="page-title">
    <h1>Edit Theater</h1>
    <p>Update details for <strong><?= htmlspecialchars($theater['name']) ?></strong></p>
  </div>
  <div class="page-actions">
    <a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a>
  </div>
</div>

<?php foreach ($errors as $e): ?>
<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<div class="panel">
  <div class="panel-header"><h2><i class="fas fa-building"></i> Theater Information</h2></div>
  <div class="panel-body">
    <form method="POST" class="dirty-track">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Theater Name <span class="req">*</span></label>
          <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($theater['name']) ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">City <span class="req">*</span></label>
          <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($theater['city']) ?>" required>
        </div>
        <div class="form-group form-full">
          <label class="form-label">Full Location / Address <span class="req">*</span></label>
          <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($theater['location']) ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Total Screens</label>
          <input type="number" name="total_screens" class="form-control" value="<?= (int)$theater['total_screens'] ?>" min="1" max="30">
        </div>
        <div class="form-group">
          <label class="form-label">Amenities</label>
          <input type="text" name="amenities" class="form-control" value="<?= htmlspecialchars($theater['amenities'] ?? '') ?>" placeholder="IMAX, Dolby, 3D">
        </div>
        <div class="form-group">
          <label class="form-label">Contact Phone</label>
          <div class="input-icon-wrap"><i class="fas fa-phone input-icon"></i>
          <input type="text" name="contact_phone" class="form-control" value="<?= htmlspecialchars($theater['contact_phone'] ?? '') ?>"></div>
        </div>
        <div class="form-group">
          <label class="form-label">Contact Email</label>
          <div class="input-icon-wrap"><i class="fas fa-envelope input-icon"></i>
          <input type="email" name="contact_email" class="form-control" value="<?= htmlspecialchars($theater['contact_email'] ?? '') ?>"></div>
        </div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select name="status" class="form-control">
            <option value="active"   <?= $theater['status']==='active'   ? 'selected' : '' ?>>Active</option>
            <option value="inactive" <?= $theater['status']==='inactive' ? 'selected' : '' ?>>Inactive</option>
          </select>
        </div>
      </div>
      <hr class="divider">
      <div class="btn-group">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Theater</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
        <a href="#" class="btn btn-danger" style="margin-left:auto;"
           data-delete="<?= htmlspecialchars($theater['name']) ?>"
           data-href="index.php?delete=<?= $id ?>">
          <i class="fas fa-trash"></i> Delete
        </a>
      </div>
    </form>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
