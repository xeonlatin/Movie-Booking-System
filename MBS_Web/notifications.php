<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notifications - CineMax</title>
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
            <h1>My Notifications</h1>
            <p>Movies you're waiting for</p>
        </div>
    </section>

    <!-- Notifications Section -->
    <section class="movies-listing">
        <div class="container">
            <div class="listing-header">
                <h2><i class="fas fa-bell"></i> Watchlist <span class="count" id="notificationCount">(0 movies)</span></h2>
                <button id="clearAllBtn" class="btn-secondary" style="display: none;">
                    <i class="fas fa-trash-alt"></i> Clear All
                </button>
            </div>

            <div class="movie-grid" id="notificationsGrid">
                <!-- Notifications will be populated here by JavaScript -->
            </div>

            <!-- Empty State -->
            <div id="emptyState" style="display: none; text-align: center; padding: 60px 20px;">
                <div style="font-size: 64px; margin-bottom: 20px; color: #666;">
                    <i class="fas fa-bell-slash"></i>
                </div>
                <h3 style="font-size: 24px; margin-bottom: 10px; color: #fff;">No Notifications Yet</h3>
                <p style="color: #999; margin-bottom: 30px;">You haven't added any movies to your watchlist. Click "Notify Me" on coming soon movies to get notified when they release!</p>
                <a href="movies.php" class="btn-primary">
                    <i class="fas fa-film"></i> Browse Movies
                </a>
            </div>
        </div>
    </section>

<?php
include "includes/footer.php";
?>

    <style>
        #notificationsGrid .movie-card {
            animation: fadeIn 0.3s ease-in;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .remove-notification {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 35px;
            height: 35px;
            background: rgba(255, 66, 66, 0.9);
            border: none;
            border-radius: 50%;
            color: white;
            font-size: 18px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 10;
            transition: background 0.3s ease;
        }

        .remove-notification:hover {
            background: rgba(255, 66, 66, 1);
        }

        .notify-badge {
            display: inline-block;
            background: #ff6b6b;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 10px;
        }
    </style>

    <script src="js/notifications.js"></script>
</body>
</html>
