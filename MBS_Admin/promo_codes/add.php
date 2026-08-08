<?php
session_start();
require_once '../includes/auth_guard.php';
require_once '../includes/db.php';

$errors = [];
$d = ['code'=>'','discount_percent'=>10,'max_uses'=>'','expires_at'=>'','status'=>'active'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = $_POST;
    if (empty($d['code'])) $errors[] = 'Code is required.';
    if (!is_numeric($d['discount_percent']) || $d['discount_percent'] <= 0 || $d['discount_percent'] > 100) $errors[] = 'Discount must be 1–100%.';
    // check unique
    if (empty($errors)) {
        $check = $conn->prepare("SELECT id FROM promo_codes WHERE code=?");
        $check->bind_param("s",$d['code']); $check->execute();
        if ($check->get_result()->num_rows > 0) $errors[] = 'This code already exists.';
    }
    if (!$errors) {
        $dp=(float)$d['discount_percent']; $mu=$d['max_uses']?(int)$d['max_uses']:null; $ex=$d['expires_at']?:null;
        $stmt=$conn->prepare("INSERT INTO promo_codes (code,discount_percent,max_uses,expires_at,status) VALUES (?,?,?,?,?)");
        $stmt->bind_param("sdiss",$d['code'],$dp,$mu,$ex,$d['status']);
        if ($stmt->execute()) { header("Location: index.php?success=".urlencode("Promo code created.")); exit(); }
        else $errors[] = "Database error: ".$conn->error;
    }
}

$pageTitle='Add Promo Code';
$breadcrumbs=[['label'=>'Dashboard','url'=>'../dashboard.php'],['label'=>'Promo Codes','url'=>'index.php'],['label'=>'Add Code']];
$depth=1;
include '../includes/header.php';
?>
<div class="page-header">
  <div class="page-title"><h1>Add Promo Code</h1><p>Create a new discount code for users.</p></div>
  <div class="page-actions"><a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a></div>
</div>

<?php foreach ($errors as $e): ?><div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($e) ?></div><?php endforeach; ?>

<div class="panel">
  <div class="panel-header"><h2><i class="fas fa-tag"></i> Promo Code Details</h2></div>
  <div class="panel-body">
    <form method="POST" class="dirty-track">
      <div class="form-grid">
        <div class="form-group">
          <label class="form-label">Code <span class="req">*</span></label>
          <input type="text" name="code" class="form-control" value="<?= htmlspecialchars($d['code']) ?>"
                 placeholder="e.g. SAVE20" style="text-transform:uppercase;" required
                 oninput="this.value=this.value.toUpperCase()">
          <span class="form-hint">Customers enter this code at checkout</span>
        </div>
        <div class="form-group">
          <label class="form-label">Discount % <span class="req">*</span></label>
          <div class="input-icon-wrap">
            <input type="number" name="discount_percent" class="form-control" value="<?= $d['discount_percent'] ?>" min="1" max="100" step="0.01" style="padding-right:32px;" required>
            <i class="fas fa-percent" style="position:absolute;right:12px;top:50%;transform:translateY(-50%);color:var(--text-3);"></i>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">Max Uses</label>
          <input type="number" name="max_uses" class="form-control" value="<?= htmlspecialchars($d['max_uses']) ?>" min="1" placeholder="Leave blank for unlimited">
        </div>
        <div class="form-group">
          <label class="form-label">Expiry Date</label>
          <input type="date" name="expires_at" class="form-control" value="<?= htmlspecialchars($d['expires_at']) ?>">
          <span class="form-hint">Leave blank to never expire</span>
        </div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select name="status" class="form-control">
            <option value="active"   <?= $d['status']==='active'?'selected':'' ?>>Active</option>
            <option value="inactive" <?= $d['status']==='inactive'?'selected':'' ?>>Inactive</option>
          </select>
        </div>
      </div>
      <hr class="divider">
      <div class="btn-group">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Create Code</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
      </div>
    </form>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
