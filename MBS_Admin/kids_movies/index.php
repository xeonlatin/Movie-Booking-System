<?php
session_start();
require_once '../includes/auth_guard.php';
require_once '../includes/db.php';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM kids_movies WHERE id=$id");
    header("Location: index.php?success=" . urlencode("Kids movie deleted successfully.")); exit();
}

$movies = $conn->query("SELECT * FROM kids_movies ORDER BY created_at DESC");

$pageTitle   = 'Kids Movies';
$breadcrumbs = [['label'=>'Dashboard','url'=>'../dashboard.php'],['label'=>'Kids Movies']];
$depth       = 1;
include '../includes/header.php';
?>
<div class="page-header">
  <div class="page-title"><h1>Kids Movies</h1><p>Manage the kids movie catalogue.</p></div>
  <div class="page-actions"><a href="add.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Kids Movie</a></div>
</div>

<div class="filter-bar">
  <div class="search-wrap">
    <i class="fas fa-search si"></i>
    <input type="text" id="tableSearch" placeholder="Search title, genre…">
  </div>
  <select class="filter-select" id="statusFilter">
    <option value="">All Status</option>
    <option value="now-showing">Now Showing</option>
    <option value="coming-soon">Coming Soon</option>
  </select>
  <span style="color:var(--text-3);font-size:0.82rem;">Showing <strong id="rowCount"><?= $movies->num_rows ?></strong> movies</span>
</div>

<div class="panel">
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Poster</th><th>Title</th><th>Year</th><th>Genre</th><th>Rating</th><th>Release Date</th><th>Status</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php while ($m = $movies->fetch_assoc()):
          $statusMap = ['now-showing'=>['success','Now Showing'],'coming-soon'=>['warning','Coming Soon']];
          [$sc,$sl] = $statusMap[$m['status']] ?? ['muted','Unknown'];
          $posterSrc = $m['poster_image'] ? htmlspecialchars($m['poster_image']) : 'https://via.placeholder.com/38x54/181818/666?text=N/A';
          $isUrl = str_starts_with($m['poster_image'] ?? '', 'http');
          $posterSrc = $isUrl ? htmlspecialchars($m['poster_image']) : '../uploads/posters/' . htmlspecialchars($m['poster_image'] ?? '');
        ?>
        <tr data-status="<?= $m['status'] ?>">
          <td style="color:var(--text-3);"><?= $m['id'] ?></td>
          <td><img src="<?= $posterSrc ?>" class="table-poster" alt="Poster" onerror="this.src='https://via.placeholder.com/38x54/181818/666?text=N%2FA'"></td>
          <td>
            <div style="font-weight:600;"><?= htmlspecialchars($m['title']) ?></div>
            <div style="font-size:0.75rem;color:var(--text-3);"><?= $m['year'] ?></div>
          </td>
          <td style="font-size:0.82rem;color:var(--text-2);"><?= $m['year'] ?></td>
          <td><span class="badge badge-info"><?= htmlspecialchars($m['genre']) ?></span></td>
          <td>
            <?php if ($m['rating'] > 0): ?>
              <span class="badge badge-muted"><i class="fas fa-star" style="color:#f5c518;margin-right:3px;"></i><?= $m['rating'] ?></span>
            <?php else: ?>
              <span style="color:var(--text-3);font-size:0.8rem;">—</span>
            <?php endif; ?>
          </td>
          <td style="font-size:0.82rem;color:var(--text-2);"><?= $m['release_date'] ? date('M j, Y', strtotime($m['release_date'])) : '—' ?></td>
          <td><span class="badge badge-<?= $sc ?>"><span class="dot dot-<?= $sc ?>"></span><?= $sl ?></span></td>
          <td>
            <div class="btn-group">
              <a href="edit.php?id=<?= $m['id'] ?>" class="btn btn-warning btn-icon btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
              <?php if ($m['trailer_url']): ?>
              <a href="<?= htmlspecialchars($m['trailer_url']) ?>" class="btn btn-info btn-icon btn-sm" title="Trailer" target="_blank"><i class="fas fa-play"></i></a>
              <?php else: ?>
              <button class="btn btn-info btn-icon btn-sm" disabled style="opacity:0.4;" title="No trailer"><i class="fas fa-play"></i></button>
              <?php endif; ?>
              <a href="#" class="btn btn-danger btn-icon btn-sm" title="Delete"
                 data-delete="<?= htmlspecialchars($m['title']) ?>"
                 data-href="index.php?delete=<?= $m['id'] ?>"><i class="fas fa-trash"></i></a>
            </div>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  </div>
</div>
<?php include '../includes/footer.php'; ?>
