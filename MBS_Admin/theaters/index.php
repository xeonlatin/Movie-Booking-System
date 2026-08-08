<?php
session_start();
require_once '../includes/auth_guard.php';
require_once '../includes/db.php';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM theaters WHERE id=$id");
    header("Location: index.php?success=" . urlencode("Theater deleted successfully.")); exit();
}

$theaters = $conn->query("SELECT t.*, COUNT(m.id) AS movie_count FROM theaters t LEFT JOIN movies m ON m.theater_id=t.id GROUP BY t.id ORDER BY t.created_at DESC");

$pageTitle   = 'Theaters';
$breadcrumbs = [['label'=>'Dashboard','url'=>'../dashboard.php'],['label'=>'Theaters']];
$depth = 1;
include '../includes/header.php';
?>
<div class="page-header">
  <div class="page-title"><h1>Movie Theaters</h1><p>Manage all cinema locations across your network.</p></div>
  <div class="page-actions">
    <a href="add.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Theater</a>
  </div>
</div>

<div class="filter-bar">
  <div class="search-wrap">
    <i class="fas fa-search si"></i>
    <input type="text" id="tableSearch" placeholder="Search theaters…">
  </div>
  <select class="filter-select" id="statusFilter">
    <option value="">All Status</option>
    <option value="active">Active</option>
    <option value="inactive">Inactive</option>
  </select>
  <span style="color:var(--text-3);font-size:0.82rem;">Showing <strong id="rowCount"><?= $theaters->num_rows ?></strong> theaters</span>
</div>

<div class="panel">
  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>#</th><th>Name</th><th>City</th><th>Location</th><th>Screens</th><th>Amenities</th><th>Movies</th><th>Status</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($t = $theaters->fetch_assoc()): ?>
        <tr data-status="<?= $t['status'] ?>">
          <td style="color:var(--text-3);"><?= $t['id'] ?></td>
          <td>
            <div style="font-weight:600;"><?= htmlspecialchars($t['name']) ?></div>
            <?php if ($t['contact_email']): ?><div style="font-size:0.75rem;color:var(--text-3);"><?= htmlspecialchars($t['contact_email']) ?></div><?php endif; ?>
          </td>
          <td><?= htmlspecialchars($t['city']) ?></td>
          <td style="font-size:0.82rem;color:var(--text-2);"><?= htmlspecialchars($t['location']) ?></td>
          <td><span class="badge badge-info"><i class="fas fa-desktop"></i> <?= $t['total_screens'] ?></span></td>
          <td style="font-size:0.78rem;color:var(--text-3);"><?= htmlspecialchars($t['amenities'] ?? '—') ?></td>
          <td><span class="badge badge-muted"><i class="fas fa-film"></i> <?= $t['movie_count'] ?></span></td>
          <td>
            <span class="badge badge-<?= $t['status']==='active'?'success':'danger' ?>">
              <span class="dot dot-<?= $t['status']==='active'?'success':'danger' ?>"></span>
              <?= ucfirst($t['status']) ?>
            </span>
          </td>
          <td>
            <div class="btn-group">
              <a href="edit.php?id=<?= $t['id'] ?>" class="btn btn-warning btn-icon btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
              <a href="#" class="btn btn-danger btn-icon btn-sm" title="Delete"
                 data-delete="<?= htmlspecialchars($t['name']) ?>"
                 data-href="index.php?delete=<?= $t['id'] ?>"><i class="fas fa-trash"></i></a>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
