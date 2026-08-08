<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kids Movies - CineMax</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/pages.css">
    <link rel="stylesheet" href="css/additional.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* Kids section accent color override */
        .kids-accent { color: #f5a623; }

        .page-header.kids-header {
            background: linear-gradient(135deg, #1a0533 0%, #0d1b3e 50%, #0a2a1a 100%);
        }

        .page-header.kids-header h1 {
            background: linear-gradient(90deg, #f5a623, #ff6b9d);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .kids-banner {
            display: flex;
            align-items: center;
            gap: 12px;
            justify-content: center;
            margin-top: 12px;
            background: rgba(245,166,35,0.1);
            border: 1px solid rgba(245,166,35,0.3);
            border-radius: 50px;
            padding: 8px 24px;
            width: fit-content;
            margin: 12px auto 0;
        }

        .kids-banner i { color: #f5a623; }
        .kids-banner span { font-size: 14px; color: #b3b3b3; }

        /* ── Responsive overrides ── */

        /* Filter bar: stack on small screens */
        @media (max-width: 768px) {
            .filter-bar {
                flex-direction: column;
                gap: 12px;
            }

            .search-box {
                width: 100%;
            }

            .search-box input {
                width: 100%;
            }

            .filter-controls {
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 10px;
                width: 100%;
            }

            .filter-controls select {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .filter-controls {
                grid-template-columns: 1fr;
            }
        }

        /* Listing header */
        @media (max-width: 600px) {
            .listing-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
        }

        /* Movie grid: responsive columns */
        @media (max-width: 1024px) {
            .movie-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 768px) {
            .movie-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 480px) {
            .movie-grid {
                grid-template-columns: 1fr;
            }

            .kids-banner {
                padding: 8px 14px;
                text-align: center;
            }

            .kids-banner span {
                font-size: 12px;
            }
        }

        /* Pagination */
        @media (max-width: 480px) {
            .pagination {
                flex-wrap: wrap;
                justify-content: center;
                gap: 6px;
            }
        }
    </style>
</head>
<body>
<?php
include "includes/header.php";
?>

    <!-- Page Header -->
    <section class="page-header kids-header">
        <div class="container">
            <h1>🎬 Kids Movies</h1>
            <p>Fun, safe, and exciting movies just for kids!</p>
            <div class="kids-banner">
                <i class="fas fa-shield-alt"></i>
                <span>All content is age-appropriate and family-friendly</span>
            </div>
        </div>
    </section>

    <!-- Filter Section -->
    <section class="filter-section">
        <div class="container">
            <div class="filter-bar">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search kids movies..." id="searchInput">
                </div>
                <div class="filter-controls">
                    <select id="genreFilter">
                        <option value="">All Genres</option>
                        <option value="animation">Animation</option>
                        <option value="adventure">Adventure</option>
                        <option value="comedy">Comedy</option>
                        <option value="fantasy">Fantasy</option>
                        <option value="family">Family</option>
                        <option value="musical">Musical</option>
                    </select>
                    <select id="ageFilter">
                        <option value="">All Ages</option>
                        <option value="3+">3+</option>
                        <option value="6+">6+</option>
                        <option value="8+">8+</option>
                        <option value="12+">12+</option>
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

    <!-- Kids Movies Grid -->
    <section class="movies-listing">
        <div class="container">
            <div class="listing-header">
                <h2>Now Showing <span class="count">(12 Kids Movies)</span></h2>
                <div class="view-toggle">
                    <button class="view-btn active" data-view="grid"><i class="fas fa-th"></i></button>
                    <button class="view-btn" data-view="list"><i class="fas fa-list"></i></button>
                </div>
            </div>

<div class="movie-grid" id="moviesGrid">
<?php
$conn = mysqli_connect("localhost","root","","movie_booking_db");
if(!$conn){ die("Connection failed: ".mysqli_connect_error()); }

// Pagination variables
$moviesPerPage = 6; // number of movies per page
$page = 2;          // since this is kids2.php
$offset = ($page - 1) * $moviesPerPage;

// Fetch next set of kids movies
$sql = "SELECT * FROM kids_movies ORDER BY release_date DESC LIMIT $moviesPerPage OFFSET $offset";
$result = mysqli_query($conn, $sql);

if($result && mysqli_num_rows($result) > 0){
    while($movie = mysqli_fetch_assoc($result)){
        $status = $movie['status'] ?? 'now-showing';
        $rating = ($movie['rating'] != 0) ? $movie['rating'] : 'N/A';
        ?>
        <div class="movie-card" data-genre="<?= htmlspecialchars($movie['genre']) ?>" data-rating="<?= $rating ?>" data-status="<?= $status ?>">
            <div class="movie-poster">
                <img src="<?= $movie['poster_image'] ?>" alt="<?= htmlspecialchars($movie['title']) ?>">
                <div class="movie-overlay">
                    <a href="movie-details.php?movie=<?= urlencode($movie['title']) ?>" class="btn-play"><i class="fas fa-play"></i></a>
                    <button class="btn-favorite" 
                        data-title="<?= htmlspecialchars($movie['title']) ?>" 
                        data-image="<?= $movie['poster_image'] ?>" 
                        data-year="<?= $movie['year'] ?>" 
                        data-genre="<?= htmlspecialchars($movie['genre']) ?>">
                        <i class="far fa-heart"></i>
                    </button>
                </div>
                <div class="movie-rating">
                    <i class="fas fa-star"></i> <?= $rating ?>
                </div>
                <?php if($status == 'coming-soon'): ?>
                    <span class="movie-badge coming-soon">Coming Soon</span>
                <?php else: ?>
                    <span class="movie-badge now-showing">Now Showing</span>
                <?php endif; ?>
            </div>
            <div class="movie-info">
                <h3><?= htmlspecialchars($movie['title']) ?></h3>
                <div class="movie-meta">
                    <span><?= $movie['year'] ?></span> • <span><?= htmlspecialchars($movie['genre']) ?></span>
                </div>
                <?php if($status == 'coming-soon'): ?>
                    <button class="btn-notify"><i class="fas fa-bell"></i> Notify Me</button>
                <?php else: ?>
                    <a href="movie-details.php?movie=<?= urlencode($movie['title']) ?>&image=<?= urlencode($movie['poster_image']) ?>" class="btn-book">Book Tickets</a>
                <?php endif; ?>
            </div>
        </div>
        <?php
    }
} else {
    echo "<p>No more kids movies found.</p>";
}
?>
</div>

            <!-- Pagination -->
            <div class="pagination">
                <button class="page-btn" onclick="window.location.href='kids.php'"><i class="fas fa-chevron-left"></i></button>
                <button class="page-btn" onclick="window.location.href='kids.php'">1</button>
                <button class="page-btn active">2</button>
                <button class="page-btn" disabled><i class="fas fa-chevron-right"></i></button>
            </div>
        </div>
    </section>

<?php
include "includes/footer.php"
?>
<?php include "includes/filter.php"; ?>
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

        btn.addEventListener('click', function (e) {
    e.stopImmediatePropagation();  // ← ADD THIS - stops main.js handler from also firing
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
