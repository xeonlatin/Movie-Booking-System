<?php
session_start();
require_once '../includes/auth_guard.php';
require_once '../includes/db.php';

if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM movies WHERE id=$id");
    header("Location: index.php?success=" . urlencode("Movie deleted successfully.")); exit();
}

$movies = $conn->query("
    SELECT m.*, t.name AS theater_name,
           (SELECT COUNT(*) FROM showtimes WHERE movie_id=m.id) AS showtime_count
    FROM movies m
    JOIN theaters t ON m.theater_id = t.id
    ORDER BY m.created_at DESC
");

$pageTitle='Movies';
$breadcrumbs=[['label'=>'Dashboard','url'=>'../dashboard.php'],['label'=>'Movies']];
$depth=1;
include '../includes/header.php';
?>
<div class="page-header">
  <div class="page-title"><h1>Movies</h1><p>Manage all movies across theaters.</p></div>
  <div class="page-actions"><a href="add.php" class="btn btn-primary"><i class="fas fa-plus"></i> Add Movie</a></div>
</div>

<div class="filter-bar">
  <div class="search-wrap">
    <i class="fas fa-search si"></i>
    <input type="text" id="tableSearch" placeholder="Search movies, genres, directors…">
  </div>
  <select class="filter-select" id="statusFilter">
    <option value="">All Status</option>
    <option value="now_showing">Now Showing</option>
    <option value="coming_soon">Coming Soon</option>
    <option value="ended">Ended</option>
  </select>
  <span style="color:var(--text-3);font-size:0.82rem;">Showing <strong id="rowCount"><?= $movies->num_rows ?></strong> movies</span>
</div>

<div class="panel">
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>Poster</th><th>Title</th><th>Theater</th><th>Genre</th><th>Duration</th><th>Rating</th><th>Showtimes</th><th>Status</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <?php while ($m = $movies->fetch_assoc()):
          $statusMap = ['now_showing'=>['success','Now Showing'],'coming_soon'=>['warning','Coming Soon'],'ended'=>['muted','Ended']];
          [$sc,$sl] = $statusMap[$m['status']] ?? ['muted','Unknown'];
          $posterSrc = $m['poster_image'] ? '../uploads/posters/'.htmlspecialchars($m['poster_image']) : 'https://via.placeholder.com/38x54/181818/666?text=N/A';
        ?>
        <tr data-status="<?= $m['status'] ?>">
          <td style="color:var(--text-3);"><?= $m['id'] ?></td>
          <td><img src="<?= $posterSrc ?>" class="table-poster" alt="Poster" onerror="this.src='https://via.placeholder.com/38x54/181818/666?text=N%2FA'"></td>
          <td>
            <div style="font-weight:600;"><?= htmlspecialchars($m['title']) ?></div>
            <div style="font-size:0.75rem;color:var(--text-3);"><?= htmlspecialchars($m['director'] ?? '—') ?></div>
          </td>
          <td style="font-size:0.82rem;"><?= htmlspecialchars($m['theater_name']) ?></td>
          <td><span class="badge badge-info"><?= htmlspecialchars($m['genre']) ?></span></td>
          <td style="font-size:0.82rem;color:var(--text-2);"><?= $m['duration'] ?> min</td>
          <td><span class="badge badge-muted"><?= $m['rating'] ?></span></td>
          <td><span class="badge badge-muted"><i class="fas fa-clock"></i> <?= $m['showtime_count'] ?></span></td>
          <td><span class="badge badge-<?= $sc ?>"><span class="dot dot-<?= $sc ?>"></span><?= $sl ?></span></td>
          <td>
            <div class="btn-group">
              <a href="edit.php?id=<?= $m['id'] ?>" class="btn btn-warning btn-icon btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
              <a href="<?= $m['trailer_url'] ? htmlspecialchars($m['trailer_url']) : '#' ?>"
                 class="btn btn-info btn-icon btn-sm" title="Trailer"
                 <?= $m['trailer_url'] ? 'target="_blank"' : 'style="opacity:0.4;pointer-events:none;"' ?>>
                <i class="fas fa-play"></i></a>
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
