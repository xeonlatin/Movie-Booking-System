<?php
session_start();
require_once '../includes/auth_guard.php';
require_once '../includes/db.php';

$errors = [];
$d = [
    'title'        => '',
    'year'         => date('Y'),
    'genre'        => 'animation',
    'rating'       => '',
    'poster_image' => '',
    'trailer_url'  => '',
    'status'       => 'now-showing',
    'release_date' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $d = $_POST;
    if (empty(trim($d['title'])))        $errors[] = 'Movie title is required.';
    if (empty($d['year']) || !is_numeric($d['year'])) $errors[] = 'A valid year is required.';

    if (!$errors) {
        $posterFile = null;

        // Handle file upload
        if (!empty($_FILES['poster_file']['name'])) {
            $uploadDir = '../uploads/posters/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);
            $ext        = strtolower(pathinfo($_FILES['poster_file']['name'], PATHINFO_EXTENSION));
            $posterFile = 'kids_poster_' . time() . '.' . $ext;
            move_uploaded_file($_FILES['poster_file']['tmp_name'], $uploadDir . $posterFile);
        } elseif (!empty($d['poster_image'])) {
            // Use URL directly
            $posterFile = $d['poster_image'];
        }

        $title  = $d['title'];
        $year   = (int)$d['year'];
        $genre  = $d['genre'];
        $rating = isset($d['rating']) && $d['rating'] !== '' ? (float)$d['rating'] : 0.0;
        $tu     = $d['trailer_url'];
        $status = $d['status'];
        $rd     = $d['release_date'] ?: null;

        $stmt = $conn->prepare("INSERT INTO kids_movies (title, year, genre, rating, poster_image, trailer_url, status, release_date) VALUES (?,?,?,?,?,?,?,?)");
        $stmt->bind_param("sissdsss", $title, $year, $genre, $rating, $posterFile, $tu, $status, $rd);

        if ($stmt->execute()) {
            header("Location: index.php?success=" . urlencode("Kids movie added successfully."));
            exit();
        } else {
            $errors[] = "Database error: " . $conn->error;
        }
    }
}

$pageTitle   = 'Add Kids Movie';
$breadcrumbs = [
    ['label'=>'Dashboard','url'=>'../dashboard.php'],
    ['label'=>'Kids Movies','url'=>'index.php'],
    ['label'=>'Add Kids Movie'],
];
$depth = 1;
include '../includes/header.php';
?>
<div class="page-header">
  <div class="page-title"><h1>Add Kids Movie</h1><p>Add a new title to the kids catalogue.</p></div>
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
               value="<?= htmlspecialchars($d['title']) ?>" placeholder="e.g. The Lion King" required>
      </div>

      <div class="form-group">
        <label class="form-label">Year <span class="req">*</span></label>
        <input type="number" name="year" class="form-control"
               value="<?= (int)$d['year'] ?>" min="1990" max="2030" required>
      </div>

      <div class="form-group">
        <label class="form-label">Genre</label>
        <select name="genre" class="form-control">
          <?php foreach (['animation','adventure','comedy','fantasy','family','other'] as $g): ?>
          <option value="<?= $g ?>" <?= $d['genre']===$g ? 'selected' : '' ?>><?= ucfirst($g) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label">Star Rating <span style="color:var(--text-3);font-weight:400;">(0–10)</span></label>
        <input type="number" name="rating" class="form-control"
               value="<?= htmlspecialchars($d['rating']) ?>" min="0" max="10" step="0.1" placeholder="e.g. 8.5">
      </div>

      <div class="form-group">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
          <option value="now-showing" <?= $d['status']==='now-showing' ? 'selected' : '' ?>>Now Showing</option>
          <option value="coming-soon" <?= $d['status']==='coming-soon' ? 'selected' : '' ?>>Coming Soon</option>
        </select>
      </div>

      <div class="form-group">
        <label class="form-label">Release Date</label>
        <input type="date" name="release_date" class="form-control"
               value="<?= htmlspecialchars($d['release_date']) ?>">
      </div>

      <div class="form-group form-full">
        <label class="form-label">Trailer URL</label>
        <div class="input-icon-wrap">
          <i class="fas fa-link input-icon"></i>
          <input type="url" name="trailer_url" class="form-control"
                 value="<?= htmlspecialchars($d['trailer_url']) ?>"
                 placeholder="https://youtube.com/watch?v=...">
        </div>
      </div>

      <div class="form-group form-full">
        <label class="form-label">Poster Image URL</label>
        <div class="input-icon-wrap">
          <i class="fas fa-image input-icon"></i>
          <input type="url" name="poster_image" id="posterUrl" class="form-control"
                 value="<?= htmlspecialchars($d['poster_image']) ?>"
                 placeholder="https://…/poster.jpg">
        </div>
        <span class="form-hint">Paste a direct image URL, or upload a file below.</span>
      </div>

      <div class="form-group form-full">
        <label class="form-label">— or upload a poster file —</label>
        <input type="file" name="poster_file" class="form-control" accept="image/*" id="posterFile">
        <span class="form-hint">JPG, PNG or WEBP. Max 2 MB. Upload overrides URL above.</span>
      </div>

      <!-- Poster preview -->
      <div class="form-group form-full" id="previewWrap" style="display:none;">
        <label class="form-label">Preview</label>
        <img id="posterPreview" src="" alt="Preview"
             style="height:120px;border-radius:8px;border:1px solid var(--border);">
      </div>

    </div>
  </div>
</div>
<div class="btn-group">
  <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save Movie</button>
  <a href="index.php" class="btn btn-secondary">Cancel</a>
</div>
</form>

<script>
// Live poster preview from URL
document.getElementById('posterUrl').addEventListener('input', function() {
  const wrap = document.getElementById('previewWrap');
  const img  = document.getElementById('posterPreview');
  if (this.value) { img.src = this.value; wrap.style.display = ''; }
  else            { wrap.style.display = 'none'; }
});
// Live poster preview from file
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
<?php if ($d['poster_image']): ?>
document.getElementById('previewWrap').style.display = '';
document.getElementById('posterPreview').src = '<?= addslashes($d['poster_image']) ?>';
<?php endif; ?>
</script>
<?php include '../includes/footer.php'; ?>
