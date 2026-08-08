<?php
session_start();
require_once '../includes/auth_guard.php';
require_once '../includes/db.php';

if (isset($_GET['delete'])) {
    $conn->query("DELETE FROM promo_codes WHERE id=".(int)$_GET['delete']);
    header("Location: index.php?success=".urlencode("Promo code deleted.")); exit();
}
if (isset($_GET['toggle'])) {
    $id=(int)$_GET['toggle'];
    $cur=$conn->query("SELECT status FROM promo_codes WHERE id=$id")->fetch_assoc()['status']??'active';
    $new=$cur==='active'?'inactive':'active';
    $conn->query("UPDATE promo_codes SET status='$new' WHERE id=$id");
    header("Location: index.php?success=".urlencode("Promo code $new.")); exit();
}

$promos = $conn->query("SELECT * FROM promo_codes ORDER BY created_at DESC");

$pageTitle='Promo Codes';
$breadcrumbs=[['label'=>'Dashboard','url'=>'../dashboard.php'],['label'=>'Promo Codes']];
$depth=1;
include '../includes/header.php';
?>
<div class="page-header">
  <div class="page-title"><h1>Promo Codes</h1><p>Manage discount codes for customers.</p></div>
  <div class="page-actions"><a href="add.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Promo Code</a></div>
</div>

<div class="filter-bar">
  <div class="search-wrap">
    <i class="fas fa-search si"></i>
    <input type="text" id="tableSearch" placeholder="Search codes…">
  </div>
  <select class="filter-select" id="statusFilter">
    <option value="">All Status</option>
    <option value="active">Active</option>
    <option value="inactive">Inactive</option>
  </select>
</div>

<div class="panel">
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>Code</th><th>Discount</th><th>Uses</th><th>Max Uses</th><th>Expires</th><th>Status</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php while ($p = $promos->fetch_assoc()):
          $expired = $p['expires_at'] && strtotime($p['expires_at']) < time();
          $full = $p['max_uses'] && $p['used_count'] >= $p['max_uses'];
          $sc = ($p['status']==='active' && !$expired && !$full) ? 'success' : 'danger';
          $pct = $p['max_uses'] ? round(($p['used_count']/$p['max_uses'])*100) : 0;
        ?>
        <tr data-status="<?= $p['status'] ?>">
          <td>
            <code style="font-size:0.9rem;color:var(--warning);font-weight:700;background:rgba(245,166,35,0.1);padding:3px 10px;border-radius:4px;"><?= htmlspecialchars($p['code']) ?></code>
          </td>
          <td><span class="badge badge-success" style="font-size:0.9rem;"><?= $p['discount_percent'] ?>% OFF</span></td>
          <td><?= $p['used_count'] ?></td>
          <td><?= $p['max_uses'] ?? '<span style="color:var(--text-3)">Unlimited</span>' ?></td>
          <td>
            <?php if ($p['expires_at']): ?>
              <span style="color:<?= $expired ? 'var(--danger)' : 'var(--text-2)' ?>;font-size:0.83rem;">
                <?= $expired ? '<i class="fas fa-times-circle"></i> ' : '' ?>
                <?= date('M j, Y', strtotime($p['expires_at'])) ?>
              </span>
            <?php else: ?>
              <span style="color:var(--text-3);font-size:0.82rem;">Never</span>
            <?php endif; ?>
          </td>
          <td><span class="badge badge-<?= $sc ?>"><span class="dot dot-<?= $sc ?>"></span><?= ucfirst($p['status']) ?><?= $expired?' (Expired)':'' ?></span></td>
          <td>
            <div class="btn-group">
              <a href="edit.php?id=<?= $p['id'] ?>" class="btn btn-warning btn-icon btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
              <a href="index.php?toggle=<?= $p['id'] ?>" class="btn btn-<?= $p['status']==='active'?'muted':'success' ?> btn-icon btn-sm" title="Toggle Status" style="<?= $p['status']!=='active'?'background:rgba(70,211,105,0.1);color:var(--success);border-color:rgba(70,211,105,0.25);':'' ?>">
                <i class="fas fa-<?= $p['status']==='active'?'pause':'play' ?>"></i></a>
              <a href="#" class="btn btn-danger btn-icon btn-sm"
                 data-delete="<?= htmlspecialchars($p['code']) ?>"
                 data-href="index.php?delete=<?= $p['id'] ?>"><i class="fas fa-trash"></i></a>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
