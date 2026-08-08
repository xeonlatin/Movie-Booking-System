<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CineMax - Premium Movie Booking</title>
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


    <!-- Hero Section -->
<section class="hero">
    <div class="hero-slide active" style="background: linear-gradient(to right, rgba(0,0,0,0.9) 0%, rgba(0,0,0,0.3) 100%), url('Pictures/home.jfif') center/cover;">
        <div class="hero-content">
            <span class="hero-badge">Welcome to CineMax</span>
            <h1 class="hero-title">Your Ultimate Movie Booking Experience</h1>
            <div class="hero-meta">
                <span><i class="fas fa-film"></i> 50+ Movies</span>
                <span><i class="fas fa-building"></i> 3 Theatres</span>
                <span><i class="fas fa-couch"></i> Premium Seats</span>
                <span><i class="fas fa-ticket-alt"></i> Instant Booking</span>
            </div>
            <p class="hero-description">Book tickets for the latest blockbusters, watch trailers, and enjoy a seamless cinema experience — all in one place.</p>
            <div class="hero-buttons">
                <a href="movies.php" style="text-decoration: none;" class="btn-primary">
                    <i class="fas fa-film"></i> Browse Movies
                </a>
                <a href="kids.php" style="text-decoration: none;" class="btn-secondary">
                    <i class="fas fa-child"></i> Kids Section
                </a>
            </div>
        </div>
    </div>
