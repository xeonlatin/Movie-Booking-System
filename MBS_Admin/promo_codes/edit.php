<?php
session_start();
require_once '../includes/auth_guard.php';
require_once '../includes/db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: index.php"); exit(); }
$promo = $conn->query("SELECT * FROM promo_codes WHERE id=$id")->fetch_assoc();
if (!$promo) { header("Location: index.php?error=Not+found"); exit(); }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = $_POST;
    if (empty($d['code'])) $errors[] = 'Code is required.';
    if (!is_numeric($d['discount_percent']) || $d['discount_percent'] <= 0) $errors[] = 'Discount must be > 0%.';
    if (!$errors) {
        $dp=(float)$d['discount_percent']; $mu=$d['max_uses']?(int)$d['max_uses']:null; $ex=$d['expires_at']?:null;
        $stmt=$conn->prepare("UPDATE promo_codes SET code=?,discount_percent=?,max_uses=?,expires_at=?,status=? WHERE id=?");
        $stmt->bind_param("sdissi",$d['code'],$dp,$mu,$ex,$d['status'],$id);
        if ($stmt->execute()) { header("Location: index.php?success=".urlencode("Promo code updated.")); exit(); }
        else $errors[] = "DB error.";
    }
    $promo = array_merge($promo, $_POST);
}

$pageTitle='Edit Promo Code';
$breadcrumbs=[['label'=>'Dashboard','url'=>'../dashboard.php'],['label'=>'Promo Codes','url'=>'index.php'],['label'=>'Edit: '.htmlspecialchars($promo['code'])]];
$depth=1;
include '../includes/header.php';
?>
<div class="page-header">
  <div class="page-title"><h1>Edit Promo Code</h1></div>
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
          <input type="text" name="code" class="form-control" value="<?= htmlspecialchars($promo['code']) ?>"
                 oninput="this.value=this.value.toUpperCase()" required>
        </div>
        <div class="form-group">
          <label class="form-label">Discount %</label>
          <input type="number" name="discount_percent" class="form-control" value="<?= $promo['discount_percent'] ?>" min="1" max="100" step="0.01" required>
        </div>
        <div class="form-group">
          <label class="form-label">Max Uses</label>
          <input type="number" name="max_uses" class="form-control" value="<?= htmlspecialchars($promo['max_uses'] ?? '') ?>" placeholder="Unlimited">
        </div>
        <div class="form-group">
          <label class="form-label">Expiry Date</label>
          <input type="date" name="expires_at" class="form-control" value="<?= htmlspecialchars($promo['expires_at'] ?? '') ?>">
        </div>
        <div class="form-group">
          <label class="form-label">Status</label>
          <select name="status" class="form-control">
            <option value="active"   <?= $promo['status']==='active'?'selected':'' ?>>Active</option>
            <option value="inactive" <?= $promo['status']==='inactive'?'selected':'' ?>>Inactive</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Used Count</label>
          <input type="text" class="form-control" value="<?= $promo['used_count'] ?> uses" disabled>
        </div>
      </div>
      <hr class="divider">
      <div class="btn-group">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Code</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
        <a href="#" class="btn btn-danger" style="margin-left:auto;"
           data-delete="<?= htmlspecialchars($promo['code']) ?>"
           data-href="index.php?delete=<?= $id ?>"><i class="fas fa-trash"></i> Delete</a>
      </div>
    </form>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
