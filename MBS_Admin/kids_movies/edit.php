<?php
session_start();
require_once '../includes/auth_guard.php';
require_once '../includes/db.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: index.php"); exit(); }

$movie = $conn->query("SELECT * FROM kids_movies WHERE id=$id")->fetch_assoc();
if (!$movie) { header("Location: index.php?error=" . urlencode("Movie not found.")); exit(); }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = $_POST;
    if (empty(trim($d['title'])))        $errors[] = 'Movie title is required.';
    if (empty($d['year']) || !is_numeric($d['year'])) $errors[] = 'A valid year is required.';

    if (!$errors) {
        $posterFile = $movie['poster_image'];

        if (!empty($_FILES['poster_file']['name'])) {
            $uploadDir = '../uploads/posters/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $ext        = strtolower(pathinfo($_FILES['poster_file']['name'], PATHINFO_EXTENSION));
            $posterFile = 'kids_poster_' . $id . '_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['poster_file']['tmp_name'], $uploadDir . $posterFile);
        } elseif (!empty($d['poster_image'])) {
            $posterFile = $d['poster_image'];
        }

        $title  = $d['title'];
        $year   = (int)$d['year'];
        $genre  = $d['genre'];
        $rating = isset($d['rating']) && $d['rating'] !== '' ? (float)$d['rating'] : 0.0;
        $tu     = $d['trailer_url'];
        $status = $d['status'];
        $rd     = $d['release_date'] ?: null;

        $stmt = $conn->prepare("UPDATE kids_movies SET title=?, year=?, genre=?, rating=?, poster_image=?, trailer_url=?, status=?, release_date=? WHERE id=?");
        $stmt->bind_param("sissdssssi", $title, $year, $genre, $rating, $posterFile, $tu, $status, $rd, $id);

        if ($stmt->execute()) {
            header("Location: index.php?success=" . urlencode("Kids movie updated successfully."));
            exit();
        } else {
            $errors[] = "Database error: " . $conn->error;
        }
    }
    $movie = array_merge($movie, $_POST);
}

$pageTitle   = 'Edit Kids Movie';
$breadcrumbs = [
    ['label'=>'Dashboard','url'=>'../dashboard.php'],
    ['label'=>'Kids Movies','url'=>'index.php'],
    ['label'=>'Edit: ' . htmlspecialchars($movie['title'])],
];
$depth = 1;
include '../includes/header.php';

$currentPoster = $movie['poster_image'] ?? '';
$isUrl = str_starts_with($currentPoster, 'http');
$posterDisplaySrc = $isUrl ? $currentPoster : '../uploads/posters/' . $currentPoster;
?>
<div class="page-header">
  <div class="page-title"><h1>Edit Kids Movie</h1><p>Updating <strong><?= htmlspecialchars($movie['title']) ?></strong></p></div>
  <div class="page-actions"><a href="index.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Back</a></div>
</div>

<?php foreach ($errors as $e): ?>
<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($e) ?></div>
<?php endforeach; ?>

<form method="POST" enctype="multipart/form-data" class="dirty-track">
<div class="panel">
  <div class="panel-header"><h2><i class="fas fa-child"></i> Movie Details</h2></div>
  <div class="panel-body">
    <div class="form-grid">

      <div class="form-group form-full">
        <label class="form-label">Movie Title <span class="req">*</span></label>
        <input type="text" name="title" class="form-control"
               value="<?= htmlspecialchars($movie['title']) ?>" required>
      </div>

      <div class="form-group">
        <label class="form-label">Year <span class="req">*</span></label>
        <input type="number" name="year" class="form-control"
               value="<?= (int)$movie['year'] ?>" min="1990" max="2030" required>
      </div>

      <div class="form-group">
        <label class="form-label">Genre</label>
        <select name="genre" class="form-control">
          <?php foreach (['animation','adventure','comedy','fantasy','family','other'] as $g): ?>
          <option value="<?= $g ?>" <?= $movie['genre']===$g ? 'selected' : '' ?>><?= ucfirst($g) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label">Star Rating <span style="color:var(--text-3);font-weight:400;">(0–10)</span></label>
        <input type="number" name="rating" class="form-control"
               value="<?= $movie['rating'] ?>" min="0" max="10" step="0.1">
      </div>

      <div class="form-group">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
          <option value="now-showing" <?= $movie['status']==='now-showing' ? 'selected' : '' ?>>Now Showing</option>
          <option value="coming-soon" <?= $movie['status']==='coming-soon' ? 'selected' : '' ?>>Coming Soon</option>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label">Release Date</label>
        <input type="date" name="release_date" class="form-control"
               value="<?= htmlspecialchars($movie['release_date'] ?? '') ?>">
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
        <label class="form-label">Poster Image URL</label>
        <div class="input-icon-wrap">
          <i class="fas fa-image input-icon"></i>
          <input type="url" name="poster_image" id="posterUrl" class="form-control"
                 value="<?= $isUrl ? htmlspecialchars($currentPoster) : '' ?>"
                 placeholder="https://…/poster.jpg">
        </div>
        <span class="form-hint">Paste a direct image URL, or upload a file below.</span>
      </div>

      <div class="form-group form-full">
        <label class="form-label">— or upload a new poster file —</label>
        <input type="file" name="poster_file" class="form-control" accept="image/*" id="posterFile">
        <span class="form-hint">JPG, PNG or WEBP. Max 2 MB. Upload overrides URL above.</span>
      </div>

      <!-- Current / preview -->
      <div class="form-group form-full" id="previewWrap" style="<?= $currentPoster ? '' : 'display:none;' ?>">
        <label class="form-label">Poster Preview</label>
        <img id="posterPreview"
             src="<?= htmlspecialchars($posterDisplaySrc) ?>"
             alt="Poster preview"
             style="height:120px;border-radius:8px;border:1px solid var(--border);"
             onerror="this.style.opacity='0.3'">
        <?php if ($currentPoster): ?>
        <div style="margin-top:6px;font-size:0.75rem;color:var(--text-3);">Current poster — upload or paste a URL to replace it.</div>
        <?php endif; ?>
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

<script>
document.getElementById('posterUrl').addEventListener('input', function() {
  const wrap = document.getElementById('previewWrap');
  const img  = document.getElementById('posterPreview');
  if (this.value) { img.src = this.value; wrap.style.display = ''; }
  else            { wrap.style.display = 'none'; }
});
document.getElementById('posterFile').addEventListener('change', function() {
  if (this.files && this.files[0]) {
    const reader = new FileReader();
    reader.onload = e => {
      document.getElementById('posterPreview').src = e.target.result;
      document.getElementById('previewWrap').style.display = '';
    };
    reader.readAsDataURL(this.files[0]);
  }
});
</script>
<?php include '../includes/footer.php'; ?>
