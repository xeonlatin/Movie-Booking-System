<?php
session_start();
require_once "includes/db.php";

// ✅ Login check - agar logged in nahi hai toh login page par bhejo
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$success = "";
$error   = "";

// ── Avatar Upload ──
if (isset($_FILES['avatar']) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {

    $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
    $allowed_exts  = ['jpg', 'jpeg', 'png'];
    $max_size      = 2 * 1024 * 1024; // 2MB

    $file_type = mime_content_type($_FILES['avatar']['tmp_name']);
    $file_ext  = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
    $file_size = $_FILES['avatar']['size'];

    if (!in_array($file_type, $allowed_types)) {
        $error = "Only JPG and PNG images are allowed.";
    } elseif (!in_array($file_ext, $allowed_exts)) {
        $error = "Invalid file type. Please use .jpg or .png";
    } elseif ($file_size > $max_size) {
        $error = "Image must be under 2MB.";
    } else {
        $upload_dir = 'uploads/avatars/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);

        $new_filename = 'avatar_' . $_SESSION['user_id'] . '_' . time() . '.' . $file_ext;
        $upload_path  = $upload_dir . $new_filename;

        if (move_uploaded_file($_FILES['avatar']['tmp_name'], $upload_path)) {
            $stmt = mysqli_prepare($conn, "UPDATE users SET avatar = ? WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "si", $upload_path, $_SESSION['user_id']);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);
            $_SESSION['user_avatar'] = $upload_path;
            $success = "Profile picture updated!";
        } else {
            $error = "Upload failed. Please try again.";
        }
    }
}
// ✅ Database se real user data lao
$user_id = $_SESSION['user_id'];
$stmt = mysqli_prepare($conn, "SELECT id, username, full_name, email, phone, avatar, status FROM users WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

// ✅ Database se real bookings lao
$bookings = [];
$bstmt = mysqli_prepare($conn, "SELECT * FROM bookings WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
mysqli_stmt_bind_param($bstmt, "i", $user_id);
mysqli_stmt_execute($bstmt);
$bresult = mysqli_stmt_get_result($bstmt);
while ($row = mysqli_fetch_assoc($bresult)) {
    $bookings[] = $row;
}
mysqli_stmt_close($bstmt);

$total_bookings = count($bookings);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - CineMax</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/pages.css">
    <link rel="stylesheet" href="css/additional.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<?php include "includes/header.php"; ?>
<?php if (!empty($success)): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    showToast('<?php echo addslashes($success); ?>', 'success');
});
</script>
<?php endif; ?>

<?php if (!empty($error)): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    showToast('<?php echo addslashes($error); ?>', 'error');
});
</script>
<?php endif; ?>
    <section class="profile-section">
        <div class="container">
            <div class="profile-grid">
                <!-- Sidebar -->
                <div class="profile-sidebar">
                    <div class="profile-card">
                        <div class="profile-avatar">
    <img id="avatarImg"
         src="<?php echo htmlspecialchars($user['avatar'] ?? 'default-avatar.png'); ?>"
         alt="User"
         onerror="this.src='https://ui-avatars.com/api/?name=<?php echo urlencode($user['full_name'] ?? 'User'); ?>&background=e50914&color=fff&size=200'">
    <button class="edit-avatar" onclick="document.getElementById('avatarUpload').click()" title="Change photo">
        <i class="fas fa-camera"></i>
    </button>
    <input type="file" id="avatarUpload" name="avatar" accept=".jpg,.jpeg,.png" style="display:none">
</div>
                        <!-- ✅ Real user name -->
                        <h3><?php echo htmlspecialchars($user['full_name'] ?? 'User'); ?></h3>
                        <!-- ✅ Real email -->
                        <p><?php echo htmlspecialchars($user['email'] ?? ''); ?></p>
                        <div class="profile-stats">
                            <div class="stat">
                                <!-- ✅ Real booking count -->
                                <strong><?php echo $total_bookings; ?></strong>
                                <span>Bookings</span>
                            </div>
                            <div class="stat">
                                <strong>0</strong>
                                <span>Points</span>
                            </div>
                        </div>
                    </div>

                    <nav class="profile-menu">
                        
                        <!-- ✅ Real logout -->
                        <a href="logout.php" class="menu-item logout"><i class="fas fa-sign-out-alt"></i> Logout</a>
