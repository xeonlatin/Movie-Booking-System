<?php
session_start();
require_once '../includes/auth_guard.php';
require_once '../includes/db.php';

$errors = [];
$data = ['name'=>'','location'=>'','city'=>'','total_screens'=>1,'amenities'=>'','contact_phone'=>'','contact_email'=>'','status'=>'active'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = array_map('trim', $_POST);
    if (empty($data['name']))     $errors[] = 'Theater name is required.';
    if (empty($data['location'])) $errors[] = 'Location is required.';
    if (empty($data['city']))     $errors[] = 'City is required.';
    if (!$errors) {
        $n  = $data['name'];
        $l  = $data['location'];
        $c  = $data['city'];
        $ts = (int)$data['total_screens'];
        $am = $data['amenities'];
        $cp = $data['contact_phone'];
        $ce = $data['contact_email'];
        $st = $data['status'];
        $stmt = $conn->prepare("INSERT INTO theaters (name,location,city,total_screens,amenities,contact_phone,contact_email,status) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->bind_param("sssissss", $n, $l, $c, $ts, $am, $cp, $ce, $st);
        if ($stmt->execute()) {
            header("Location: index.php?success=" . urlencode("Theater added successfully."));
            exit();
        } else {
            $errors[] = "Database error: " . $conn->error;
        }
    }
}

$pageTitle = 'Add Theater';
$breadcrumbs = [['label'=>'Dashboard','url'=>'../dashboard.php'],['label'=>'Theaters','url'=>'index.php'],['label'=>'Add Theater']];
$depth = 1;
include '../includes/header.php';
?>
<div class="page-header">
  <div class="page-title"><h1>Add Theater</h1><p>Create a new cinema location.</p></div>
  <div class="page-actions"><a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a></div>
</div>

<?php foreach ($errors as $e): ?><div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($e) ?></div><?php endforeach; ?>

<div class="panel">
  <div class="panel-header"><h2><i class="fas fa-building"></i> Theater Information</h2></div>
  <div class="panel-body">
    <form method="POST" class="dirty-track">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Theater Name <span class="req">*</span></label>
          <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($data['name']) ?>" placeholder="e.g. CineWorld Grand" required>
        </div>
        <div class="form-group">
          <label class="form-label">City <span class="req">*</span></label>
          <input type="text" name="city" class="form-control" value="<?= htmlspecialchars($data['city']) ?>" placeholder="e.g. New York" required>
        </div>
        <div class="form-group form-full">
          <label class="form-label">Full Location / Address <span class="req">*</span></label>
          <input type="text" name="location" class="form-control" value="<?= htmlspecialchars($data['location']) ?>" placeholder="123 Main Street, Downtown" required>
        </div>
        <div class="form-group">
          <label class="form-label">Total Screens</label>
          <input type="number" name="total_screens" class="form-control" value="<?= (int)$data['total_screens'] ?>" min="1" max="30">
        </div>
        <div class="form-group">
          <label class="form-label">Amenities</label>
          <input type="text" name="amenities" class="form-control" value="<?= htmlspecialchars($data['amenities']) ?>" placeholder="IMAX, Dolby, 3D, VIP Lounge">
          <span class="form-hint">Comma-separated list of features</span>
        </div>
        <div class="form-group">
          <label class="form-label">Contact Phone</label>
          <div class="input-icon-wrap"><i class="fas fa-phone input-icon"></i>
          <input type="text" name="contact_phone" class="form-control" value="<?= htmlspecialchars($data['contact_phone']) ?>" placeholder="+1-212-555-0101"></div>
        </div>
        <div class="form-group">
          <label class="form-label">Contact Email</label>
          <div class="input-icon-wrap"><i class="fas fa-envelope input-icon"></i>
          <input type="email" name="contact_email" class="form-control" value="<?= htmlspecialchars($data['contact_email']) ?>" placeholder="theater@example.com"></div>
        </div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select name="status" class="form-control">
            <option value="active"   <?= $data['status']==='active'   ? 'selected' : '' ?>>Active</option>
            <option value="inactive" <?= $data['status']==='inactive' ? 'selected' : '' ?>>Inactive</option>
          </select>
        </div>
      </div>
      <hr class="divider">
      <div class="btn-group">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Theater</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
