<?php require_once "includes/auth_guard.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($_GET['movie']) ? htmlspecialchars(urldecode($_GET['movie']), ENT_QUOTES, 'UTF-8') : 'Avatar: The Way of Water'; ?> - CineMax</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/pages.css">
    <link rel="stylesheet" href="css/additional.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<?php
include "includes/header.php";

$movieName    = isset($_GET['movie'])   ? urldecode($_GET['movie'])   : 'Avatar: The Way of Water';
$movieImage   = isset($_GET['image'])   ? urldecode($_GET['image'])   : 'https://images.unsplash.com/photo-1594908900066-3f47337549d8?w=400';
$trailerVideo = isset($_GET['trailer']) ? preg_replace('/[^a-zA-Z0-9_\-]/', '', $_GET['trailer']) : '';

$movieName  = htmlspecialchars($movieName,  ENT_QUOTES, 'UTF-8');
$movieImage = htmlspecialchars($movieImage, ENT_QUOTES, 'UTF-8');

// Helper function - showtime links
function showtimeLink($movieName, $movieImage, $showtimeId, $time, $status = 'available', $badge = '') {
    $url = 'seat-selection.php?movie=' . urlencode($movieName)
         . '&image='       . urlencode($movieImage)
         . '&showtime_id=' . $showtimeId;
    $badgeHtml = $badge ? '<span class="badge-small">' . $badge . '</span>' : '';
    $disabled  = ($status === 'sold-out') ? 'onclick="return false;"' : '';
    return '<a href="' . ($status === 'sold-out' ? '#' : $url) . '" class="time-slot ' . $status . '" ' . $disabled . '>'
         . $time . ' ' . $badgeHtml . '</a>';
}
?>

    <!-- Movie Header -->
    <section class="movie-header">
        <div class="movie-header-bg" aria-hidden="true"></div>
        <div class="container">
            <div class="movie-header-content">
                <div class="movie-poster-large">
                    <img src="<?php echo $movieImage; ?>" alt="<?php echo $movieName; ?>">
                    <div class="movie-rating-large">
                        <i class="fas fa-star"></i>
                        <span>8.5</span>
                        <small>/10</small>
                    </div>
                </div>
                <div class="movie-details">
                    <div class="movie-badges">
                        <span class="badge now-showing">Now Showing</span>
                        <span class="badge">3D</span>
                        <span class="badge">IMAX</span>
                    </div>
                    <h1><?php echo $movieName; ?></h1>
                    <div class="movie-meta-large">
                        <span><i class="fas fa-clock"></i> 3h 12m</span>
                        <span><i class="fas fa-calendar"></i> 2023</span>
                        <span><i class="fas fa-tag"></i> Sci-Fi, Adventure, Action</span>
                        <span><i class="fas fa-film"></i> PG-13</span>
                    </div>
                    <p class="movie-description-large">
                        An epic adventure set in the world of Pandora, following the Sully family as they face new threats and explore the underwater world of Metkayina.
                    </p>
                    <div class="movie-actions">
                        <button class="btn-primary btn-large" onclick="scrollToShowtimes()">
                            <i class="fas fa-ticket-alt"></i> Book Tickets
                        </button>
                        <?php if (!empty($trailerVideo)): ?>
                        <a href="trailer.php?movie=<?php echo urlencode($movieName); ?>&trailer=<?php echo htmlspecialchars($trailerVideo, ENT_QUOTES, 'UTF-8'); ?>&image=<?php echo urlencode($movieImage); ?>" class="btn-secondary btn-large" style="text-decoration:none;">
                            <i class="fas fa-play"></i> Watch Trailer
                        </a>
                        <?php else: ?>
                        <button class="btn-secondary btn-large" onclick="playTrailer()">
                            <i class="fas fa-play"></i> Watch Trailer
                        </button>
                        <?php endif; ?>
                        <button class="btn-icon-large btn-favorite" data-title="<?php echo $movieName; ?>" data-image="<?php echo $movieImage; ?>"><i class="far fa-heart"></i></button>
                        <button class="btn-icon-large"><i class="fas fa-share-alt"></i></button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Trailer Modal (fallback for movies without trailer param) -->
    <div id="trailerModal" class="modal">
        <div class="modal-content">
            <span class="close-modal">&times;</span>
            <div class="video-container">
                <iframe width="100%" height="500" src="" frameborder="0" allowfullscreen></iframe>
            </div>
        </div>
    </div>

    <!-- Quick Info -->
    <section class="quick-info">
        <div class="container">
            <div class="info-grid">
                <div class="info-item"><i class="fas fa-video"></i><h4>Formats</h4><p>2D, 3D, IMAX 3D</p></div>
                <div class="info-item"><i class="fas fa-language"></i><h4>Languages</h4><p>English, Hindi, Tamil</p></div>
                <div class="info-item"><i class="fas fa-users"></i><h4>Audience</h4><p>PG-13 - Parents Strongly Cautioned</p></div>
                <div class="info-item"><i class="fas fa-map-marker-alt"></i><h4>Theatres</h4><p>Available in 45+ locations</p></div>
            </div>
        </div>
    </section>

    <!-- Showtimes Section -->
    <section class="showtimes-section" id="showtimes">
        <div class="container">
            <h2 class="section-title"><i class="fas fa-calendar-alt"></i> Select Date & Showtime</h2>

            <!-- Date Selection -->
            <div class="date-selector">
                <button class="date-btn prev-date"><i class="fas fa-chevron-left"></i></button>
                <div class="date-list">
                    <button class="date-item active"><span class="day">MON</span><span class="date">15</span><span class="month">MAR</span></button>
                    <button class="date-item"><span class="day">TUE</span><span class="date">16</span><span class="month">MAR</span></button>
                    <button class="date-item"><span class="day">WED</span><span class="date">17</span><span class="month">MAR</span></button>
                    <button class="date-item"><span class="day">THU</span><span class="date">18</span><span class="month">MAR</span></button>
                    <button class="date-item"><span class="day">FRI</span><span class="date">19</span><span class="month">MAR</span></button>
                    <button class="date-item"><span class="day">SAT</span><span class="date">20</span><span class="month">MAR</span></button>
                    <button class="date-item"><span class="day">SUN</span><span class="date">21</span><span class="month">MAR</span></button>
                </div>
                <button class="date-btn next-date"><i class="fas fa-chevron-right"></i></button>
            </div>

            <!-- Theatres & Showtimes -->
            <div class="theatres-list">

                <div class="theatre-card">
                    <div class="theatre-info">
                        <h3><i class="fas fa-building"></i> CineMax IMAX Theatre</h3>
                        <p><i class="fas fa-map-marker-alt"></i> Downtown Mall, 5th Avenue</p>
                        <div class="theatre-features">
                            <span class="feature-tag">IMAX</span>
                            <span class="feature-tag">Dolby Atmos</span>
                            <span class="feature-tag">Recliner Seats</span>
                        </div>
                    </div>
                    <div class="showtimes-list">
                        <div class="format-section">
                            <h4>IMAX 3D</h4>
                            <div class="time-slots">
                                <?php echo showtimeLink($movieName, $movieImage, 1, '10:00 AM'); ?>
                                <?php echo showtimeLink($movieName, $movieImage, 2, '01:30 PM'); ?>
                                <?php echo showtimeLink($movieName, $movieImage, 3, '04:45 PM', 'filling-fast', 'Filling Fast'); ?>
                                <?php echo showtimeLink($movieName, $movieImage, 4, '08:00 PM'); ?>
                                <?php echo showtimeLink($movieName, $movieImage, 5, '11:15 PM'); ?>
                            </div>
                        </div>
                        <div class="format-section">
                            <h4>2D</h4>
                            <div class="time-slots">
                                <?php echo showtimeLink($movieName, $movieImage, 6, '09:30 AM'); ?>
                                <?php echo showtimeLink($movieName, $movieImage, 7, '12:45 PM'); ?>
                                <?php echo showtimeLink($movieName, $movieImage, 8, '06:00 PM'); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="theatre-card">
                    <div class="theatre-info">
                        <h3><i class="fas fa-building"></i> Grand Cineplex</h3>
                        <p><i class="fas fa-map-marker-alt"></i> Westfield Shopping Center</p>
                        <div class="theatre-features">
                            <span class="feature-tag">3D</span>
                            <span class="feature-tag">Dolby Sound</span>
                        </div>
                    </div>
                    <div class="showtimes-list">
                        <div class="format-section">
                            <h4>3D</h4>
                            <div class="time-slots">
                                <?php echo showtimeLink($movieName, $movieImage, 9,  '10:30 AM'); ?>
                                <?php echo showtimeLink($movieName, $movieImage, 10, '02:00 PM'); ?>
                                <?php echo showtimeLink($movieName, $movieImage, 11, '05:30 PM'); ?>
                                <?php echo showtimeLink($movieName, $movieImage, 12, '09:00 PM', 'sold-out', 'Sold Out'); ?>
                            </div>
                        </div>
                        <div class="format-section">
                            <h4>2D</h4>
                            <div class="time-slots">
                                <?php echo showtimeLink($movieName, $movieImage, 13, '11:00 AM'); ?>
                                <?php echo showtimeLink($movieName, $movieImage, 14, '03:15 PM'); ?>
                                <?php echo showtimeLink($movieName, $movieImage, 15, '07:30 PM'); ?>
                                <?php echo showtimeLink($movieName, $movieImage, 16, '10:45 PM'); ?>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="theatre-card">
                    <div class="theatre-info">
                        <h3><i class="fas fa-building"></i> Star Cinema</h3>
                        <p><i class="fas fa-map-marker-alt"></i> City Center Plaza</p>
                        <div class="theatre-features">
                            <span class="feature-tag">3D</span>
                            <span class="feature-tag">Premium Seats</span>
                        </div>
                    </div>
                    <div class="showtimes-list">
                        <div class="format-section">
                            <h4>3D</h4>
                            <div class="time-slots">
                                <?php echo showtimeLink($movieName, $movieImage, 17, '09:00 AM'); ?>
                                <?php echo showtimeLink($movieName, $movieImage, 18, '12:30 PM'); ?>
                                <?php echo showtimeLink($movieName, $movieImage, 19, '04:00 PM'); ?>
                                <?php echo showtimeLink($movieName, $movieImage, 20, '07:30 PM'); ?>
                                <?php echo showtimeLink($movieName, $movieImage, 21, '11:00 PM'); ?>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Cast & Crew -->
    <section class="cast-section">
        <div class="container">
            <h2 class="section-title"><i class="fas fa-users"></i> Cast & Crew</h2>
            <div class="cast-slider">
                <div class="cast-card"><div class="cast-image"><img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=300" alt="Actor"></div><h4>Sam Worthington</h4><p>Jake Sully</p></div>
                <div class="cast-card"><div class="cast-image"><img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=300" alt="Actress"></div><h4>Zoe Saldaña</h4><p>Neytiri</p></div>
                <div class="cast-card"><div class="cast-image"><img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=300" alt="Actor"></div><h4>Sigourney Weaver</h4><p>Kiri</p></div>
                <div class="cast-card"><div class="cast-image"><img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?w=300" alt="Actor"></div><h4>Stephen Lang</h4><p>Colonel Quaritch</p></div>
                <div class="cast-card"><div class="cast-image"><img src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=300" alt="Actress"></div><h4>Kate Winslet</h4><p>Ronal</p></div>
                <div class="cast-card"><div class="cast-image"><img src="https://images.unsplash.com/photo-1517070208541-6ddc4d3efbcb?w=300" alt="Director"></div><h4>James Cameron</h4><p>Director</p></div>
            </div>
        </div>
    </section>

    <!-- Reviews -->
    <section class="reviews-section">
        <div class="container">
            <h2 class="section-title"><i class="fas fa-star"></i> User Reviews</h2>
            <div class="reviews-grid">
                <div class="review-card">
                    <div class="review-header">
                        <div class="reviewer-info"><img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=100" alt="User"><div><h4>John Smith</h4><div class="review-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div></div></div>
                        <span class="review-date">2 days ago</span>
                    </div>
                    <p class="review-text">Absolutely stunning visuals! James Cameron has done it again. The underwater scenes are breathtaking and the story keeps you engaged throughout the entire 3+ hours.</p>
                    <div class="review-actions"><button class="review-btn"><i class="far fa-thumbs-up"></i> Helpful (234)</button><button class="review-btn"><i class="far fa-comment"></i> Reply</button></div>
                </div>
                <div class="review-card">
                    <div class="review-header">
                        <div class="reviewer-info"><img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100" alt="User"><div><h4>Sarah Johnson</h4><div class="review-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i></div></div></div>
                        <span class="review-date">5 days ago</span>
                    </div>
                    <p class="review-text">A visual masterpiece! Must watch in IMAX 3D for the full experience. The world-building and attention to detail is incredible.</p>
                    <div class="review-actions"><button class="review-btn"><i class="far fa-thumbs-up"></i> Helpful (156)</button><button class="review-btn"><i class="far fa-comment"></i> Reply</button></div>
                </div>
                <div class="review-card">
                    <div class="review-header">
                        <div class="reviewer-info"><img src="https://images.unsplash.com/photo-1599566150163-29194dcaad36?w=100" alt="User"><div><h4>Mike Davis</h4><div class="review-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></div></div></div>
                        <span class="review-date">1 week ago</span>
                    </div>
                    <p class="review-text">Epic sequel that surpasses the original in many ways. The family dynamics add depth to the story. Highly recommended!</p>
                    <div class="review-actions"><button class="review-btn"><i class="far fa-thumbs-up"></i> Helpful (89)</button><button class="review-btn"><i class="far fa-comment"></i> Reply</button></div>
                </div>
            </div>
        </div>
    </section>



<?php include "includes/footer.php"; ?>
<script src="js/main.js"></script>
<script src="js/movie-details.js"></script>
</body>
</html>