</section>

    <!-- Now Showing Section -->
    <section class="movie-section">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-fire"></i> Now Showing</h2>
                <a href="movies.php" class="view-all">View All <i class="fas fa-arrow-right"></i></a>
            </div>

            <div class="movie-grid">

                <!-- Avatar (no trailer link provided, goes to movie-details only) -->
                <div class="movie-card">
                    <div class="movie-poster">
                        <img src="Pictures/avatar.jfif" alt="Movie">
                        <div class="movie-overlay">
                            <a href="movie-details.php?movie=Avatar%3A+The+Way+of+Water&image=Pictures/avatar.jfif" class="btn-play"><i class="fas fa-play"></i></a>
                            <button class="btn-favorite" data-title="Avatar: The Way of Water" data-image="Pictures/avatar.jfif"><i class="far fa-heart"></i></button>
                        </div>
                        <div class="movie-rating">
                            <i class="fas fa-star"></i> 8.5
                        </div>
                    </div>
                    <div class="movie-info">
                        <h3>Avatar: The Way of Water</h3>
                        <div class="movie-meta">
                            <span>2023</span>
                            <span>•</span>
                            <span>Sci-Fi</span>
                        </div>
                        <a href="movie-details.php?movie=Avatar%3A+The+Way+of+Water&image=Pictures/avatar.jfif" class="btn-book">Book Tickets</a>
                    </div>
                </div>

                <!-- Top Gun -->
                <div class="movie-card">
                    <div class="movie-poster">
                        <img src="Pictures/topgun.jfif" alt="Top Gun">
                        <div class="movie-overlay">
                            <a href="trailer.php?movie=Top+Gun%3A+Maverick&trailer=qSqVVswa420&image=Pictures/topgun.jfif" class="btn-play"><i class="fas fa-play"></i></a>
                            <button class="btn-favorite" data-title="Top Gun: Maverick" data-image="Pictures/topgun.jfif"><i class="far fa-heart"></i></button>
                        </div>
                        <div class="movie-rating">
                            <i class="fas fa-star"></i> 8.9
                        </div>
                    </div>
                    <div class="movie-info">
                        <h3>Top Gun: Maverick</h3>
                        <div class="movie-meta">
                            <span>2023</span>
                            <span>•</span>
                            <span>Action</span>
                        </div>
                        <a href="movie-details.php?movie=Top+Gun%3A+Maverick&image=Pictures/topgun.jfif&trailer=qSqVVswa420" class="btn-book">Book Tickets</a>
                    </div>
                </div>

                <!-- The Batman -->
                <div class="movie-card">
                    <div class="movie-poster">
                        <img src="Pictures/batman.jfif" alt="Movie">
                        <div class="movie-overlay">
                            <a href="trailer.php?movie=The+Batman&trailer=mqqft2x_Aa4&image=Pictures/batman.jfif" class="btn-play"><i class="fas fa-play"></i></a>
                            <button class="btn-favorite" data-title="The Batman" data-image="Pictures/batman.jfif"><i class="far fa-heart"></i></button>
                        </div>
                        <div class="movie-rating">
                            <i class="fas fa-star"></i> 8.2
                        </div>
                    </div>
                    <div class="movie-info">
                        <h3>The Batman</h3>
                        <div class="movie-meta">
                            <span>2023</span>
                            <span>•</span>
                            <span>Action</span>
                        </div>
                        <a href="movie-details.php?movie=The+Batman&image=Pictures/batman.jfif&trailer=mqqft2x_Aa4" class="btn-book">Book Tickets</a>
                    </div>
                </div>

                <!-- Dune -->
                <div class="movie-card">
                    <div class="movie-poster">
                        <img src="Pictures/dune.jfif" alt="Movie">
                        <div class="movie-overlay">
                            <a href="trailer.php?movie=Dune%3A+Part+Two&trailer=Way9Dexny3w&image=Pictures/dune.jfif" class="btn-play"><i class="fas fa-play"></i></a>
                            <button class="btn-favorite" data-title="Dune: Part Two" data-image="Pictures/dune.jfif"><i class="far fa-heart"></i></button>
                        </div>
                        <div class="movie-rating">
                            <i class="fas fa-star"></i> 7.8
                        </div>
                    </div>
                    <div class="movie-info">
                        <h3>Dune: Part Two</h3>
                        <div class="movie-meta">
                            <span>2024</span>
                            <span>•</span>
                            <span>Sci-Fi</span>
                        </div>
                        <a href="movie-details.php?movie=Dune%3A+Part+Two&image=Pictures/dune.jfif&trailer=Way9Dexny3w" class="btn-book">Book Tickets</a>
                    </div>
                </div>

            </div>
            <div class="movie-grid">

                <!-- The Conjuring -->
                <div class="movie-card">
                    <div class="movie-poster">
                        <img src="Pictures/conjuring.jfif" alt="Movie">
                        <div class="movie-overlay">
                            <a href="trailer.php?movie=The+Conjuring&trailer=bMgfsdYoEEo&image=Pictures/conjuring.jfif" class="btn-play"><i class="fas fa-play"></i></a>
                            <button class="btn-favorite" data-title="The Conjuring" data-image="Pictures/conjuring.jfif"><i class="far fa-heart"></i></button>
                        </div>
                        <div class="movie-rating">
                            <i class="fas fa-star"></i> 8.5
                        </div>
                    </div>
                    <div class="movie-info">
                        <h3>The Conjuring</h3>
                        <div class="movie-meta">
                            <span>2013</span>
                            <span>•</span>
                            <span>Horror</span>
                        </div>
                        <a href="movie-details.php?movie=The+Conjuring&image=Pictures/conjuring.jfif&trailer=bMgfsdYoEEo" class="btn-book">Book Tickets</a>
                    </div>
                </div>

                <!-- Barbie -->
                <div class="movie-card">
                    <div class="movie-poster">
                        <img src="Pictures/barbie.jfif" alt="Movie">
                        <div class="movie-overlay">
                            <a href="trailer.php?movie=Barbie&trailer=pBk4NYhWNMM&image=Pictures/barbie.jfif" class="btn-play"><i class="fas fa-play"></i></a>
                            <button class="btn-favorite" data-title="Barbie" data-image="Pictures/barbie.jfif"><i class="far fa-heart"></i></button>
                        </div>
                        <div class="movie-rating">
                            <i class="fas fa-star"></i> 8.9
                        </div>
                    </div>
                    <div class="movie-info">
                        <h3>barbie</h3>
                        <div class="movie-meta">
                            <span>2023</span>
                            <span>•</span>
                            <span>Fantasy</span>
                        </div>
                        <a href="movie-details.php?movie=barbie&image=Pictures/barbie.jfif&trailer=pBk4NYhWNMM" class="btn-book">Book Tickets</a>
                    </div>
                </div>

                <!-- Oppenheimer -->
                <div class="movie-card">
                    <div class="movie-poster">
                        <img src="Pictures/oppenhimer.jfif" alt="Movie">
                        <div class="movie-overlay">
                            <a href="trailer.php?movie=Oppenheimer&trailer=uYPbbksJxIg&image=Pictures/oppenhimer.jfif" class="btn-play"><i class="fas fa-play"></i></a>
                            <button class="btn-favorite" data-title="Oppenheimer" data-image="Pictures/oppenhimer.jfif"><i class="far fa-heart"></i></button>
                        </div>
                        <div class="movie-rating">
                            <i class="fas fa-star"></i> 8.2
                        </div>
                    </div>
                    <div class="movie-info">
                        <h3>oppenhimer</h3>
                        <div class="movie-meta">
                            <span>2023</span>
                            <span>•</span>
                            <span>Drama</span>
                        </div>
                        <a href="movie-details.php?movie=oppenhimer&image=Pictures/oppenhimer.jfif&trailer=uYPbbksJxIg" class="btn-book">Book Tickets</a>
                    </div>
                </div>

                <!-- Spider-Man -->
                <div class="movie-card">
                    <div class="movie-poster">
                        <img src="Pictures/spidey.jfif" alt="Movie">
                        <div class="movie-overlay">
                            <a href="trailer.php?movie=Spider-Man%3A+Across+the+Spider-Verse&trailer=cqGjhVJWtEg&image=Pictures/spidey.jfif" class="btn-play"><i class="fas fa-play"></i></a>
                            <button class="btn-favorite" data-title="Spider-Man: Across the Spider-Verse" data-image="Pictures/spidey.jfif"><i class="far fa-heart"></i></button>
                        </div>
                        <div class="movie-rating">
                            <i class="fas fa-star"></i> 7.8
                        </div>
                    </div>
                    <div class="movie-info">
                        <h3>Spider-Man: Across the Spider-Verse</h3>
                        <div class="movie-meta">
                            <span>2023</span>
                            <span>•</span>
                            <span>Animation</span>
                        </div>
                        <a href="movie-details.php?movie=Spider-Man%3A+Across+the+Spider-Verse&image=Pictures/spidey.jfif&trailer=cqGjhVJWtEg" class="btn-book">Book Tickets</a>
                    </div>
                </div>

            </div>
            <div class="movie-grid">

                <!-- Guardians -->
                <div class="movie-card">
                    <div class="movie-poster">
                        <img src="Pictures/guardians.jfif" alt="Movie">
                        <div class="movie-overlay">
                            <a href="trailer.php?movie=Guardians+of+the+Galaxy+Vol.+3&trailer=u3V5KDHRQvk&image=Pictures/guardians.jfif" class="btn-play"><i class="fas fa-play"></i></a>
                            <button class="btn-favorite" data-title="Guardians of the Galaxy Vol. 3" data-image="Pictures/guardians.jfif"><i class="far fa-heart"></i></button>
                        </div>
                        <div class="movie-rating">
                            <i class="fas fa-star"></i> 8.5
                        </div>
                    </div>
                    <div class="movie-info">
                        <h3>Guardians of the Galaxy Vol. 3</h3>
                        <div class="movie-meta">
                            <span>2023</span>
                            <span>•</span>
                            <span>Sci-Fi</span>
                        </div>
                        <a href="movie-details.php?movie=Guardians+of+the+Galaxy+Vol.+3&image=Pictures/guardians.jfif&trailer=u3V5KDHRQvk" class="btn-book">Book Tickets</a>
                    </div>
                </div>

                <!-- The Flash -->
                <div class="movie-card">
                    <div class="movie-poster">
                        <img src="Pictures/flash.jfif" alt="Movie">
                        <div class="movie-overlay">
                            <a href="trailer.php?movie=The+Flash&trailer=hebWYacbdvc&image=Pictures/flash.jfif" class="btn-play"><i class="fas fa-play"></i></a>
                            <button class="btn-favorite" data-title="The Flash" data-image="Pictures/flash.jfif"><i class="far fa-heart"></i></button>
                        </div>
                        <div class="movie-rating">
                            <i class="fas fa-star"></i> 8.9
                        </div>
                    </div>
                    <div class="movie-info">
                        <h3>the Flash</h3>
                        <div class="movie-meta">
                            <span>2023</span>
                            <span>•</span>
                            <span>Action</span>
                        </div>
                        <a href="movie-details.php?movie=the+Flash&image=Pictures/flash.jfif&trailer=hebWYacbdvc" class="btn-book">Book Tickets</a>
                    </div>
                </div>

                <!-- Mission Impossible -->
                <div class="movie-card">
                    <div class="movie-poster">
                        <img src="Pictures/mission.jfif" alt="Movie">
                        <div class="movie-overlay">
                            <a href="trailer.php?movie=Mission%3A+Impossible+8&trailer=fsQgc9pCyDU&image=Pictures/mission.jfif" class="btn-play"><i class="fas fa-play"></i></a>
                            <button class="btn-favorite" data-title="Mission: Impossible 8" data-image="Pictures/mission.jfif"><i class="far fa-heart"></i></button>
                        </div>
                        <div class="movie-rating">
                            <i class="fas fa-star"></i> 8.2
                        </div>
                    </div>
                    <div class="movie-info">
                        <h3>Mission: Impossible 8</h3>
                        <div class="movie-meta">
                            <span>2023</span>
                            <span>•</span>
                            <span>Action</span>
                        </div>
                        <a href="movie-details.php?movie=Mission%3A+Impossible+8&image=Pictures/mission.jfif&trailer=fsQgc9pCyDU" class="btn-book">Book Tickets</a>
                    </div>
                </div>

                <!-- Blade Runner -->
                <div class="movie-card">
                    <div class="movie-poster">
                        <img src="Pictures/blade.webp" alt="Movie">
                        <div class="movie-overlay">
                            <a href="trailer.php?movie=Blade+Runner+2049&trailer=gCcx85zbxz4&image=Pictures/blade.webp" class="btn-play"><i class="fas fa-play"></i></a>
                            <button class="btn-favorite" data-title="Blade Runner 2049" data-image="Pictures/blade.webp"><i class="far fa-heart"></i></button>
                        </div>
                        <div class="movie-rating">
                            <i class="fas fa-star"></i> 7.8
                        </div>
                    </div>
                    <div class="movie-info">
                        <h3>Blade Runner 2049</h3>
                        <div class="movie-meta">
                            <span>2024</span>
                            <span>•</span>
                            <span>Sci-Fi</span>
                        </div>
                        <a href="movie-details.php?movie=Blade+Runner+2049&image=Pictures/blade.webp&trailer=gCcx85zbxz4" class="btn-book">Book Tickets</a>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <!-- Coming Soon Section -->
    <section class="movie-section coming-soon">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-calendar-alt"></i> Coming Soon</h2>
                <a href="movies.php?filter=coming-soon" class="view-all">View All <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="movie-slider">
                <div class="movie-card-horizontal">
                    <div class="movie-poster-horizontal">
                        <img src="Pictures/ts5.jfif" alt="Movie">
                        <div class="coming-badge">Coming March 2024</div>
                    </div>
                    <div class="movie-info-horizontal">
                        <h3>Toy Story 5,</h3>
                        <div class="movie-meta">
                            <span>2024</span><span>•</span><span>Action, Sci-Fi</span><span>•</span><span>2h 30m</span>
                        </div>
                        <p>Buzz, Woody, Jessie and the rest of the gang's jobs get exponentially harder when they go head-to-head with a new threat to playtime.</p>
                        <button class="btn-notify"><i class="fas fa-bell"></i> Notify Me</button>
                    </div>
                </div>
                <div class="movie-card-horizontal">
                    <div class="movie-poster-horizontal">
                        <img src="Pictures/grogu.jfif" alt="Movie">
                        <div class="coming-badge">Coming April 2024</div>
                    </div>
                    <div class="movie-info-horizontal">
                        <h3>The Mandalorian and Grogu</h3>
                        <div class="movie-meta">
                            <span>2024</span><span>•</span><span>Action, Adventure</span><span>•</span><span>2h 24m</span>
                        </div>
                        <p>The film follows Din Djarin and his apprentice Grogu on a new adventure in a post-Empire galaxy, with the New Republic enlisting their help to protect the galaxy</p>
                        <button class="btn-notify"><i class="fas fa-bell"></i> Notify Me</button>
                    </div>
                </div>
                <div class="movie-card-horizontal">
                    <div class="movie-poster-horizontal">
                        <img src="Pictures/bndspidey.jfif" alt="Movie">
                        <div class="coming-badge">Coming April 2024</div>
                    </div>
                    <div class="movie-info-horizontal">
                        <h3>Spider-Man: Brand New Day</h3>
                        <div class="movie-meta">
                            <span>2024</span><span>•</span><span>Action, Adventure</span><span>•</span><span>2h 24m</span>
                        </div>
                        <p>Spider-Man: Brand New Day is an upcoming American superhero film based on the Marvel Comics character Spider-Man</p>
                        <button class="btn-notify"><i class="fas fa-bell"></i> Notify Me</button>
                    </div>
                </div>
                <div class="movie-card-horizontal">
                    <div class="movie-poster-horizontal">
                        <img src="Pictures/spgirl.jfif" alt="Movie">
                        <div class="coming-badge">Coming April 2024</div>
                    </div>
                    <div class="movie-info-horizontal">
                        <h3>Supergirl</h3>
                        <div class="movie-meta">
                            <span>2024</span><span>•</span><span>Action, Adventure</span><span>•</span><span>2h 24m</span>
                        </div>
                        <p>Based on the Supergirl: Woman of Tomorrow comic miniseries, the film follows a "hardcore," more cynical version of Kara Zor-El who travels across the galaxy with Krypto the Superdog on a quest for vengeance.</p>
                        <button class="btn-notify"><i class="fas fa-bell"></i> Notify Me</button>
                    </div>
                </div>
                <div class="movie-card-horizontal">
                    <div class="movie-poster-horizontal">
                        <img src="Pictures/hunger.jfif" alt="Movie">
                        <div class="coming-badge">Coming April 2024</div>
                    </div>
                    <div class="movie-info-horizontal">
                        <h3>The Hunger Games: Sunrise on the Reaping</h3>
                        <div class="movie-meta">
                            <span>2024</span><span>•</span><span>Action, Adventure</span><span>•</span><span>2h 24m</span>
                        </div>
                        <p>The Hunger Games: Sunrise on the Reaping is an upcoming American dystopian action film directed by Francis Lawrence from a screenplay by Billy Ray..</p>
                        <button class="btn-notify"><i class="fas fa-bell"></i> Notify Me</button>
                    </div>
                </div>
                <div class="movie-card-horizontal">
                    <div class="movie-poster-horizontal">
                        <img src="Pictures/zilla.webp" alt="Movie">
                        <div class="coming-badge">Coming April 2024</div>
                    </div>
                    <div class="movie-info-horizontal">
                        <h3>Godzilla Minus Zero</h3>
                        <div class="movie-meta">
                            <span>2024</span><span>•</span><span>Action, Adventure</span><span>•</span><span>2h 24m</span>
                        </div>
                        <p>Godzilla Minus Zero is an upcoming Japanese kaiju film written, directed, and with visual effects supervised by Takashi Yamazaki. A sequel to Godzilla Minus One, it is the 39th film in the Godzilla franchise.</p>
                        <button class="btn-notify"><i class="fas fa-bell"></i> Notify Me</button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="categories-section">
        <div class="container">
            <div class="section-header">
                <h2><i class="fas fa-th"></i> Browse by Genre</h2>
            </div>
            <div class="category-grid">
                <a href="movies.php?genre=action" class="category-card"><i class="fas fa-meteor"></i><h3>Action</h3></a>
                <a href="movies.php?genre=comedy" class="category-card"><i class="fas fa-laugh"></i><h3>Comedy</h3></a>
                <a href="movies.php?genre=drama" class="category-card"><i class="fas fa-theater-masks"></i><h3>Drama</h3></a>
                <a href="movies.php?genre=horror" class="category-card"><i class="fas fa-ghost"></i><h3>Horror</h3></a>
                <a href="movies.php?genre=scifi" class="category-card"><i class="fas fa-robot"></i><h3>Sci-Fi</h3></a>
                <a href="movies.php?genre=romance" class="category-card"><i class="fas fa-heart"></i><h3>Romance</h3></a>
                <a href="movies.php?genre=thriller" class="category-card"><i class="fas fa-user-secret"></i><h3>Thriller</h3></a>
                <a href="movies.php?genre=animation" class="category-card"><i class="fas fa-dragon"></i><h3>Animation</h3></a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container">
            <div class="section-header centered">
                <h2>Why Choose CineMax?</h2>
                <p>Experience the best movie booking platform</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                    <h3>Instant Booking</h3>
                    <p>Book your tickets instantly with just a few clicks</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-couch"></i></div>
                    <h3>Select Your Seat</h3>
                    <p>Choose your preferred seats with our interactive seat map</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>Secure Payment</h3>
                    <p>100% secure payment gateway for safe transactions</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-mobile-alt"></i></div>
                    <h3>Mobile Tickets</h3>
                    <p>Get instant e-tickets on your mobile device</p>
                </div>
            </div>
        </div>
    </section>

    <?php include "includes/footer.php" ?>

    <script src="js/main.js"></script>
    <script src="js/notifications.js"></script>

</body>
</html>
