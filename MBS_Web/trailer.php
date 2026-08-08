<?php require_once "includes/auth_guard.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php
    $movieName    = isset($_GET['movie'])   ? urldecode($_GET['movie'])   : 'Movie';
    $movieImage   = isset($_GET['image'])   ? urldecode($_GET['image'])   : '';
    $trailerVideo = isset($_GET['trailer']) ? preg_replace('/[^a-zA-Z0-9_\-]/', '', $_GET['trailer']) : '';

    $movieName  = htmlspecialchars($movieName,  ENT_QUOTES, 'UTF-8');
    $movieImage = htmlspecialchars($movieImage, ENT_QUOTES, 'UTF-8');
    ?>
    <title><?php echo $movieName; ?> - Official Trailer | CineMax</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/pages.css">
    <link rel="stylesheet" href="css/additional.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .trailer-hero {
            background: #0a0a0a;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: flex-start;
            padding: 100px 20px 60px;
        }
        .trailer-container {
            width: 100%;
            max-width: 960px;
            margin: 0 auto;
        }
        .trailer-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #888;
            font-size: 0.9rem;
            margin-bottom: 30px;
        }
        .trailer-breadcrumb a {
            color: #aaa;
            text-decoration: none;
            transition: color 0.2s;
        }
        .trailer-breadcrumb a:hover { color: #e50914; }
        .trailer-breadcrumb i { font-size: 0.75rem; }
        .trailer-movie-info {
            display: flex;
            align-items: center;
            gap: 20px;
            margin-bottom: 24px;
        }
        .trailer-movie-thumb {
            width: 64px;
            height: 90px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid #222;
            flex-shrink: 0;
        }
        .trailer-movie-text h1 {
            font-size: 1.8rem;
            font-weight: 800;
            color: #fff;
            margin: 0 0 6px;
            line-height: 1.2;
        }
        .trailer-movie-text .trailer-label {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: #e50914;
            color: #fff;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 4px 12px;
            border-radius: 4px;
        }
        .video-wrapper {
            position: relative;
            width: 100%;
            padding-top: 56.25%;
            background: #000;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 30px 80px rgba(0,0,0,0.8), 0 0 0 1px rgba(255,255,255,0.06);
        }
        .video-wrapper iframe {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            border: none;
        }
        .no-trailer {
            position: absolute;
            inset: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #555;
            gap: 16px;
        }
        .no-trailer i { font-size: 3rem; }
        .trailer-actions {
            display: flex;
            gap: 16px;
            margin-top: 28px;
            flex-wrap: wrap;
        }
        .trailer-actions .btn-primary,
        .trailer-actions .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 8px;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
            text-decoration: none;
            border: none;
        }
        .trailer-actions .btn-primary { background: #e50914; color: #fff; }
        .trailer-actions .btn-primary:hover { background: #c40811; transform: translateY(-2px); }
        .trailer-actions .btn-secondary { background: rgba(255,255,255,0.08); color: #fff; border: 1px solid rgba(255,255,255,0.15); }
        .trailer-actions .btn-secondary:hover { background: rgba(255,255,255,0.14); transform: translateY(-2px); }
        .quality-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            color: #888;
            font-size: 0.8rem;
            margin-top: 14px;
        }
        .quality-badge i { color: #e50914; }
    </style>
</head>
<body>
<?php include "includes/header.php"; ?>

<section class="trailer-hero">
    <div class="trailer-container">

        <!-- Breadcrumb -->
        <nav class="trailer-breadcrumb">
            <a href="index.php"><i class="fas fa-home"></i> Home</a>
            <i class="fas fa-chevron-right"></i>
            <a href="movies.php">Movies</a>
            <i class="fas fa-chevron-right"></i>
            <?php if (!empty($movieName)): ?>
                <a href="movie-details.php?movie=<?php echo urlencode($movieName); ?>&image=<?php echo urlencode($movieImage); ?><?php echo !empty($trailerVideo) ? '&trailer=' . htmlspecialchars($trailerVideo, ENT_QUOTES, 'UTF-8') : ''; ?>"><?php echo $movieName; ?></a>
                <i class="fas fa-chevron-right"></i>
            <?php endif; ?>
            <span>Trailer</span>
        </nav>

        <!-- Movie Info -->
        <div class="trailer-movie-info">
            <?php if (!empty($movieImage)): ?>
                <img src="<?php echo $movieImage; ?>" alt="<?php echo $movieName; ?>" class="trailer-movie-thumb">
            <?php endif; ?>
            <div class="trailer-movie-text">
                <h1><?php echo $movieName; ?></h1>
                <span class="trailer-label"><i class="fas fa-film"></i> Official Trailer</span>
            </div>
        </div>

        <!-- Video Player -->
        <div class="video-wrapper">
            <?php if (!empty($trailerVideo)): ?>
                <iframe
                    src="https://www.youtube.com/embed/<?php echo htmlspecialchars($trailerVideo, ENT_QUOTES, 'UTF-8'); ?>?autoplay=1&rel=0&modestbranding=1"
                    title="<?php echo $movieName; ?> - Official Trailer"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen>
                </iframe>
            <?php else: ?>
                <div class="no-trailer">
                    <i class="fas fa-video-slash"></i>
                    <p>Trailer not available for this movie.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Quality badge -->
        <div class="quality-badge">
            <i class="fas fa-circle"></i> HD &nbsp;·&nbsp;
            <i class="fab fa-youtube" style="color:#ff0000;"></i> YouTube
        </div>

        <!-- Action Buttons -->
        <div class="trailer-actions">
            <a href="movie-details.php?movie=<?php echo urlencode($movieName); ?>&image=<?php echo urlencode($movieImage); ?><?php echo !empty($trailerVideo) ? '&trailer=' . htmlspecialchars($trailerVideo, ENT_QUOTES, 'UTF-8') : ''; ?>" class="btn-primary">
                <i class="fas fa-ticket-alt"></i> Book Tickets
            </a>
            <a href="index.php" class="btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Home
            </a>
            <a href="movies.php" class="btn-secondary">
                <i class="fas fa-film"></i> Browse Movies
            </a>
        </div>

    </div>
</section>

<?php include "includes/footer.php"; ?>
<script src="js/main.js"></script>
</body>
</html>
