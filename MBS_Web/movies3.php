<?php
$conn = mysqli_connect("localhost", "root", "", "movie_booking_db");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Pagination setup
$page = $_GET['page'] ?? 3;
$limit = 8; // movies per page
$offset = ($page - 1) * $limit;

// Fetch movies
$page = $_GET['page'] ?? 3;
$limit = 8; // movies per page
$offset = ($page - 1) * $limit;

// Fetch only 'now_showing' movies
$sql = "SELECT * FROM movies WHERE status = 'now_showing' ORDER BY release_date DESC LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Browse Movies - CineMax</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/pages.css">
    <link rel="stylesheet" href="css/additional.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<?php
include "includes/header.php";
?>
   

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <h1>Browse Movies</h1>
            <p>Discover and book your favorite movies</p>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="filter-section">
        <div class="container">
            <div class="filter-bar">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search movies..." id="searchInput">
                </div>
                <div class="filter-controls">
                    <select id="genreFilter">
                        <option value="">All Genres</option>
                        <option value="action">Action</option>
                        <option value="comedy">Comedy</option>
                        <option value="drama">Drama</option>
                        <option value="horror">Horror</option>
                        <option value="scifi">Sci-Fi</option>
                        <option value="romance">Romance</option>
                        <option value="thriller">Thriller</option>
                        <option value="animation">Animation</option>
                    </select>
                    <select id="languageFilter">
                        <option value="">All Languages</option>
                        <option value="english">English</option>
                        <option value="hindi">Hindi</option>
                        <option value="spanish">Spanish</option>
                        <option value="french">French</option>
                    </select>
                    <select id="statusFilter">
                        <option value="now-showing">Now Showing</option>
                        <option value="coming-soon">Coming Soon</option>
                        <option value="all">All Movies</option>
                    </select>
                    <select id="sortFilter">
                        <option value="popular">Most Popular</option>
                        <option value="rating">Highest Rated</option>
                        <option value="newest">Newest First</option>
                        <option value="name">A-Z</option>
                    </select>
                </div>
            </div>
        </div>
    </section>

    <!-- Movies Grid -->
    <!-- Now Showing Section -->
    <section class="movie-section">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-fire"></i> Now Showing</h2>
                <a href="movies.php" class="view-all">View All <i class="fas fa-arrow-right"></i></a>
            </div>

            
<div class="movie-grid">
<?php
if ($result && mysqli_num_rows($result) > 0) {
    while ($movie = mysqli_fetch_assoc($result)) {
        ?>
        <div class="movie-card">
            <div class="movie-poster">
                <img src="<?= $movie['poster_image'] ?? 'default-poster.jpg' ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
                <div class="movie-overlay">
                    <a href="trailer.php?movie=<?= urlencode($movie['title']) ?>&trailer=<?= $movie['trailer_url'] ?? '#' ?>&image=<?= urlencode($movie['poster_image'] ?? 'default-poster.jpg') ?>" class="btn-play">
                        <i class="fas fa-play"></i>
                    </a>
                    <button class="btn-favorite" data-title="<?= htmlspecialchars($movie['title']) ?>" data-image="<?= htmlspecialchars($movie['poster_image'] ?? 'default-poster.jpg') ?>" data-year="<?= $movie['year'] ?? '' ?>" data-genre="<?= $movie['genre'] ?? '' ?>">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="movie-rating">
                    <i class="fas fa-star"></i> <?= $movie['rating'] ?? 'N/A' ?>
                </div>
            </div>
            <div class="movie-info">
                <h3><?= htmlspecialchars($movie['title']) ?></h3>
                <div class="movie-meta">
                    <span><?= $movie['year'] ?? 'N/A' ?></span>
                    <span>•</span>
                    <span><?= $movie['genre'] ?? '' ?></span>
                </div>
                <a href="movie-details.php?movie=<?= urlencode($movie['title']) ?>&image=<?= urlencode($movie['poster_image'] ?? 'default-poster.jpg') ?>&trailer=<?= $movie['trailer_url'] ?? '#' ?>" class="btn-book">Book Tickets</a>
            </div>
        </div>
        <?php
    }
} else {
    echo "<p>No movies found.</p>";
}
?>
</div>
        </div>
        
        <!-- Pagination -->
            <div class="pagination">
                <button class="page-btn" onclick="window.location.href='movies2.php'"><i class="fas fa-chevron-left"></i></button>
                <button class="page-btn" onclick="window.location.href='movies.php'">1</button>
                <button class="page-btn" onclick="window.location.href='movies2.php'">2</button>
                <button class="page-btn active">3</button>
                <button class="page-btn" onclick="window.location.href='movies4.php'">4</button>
                <button class="page-btn" onclick="window.location.href='movies4.php'"><i class="fas fa-chevron-right"></i></button>
            </div>
    </section>

<?php
include "includes/footer.php"
?>
<?php include "includes/filter.php"; ?>
<script src="js/main.js"></script>
<script src="js/notifications.js"></script>
<script src="js/main.js"></script>
<script src="js/notifications.js"></script>
<script>
(function () {

    function setHeart(btn, active) {
        const icon = btn.querySelector('i');
        if (active) {
            icon.classList.replace('far', 'fas');
            icon.style.color = '#e50914';
            btn.classList.add('active');
        } else {
            icon.classList.replace('fas', 'far');
            icon.style.color = '';
            btn.classList.remove('active');
        }
    }

    const saved = JSON.parse(localStorage.getItem('cinemax_favorites') || '[]');

    document.querySelectorAll('.btn-favorite').forEach(btn => {
        const title = btn.dataset.title;
        if (saved.some(f => f.title === title)) {
            setHeart(btn, true);
        }

        btn.addEventListener('click', function () {
            const favs  = JSON.parse(localStorage.getItem('cinemax_favorites') || '[]');
            const title = btn.dataset.title;
            const movie = { title, image: btn.dataset.image, year: btn.dataset.year, genre: btn.dataset.genre };
            const idx   = favs.findIndex(f => f.title === title);

            if (idx === -1) {
                favs.push(movie);
                setHeart(btn, true);
                showToast('Added to Favorites ♥');
            } else {
                favs.splice(idx, 1);
                setHeart(btn, false);
                showToast('Removed from Favorites');
            }
            localStorage.setItem('cinemax_favorites', JSON.stringify(favs));
        });
    });

    function showToast(msg) {
        const t = document.createElement('div');
        t.textContent = msg;
        t.style.cssText = 'position:fixed;bottom:24px;left:50%;transform:translateX(-50%);background:#e50914;color:#fff;padding:10px 22px;border-radius:30px;font-size:14px;font-weight:600;z-index:9999;transition:opacity 0.4s;';
        document.body.appendChild(t);
        setTimeout(() => { t.style.opacity = '0'; setTimeout(() => t.remove(), 400); }, 2000);
    }

})();
</script>
</body>
</html>
