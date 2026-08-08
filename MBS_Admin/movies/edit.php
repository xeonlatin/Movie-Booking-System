<?php
session_start();
require_once '../includes/auth_guard.php';
require_once '../includes/db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: index.php"); exit(); }

$movie    = $conn->query("SELECT * FROM movies WHERE id=$id")->fetch_assoc();
if (!$movie) { header("Location: index.php?error=Movie+not+found"); exit(); }

$theaters = $conn->query("SELECT id, name FROM theaters WHERE status='active' ORDER BY name");
$errors   = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = $_POST;
    if (empty($d['theater_id'])) $errors[] = 'Theater is required.';
    if (empty($d['title']))      $errors[] = 'Movie title is required.';

    if (!$errors) {
        $posterFile = $movie['poster_image'];
        if (!empty($_FILES['poster_image']['name'])) {
            $uploadDir = '../uploads/posters/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $ext = strtolower(pathinfo($_FILES['poster_image']['name'], PATHINFO_EXTENSION));
            $posterFile = 'poster_' . $id . '_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['poster_image']['tmp_name'], $uploadDir . $posterFile);
        }
        $th  = (int)$d['theater_id'];
        $ti  = $d['title'];
        $de  = $d['description'];
        $dur = (int)$d['duration'];
        $ge  = $d['genre'];
        $la  = $d['language'];
        $ra  = $d['rating'];
        $ca  = $d['cast'];
        $di  = $d['director'];
        $rd  = $d['release_date'] ?: null;
        $tu  = $d['trailer_url'];
        $st  = $d['status'];

        $stmt = $conn->prepare("UPDATE movies SET theater_id=?,title=?,description=?,duration=?,genre=?,language=?,rating=?,`cast`=?,director=?,release_date=?,poster_image=?,trailer_url=?,status=? WHERE id=?");
        $stmt->bind_param("issississssssi", $th,$ti,$de,$dur,$ge,$la,$ra,$ca,$di,$rd,$posterFile,$tu,$st,$id);
        if ($stmt->execute()) {
            header("Location: index.php?success=" . urlencode("Movie updated successfully."));
            exit();
        } else {
            $errors[] = "Database error: " . $conn->error;
        }
    }
    $movie = array_merge($movie, $_POST);
}

$pageTitle  = 'Edit Movie';
$breadcrumbs = [
    ['label'=>'Dashboard','url'=>'../dashboard.php'],
    ['label'=>'Movies','url'=>'index.php'],
    ['label'=>'Edit: ' . htmlspecialchars($movie['title'])]
];
$depth = 1;
include '../includes/header.php';
?>
<div class="page-header">
  <div class="page-title"><h1>Edit Movie</h1><p>Update <strong><?= htmlspecialchars($movie['title']) ?></strong></p></div>
  <div class="page-actions"><a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a></div>
</div>

<?php foreach ($errors as $e): ?>
<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<form method="POST" enctype="multipart/form-data" class="dirty-track">
<div class="panel">
  <div class="panel-header"><h2><i class="fas fa-film"></i> Movie Details</h2></div>
  <div class="panel-body">
    <div class="form-grid">

      <div class="form-group">
        <label class="form-label">Theater <span class="req">*</span></label>
        <select name="theater_id" class="form-control" required>
          <option value="">— Select Theater —</option>
          <?php $theaters->data_seek(0); while ($t = $theaters->fetch_assoc()): ?>
          <option value="<?= $t['id'] ?>" <?= $movie['theater_id']==$t['id'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($t['name']) ?>
          </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
          <option value="now_showing" <?= $movie['status']==='now_showing' ? 'selected' : '' ?>>Now Showing</option>
          <option value="coming_soon" <?= $movie['status']==='coming_soon' ? 'selected' : '' ?>>Coming Soon</option>
          <option value="ended"       <?= $movie['status']==='ended'       ? 'selected' : '' ?>>Ended</option>
        </select>
      </div>

      <div class="form-group form-full">
        <label class="form-label">Movie Title <span class="req">*</span></label>
        <input type="text" name="title" class="form-control" value="<?= htmlspecialchars($movie['title']) ?>" required>
      </div>

      <div class="form-group form-full">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3"><?= htmlspecialchars($movie['description'] ?? '') ?></textarea>
      </div>

      <div class="form-group">
        <label class="form-label">Genre <span class="req">*</span></label>
        <select name="genre" class="form-control" required>
          <?php foreach (['Action','Animation','Comedy','Drama','Fantasy','Horror','Romance','Sci-Fi','Thriller','Other'] as $g): ?>
          <option value="<?= $g ?>" <?= $movie['genre']===$g ? 'selected' : '' ?>><?= $g ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label">Language</label>
        <input type="text" name="language" class="form-control" value="<?= htmlspecialchars($movie['language']) ?>">
      </div>

      <div class="form-group">
        <label class="form-label">Rating</label>
        <select name="rating" class="form-control">
          <?php foreach (['G','PG','PG-13','R','NC-17','NR'] as $r): ?>
          <option value="<?= $r ?>" <?= $movie['rating']===$r ? 'selected' : '' ?>><?= $r ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label">Duration (minutes)</label>
        <input type="number" name="duration" class="form-control" value="<?= (int)$movie['duration'] ?>" min="1">
      </div>

      <div class="form-group">
        <label class="form-label">Director</label>
        <input type="text" name="director" class="form-control" value="<?= htmlspecialchars($movie['director'] ?? '') ?>">
      </div>

      <div class="form-group">
        <label class="form-label">Release Date</label>
        <input type="date" name="release_date" class="form-control" value="<?= htmlspecialchars($movie['release_date'] ?? '') ?>">
      </div>

      <div class="form-group form-full">
        <label class="form-label">Cast</label>
        <input type="text" name="cast" class="form-control" value="<?= htmlspecialchars($movie['cast'] ?? '') ?>">
      </div>

      <div class="form-group form-full">
        <label class="form-label">Trailer URL</label>
        <div class="input-icon-wrap">
          <i class="fas fa-link input-icon"></i>
          <input type="url" name="trailer_url" class="form-control"
                 value="<?= htmlspecialchars($movie['trailer_url'] ?? '') ?>"
                 placeholder="https://youtube.com/watch?v=...">
        </div>
      </div>

      <div class="form-group form-full">
        <label class="form-label">Poster Image</label>
        <?php if ($movie['poster_image']): ?>
        <div style="margin-bottom:10px;display:flex;align-items:center;gap:12px;">
          <img src="../uploads/posters/<?= htmlspecialchars($movie['poster_image']) ?>"
               style="height:80px;border-radius:6px;border:1px solid var(--border);"
               onerror="this.style.display='none'">
          <span style="font-size:0.75rem;color:var(--text-3);">Current poster — upload a new one to replace it</span>
        </div>
        <?php endif; ?>
        <input type="file" name="poster_image" class="form-control" accept="image/*">
      </div>

    </div>
  </div>
</div>
<div class="btn-group">
  <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update Movie</button>
  <a href="index.php" class="btn btn-secondary">Cancel</a>
  <a href="#" class="btn btn-danger" style="margin-left:auto;"
     data-delete="<?= htmlspecialchars($movie['title']) ?>"
     data-href="index.php?delete=<?= $id ?>">
    <i class="fas fa-trash"></i> Delete Movie
  </a>
</div>
</form>
<?php include '../includes/footer.php'; ?>