<a href="delete_profile.php" class="menu-item delete-profile" onclick="return confirm('Are you sure you want to delete your profile? This action cannot be undone.')"><i class="fas fa-trash-alt"></i> Delete Profile</a>
                    </nav>
                </div>
                

                <!-- Main Content -->
                <div class="profile-content">
                    <!-- Personal Information -->
                    <div class="content-section">
                        <div class="section-header">
                            <h2>Personal Information</h2>

                        </div>
                        <div class="info-grid">
                            <div class="info-item">
                                <label>Full Name</label>
                                <!-- ✅ Real data -->
                                <p><?php echo htmlspecialchars($user['full_name'] ?? '—'); ?></p>
                            </div>
                            <div class="info-item">
                                <label>Email</label>
                                <p><?php echo htmlspecialchars($user['email'] ?? '—'); ?></p>
                            </div>
                            <div class="info-item">
                                <label>Phone</label>
                                <p><?php echo htmlspecialchars($user['phone'] ?? '—'); ?></p>
                            </div>
                            <div class="info-item">
                                <label>Username</label>
                                <p><?php echo htmlspecialchars($user['username'] ?? '—'); ?></p>
                            </div>
                            <div class="info-item">
                                <label>Status</label>
                                <p><?php echo htmlspecialchars(ucfirst($user['status'] ?? 'active')); ?></p>
                            </div>
                            <div class="info-item">
                                <label>Member Since</label>
                                <p><?php echo isset($user['id']) ? '2026' : '—'; ?></p>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Bookings - ✅ Real data from database -->
                    <div class="content-section">
                        <div class="section-header">
                            <h2>Recent Bookings</h2>
                            <a href="#" class="view-all">View All <i class="fas fa-arrow-right"></i></a>
                        </div>
                        <div class="bookings-list">
                            <?php if (empty($bookings)): ?>
                                <div style="text-align:center;padding:40px;color:var(--text-secondary);">
                                    <i class="fas fa-ticket-alt" style="font-size:48px;margin-bottom:16px;display:block;"></i>
                                    <p>No bookings yet. <a href="index.php">Book a movie!</a></p>
                                </div>
                            <?php else: ?>
                                <?php foreach ($bookings as $b): ?>
                                <div class="booking-card">
                                    <div class="booking-poster">
                                        <img src="https://images.unsplash.com/photo-1594908900066-3f47337549d8?w=200" alt="Movie">
                                    </div>
                                    <div class="booking-details">
                                        <h4>Booking #<?php echo $b['id']; ?></h4>
                                        <p>CineMax IMAX Theatre</p>
                                        <div class="booking-meta">
                                            <span><i class="fas fa-couch"></i> <?php echo htmlspecialchars($b['seats']); ?></span>
                                            <span><i class="fas fa-money-bill"></i> $<?php echo number_format($b['total_amount'], 2); ?></span>
                                            <span><i class="fas fa-calendar"></i> <?php echo date('M d, Y', strtotime($b['created_at'])); ?></span>
                                        </div>
                                        <span class="booking-status <?php echo strtolower($b['status']); ?>">
                                            <?php echo ucfirst($b['status']); ?>
                                        </span>
                                    </div>
                                    <div class="booking-actions">
                                        <button class="btn-small primary">View Ticket</button>
                                        <button class="btn-small">Cancel</button>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Favorite Movies -->
                    <!-- Favorite Movies -->
<div class="content-section">
    <div class="section-header">
        <h2>Favorite Movies</h2>
        <a href="movies.php" class="view-all">Browse Movies <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="favorites-grid" id="favoritesGrid">
        <!-- Populated by JS from localStorage -->
    </div>
</div>
                </div>
            </div>
        </div>
    </section>

<?php include "includes/footer.php"; ?>
<script src="js/main.js"></script>
<script>
// ── Avatar Upload ──
// ── Avatar Upload ──
document.getElementById('avatarUpload').addEventListener('change', function () {
    const file = this.files[0];
    if (!file) return;

    const allowed = ['image/jpeg', 'image/jpg', 'image/png'];
    const maxSize = 2 * 1024 * 1024;

    if (!allowed.includes(file.type)) {
        showToast('Only JPG and PNG images are allowed.', 'error');
        this.value = '';
        return;
    }
    if (file.size > maxSize) {
        showToast('Image must be under 2MB.', 'error');
        this.value = '';
        return;
    }

    // show instant preview
    const reader = new FileReader();
    reader.onload = e => document.getElementById('avatarImg').src = e.target.result;
    reader.readAsDataURL(file);

    // upload to server
    const formData = new FormData();
    formData.append('avatar', file);

    showToast('Uploading...', 'success');

    fetch('profile.php', { method: 'POST', body: formData })
        .then(res => {
            if (res.ok) showToast('Profile picture updated!', 'success');
            else        showToast('Upload failed. Try again.', 'error');
        })
        .catch(() => showToast('Upload failed. Try again.', 'error'));
});

// ── Favorites ──
function loadFavorites() {
    const grid = document.getElementById('favoritesGrid');
    const favs = JSON.parse(localStorage.getItem('cinemax_favorites') || '[]');

    if (favs.length === 0) {
        grid.innerHTML = `
            <div class="favorites-empty" style="grid-column:1/-1">
                <i class="fas fa-heart"></i>
                <p>No favorites yet.<br><a href="movies.php">Browse movies</a> and click ♥ to add some!</p>
            </div>`;
        return;
    }

    grid.innerHTML = favs.map((m, i) => `
        <div class="favorite-card">
            <div class="favorite-poster">
                <img src="${m.image}" alt="${m.title}" onerror="this.src='https://via.placeholder.com/130x195?text=Movie'">
                <button class="btn-remove" onclick="removeFavorite(${i})" title="Remove"><i class="fas fa-times"></i></button>
            </div>
            <h4>${m.title}</h4>
            <p>${m.year} • ${m.genre}</p>
        </div>`).join('');
}

function removeFavorite(index) {
    const favs = JSON.parse(localStorage.getItem('cinemax_favorites') || '[]');
    favs.splice(index, 1);
    localStorage.setItem('cinemax_favorites', JSON.stringify(favs));
    loadFavorites();
}

loadFavorites();
</script>
</body>
</html>