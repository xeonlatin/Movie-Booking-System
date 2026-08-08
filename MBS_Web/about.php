<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - CineMax</title>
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

    <!-- ── Hero Header ── -->
    <section class="about-hero">
        <div class="about-hero-bg">
            <img src="https://images.unsplash.com/photo-1489599849927-2ee91cede3ba?w=1920" alt="" aria-hidden="true">
            <div class="about-hero-overlay"></div>
        </div>
        <div class="container">
            <div class="about-hero-content">
                <div class="about-eyebrow">
                    <i class="fas fa-film"></i>
                    <span>Our Story</span>
                </div>
                <h1>Bringing Cinema<br><span class="text-gradient-red">Closer to You</span></h1>
                <p>CineMax was born from a simple belief: watching movies should be as magical as the films themselves. We've spent years perfecting that experience.</p>
                <div class="about-hero-cta">
                    <a href="movies.php" class="btn-primary"><i class="fas fa-film"></i> Browse Movies</a>
                    <a href="contact.php" class="btn-outline-white"><i class="fas fa-envelope"></i> Get in Touch</a>
                </div>
            </div>
        </div>
        <div class="about-hero-scroll">
            <i class="fas fa-chevron-down"></i>
        </div>
    </section>

    <!-- ── Intro / Story ── -->
    <section class="about-story">
        <div class="container">
            <div class="about-intro-grid">
                <div class="about-intro-visual">
                    <div class="intro-img-stack">
                        <img class="intro-img-main" src="https://images.unsplash.com/photo-1478720568477-152d9b164e26?w=700" alt="Cinema">
                        <img class="intro-img-accent" src="https://images.unsplash.com/photo-1440404653325-ab127d49abc1?w=400" alt="Popcorn">
                        <div class="intro-badge-float">
                            <i class="fas fa-award"></i>
                            <div>
                                <strong>#1 Booking App</strong>
                                <span>2023 & 2024</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="about-intro-text">
                    <div class="section-label"><span>Who We Are</span></div>
                    <h2>More Than Just<br>a Booking Platform</h2>
                    <p class="lead-text">Founded in 2020, CineMax has redefined how millions of people discover and experience cinema.</p>
                    <p>We started with a single screen and one obsession — removing every friction between you and the perfect movie night. Today, we partner with 500+ theatres across 100+ cities, bringing you blockbusters, indie gems, and everything in between.</p>
                    <p>Every design decision, every feature, every line of code is built around one question: <em>Does this make going to the movies more joyful?</em></p>
                    <div class="about-highlights">
                        <div class="highlight-item">
                            <i class="fas fa-rocket"></i>
                            <div>
                                <strong>Founded 2020</strong>
                                <span>Born during the streaming era, built for the big screen</span>
                            </div>
                        </div>
                        <div class="highlight-item">
                            <i class="fas fa-globe"></i>
                            <div>
                                <strong>Growing Fast</strong>
                                <span>New cities, new theatres added every month</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── Stats ── -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                    <div class="stat-number" data-target="5">0</div>
                    <div class="stat-suffix">M+</div>
                    <p>Happy Customers</p>
                    <div class="stat-bar"><div class="stat-bar-fill" style="width:85%"></div></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-building"></i></div>
                    <div class="stat-number" data-target="500">0</div>
                    <div class="stat-suffix">+</div>
                    <p>Partner Theatres</p>
                    <div class="stat-bar"><div class="stat-bar-fill" style="width:70%"></div></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-city"></i></div>
                    <div class="stat-number" data-target="100">0</div>
                    <div class="stat-suffix">+</div>
                    <p>Cities Covered</p>
                    <div class="stat-bar"><div class="stat-bar-fill" style="width:60%"></div></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fas fa-ticket-alt"></i></div>
                    <div class="stat-number" data-target="10">0</div>
                    <div class="stat-suffix">M+</div>
                    <p>Tickets Booked</p>
                    <div class="stat-bar"><div class="stat-bar-fill" style="width:92%"></div></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── Mission / Vision / Values ── -->
    <section class="mission-section">
        <div class="container">
            <div class="about-section-header">
                <div class="section-label"><span>What Drives Us</span></div>
                <h2>Our Core Beliefs</h2>
            </div>
            <div class="mission-grid">
                <div class="mission-card">
                    <div class="mission-card-top">
                        <div class="mission-icon"><i class="fas fa-bullseye"></i></div>
                        <div class="mission-num">01</div>
                    </div>
                    <h3>Our Mission</h3>
                    <p>To provide the most convenient, reliable, and enjoyable movie booking experience — making cinema accessible to everyone, everywhere.</p>
                    <div class="mission-card-footer">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <div class="mission-card mission-card--accent">
                    <div class="mission-card-top">
                        <div class="mission-icon"><i class="fas fa-eye"></i></div>
                        <div class="mission-num">02</div>
                    </div>
                    <h3>Our Vision</h3>
                    <p>To become the world's leading movie booking platform, connecting millions of movie lovers with unforgettable cinematic experiences.</p>
                    <div class="mission-card-footer">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
                <div class="mission-card">
                    <div class="mission-card-top">
                        <div class="mission-icon"><i class="fas fa-heart"></i></div>
                        <div class="mission-num">03</div>
                    </div>
                    <h3>Our Values</h3>
                    <p>Customer-first thinking, relentless innovation, unwavering integrity, and a deep passion for cinema drive every decision we make.</p>
                    <div class="mission-card-footer">
                        <i class="fas fa-arrow-right"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── Why CineMax ── -->
    <section class="about-features-section">
        <div class="container">
            <div class="features-intro">
                <div class="about-section-header">
                    <div class="section-label"><span>Why We're Different</span></div>
                    <h2>Everything You Need,<br>Nothing You Don't</h2>
                </div>
            </div>
            <div class="features-bento">
                <div class="bento-card bento-card--wide">
                    <div class="bento-icon"><i class="fas fa-bolt"></i></div>
                    <h3>Instant Booking</h3>
                    <p>From browse to confirmed ticket in under 60 seconds. No logins required to browse — sign up only when you're ready.</p>
                    <div class="bento-visual">
                        <div class="speed-bar"><div class="speed-fill"></div></div>
                        <span>Average booking: 48 sec</span>
                    </div>
                </div>
                <div class="bento-card">
                    <div class="bento-icon"><i class="fas fa-couch"></i></div>
                    <h3>Smart Seat Selection</h3>
                    <p>Interactive 3D seat maps with real-time availability.</p>
                </div>
                <div class="bento-card">
                    <div class="bento-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>100% Secure Payments</h3>
                    <p>Bank-grade encryption on every transaction.</p>
                </div>
                <div class="bento-card">
                    <div class="bento-icon"><i class="fas fa-mobile-alt"></i></div>
                    <h3>Mobile E-Tickets</h3>
                    <p>Digital tickets delivered instantly to your device.</p>
                </div>
                <div class="bento-card">
                    <div class="bento-icon"><i class="fas fa-undo"></i></div>
                    <h3>Easy Cancellation</h3>
                    <p>Hassle-free cancellation and instant refunds.</p>
                </div>
                <div class="bento-card bento-card--dark">
                    <div class="bento-icon"><i class="fas fa-headset"></i></div>
                    <h3>24/7 Support</h3>
                    <p>Real humans, always on call, ready to help when it matters most.</p>
                    <a href="contact.php" class="bento-cta">Contact Us <i class="fas fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </section>

    <!-- ── Timeline / Journey ── -->
    <section class="journey-section">
        <div class="container">
            <div class="about-section-header">
                <div class="section-label"><span>Our Journey</span></div>
                <h2>From Idea to Industry Leader</h2>
            </div>
            <div class="journey-timeline">
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-year">2020</div>
                    <div class="timeline-card">
                        <h4>The Beginning</h4>
                        <p>CineMax launches with 10 partner theatres in New York. First 1,000 tickets sold in week one.</p>
                    </div>
                </div>
                <div class="timeline-item timeline-item--right">
                    <div class="timeline-dot"></div>
                    <div class="timeline-year">2021</div>
                    <div class="timeline-card">
                        <h4>Rapid Expansion</h4>
                        <p>We expanded to 25 cities and crossed 100,000 happy customers. Launched our mobile app.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-year">2022</div>
                    <div class="timeline-card">
                        <h4>Going National</h4>
                        <p>Reached 200+ theatre partnerships and introduced our loyalty rewards programme.</p>
                    </div>
                </div>
                <div class="timeline-item timeline-item--right">
                    <div class="timeline-dot"></div>
                    <div class="timeline-year">2023</div>
                    <div class="timeline-card">
                        <h4>Industry Recognition</h4>
                        <p>Voted #1 Movie Booking App. Crossed 1M registered users and 5M tickets booked.</p>
                    </div>
                </div>
                <div class="timeline-item">
                    <div class="timeline-dot timeline-dot--active"></div>
                    <div class="timeline-year timeline-year--active">2024</div>
                    <div class="timeline-card timeline-card--active">
                        <h4>Today & Beyond</h4>
                        <p>500+ theatres, 100+ cities, 5M+ customers. And we're just getting started.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ── Team ── -->
    <section 
    <!-- ── CTA Banner ── -->
    <section class="about-cta-banner">
        <div class="container">
            <div class="cta-banner-inner">
                <div class="cta-banner-text">
                    <h2>Ready for Your Next Movie Night?</h2>
                    <p>Join 5 million+ moviegoers who trust CineMax for a seamless booking experience.</p>
                </div>
                <div class="cta-banner-actions">
                    <a href="movies.php" class="btn-primary"><i class="fas fa-film"></i> Browse Movies</a>
                    <a href="signup.php" class="btn-outline-white"><i class="fas fa-user-plus"></i> Sign Up Free</a>
                </div>
            </div>
        </div>
    </section>

<?php include "includes/footer.php" ?>
<script src="js/main.js"></script>
<script>
// Animate stat numbers on scroll
const statNums = document.querySelectorAll('.stat-number');
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            const el     = entry.target;
            const target = +el.dataset.target;
            const dur    = 1800;
            const step   = target / (dur / 16);
            let cur      = 0;
            const tick   = () => {
                cur += step;
                if (cur < target) { el.textContent = Math.floor(cur); requestAnimationFrame(tick); }
                else { el.textContent = target; }
            };
            tick();
            observer.unobserve(el);
        }
    });
}, { threshold: 0.5 });
statNums.forEach(n => observer.observe(n));

// FAQ accordion (reuse for any faq-question on page)
document.querySelectorAll('.faq-question').forEach(btn => {
    btn.addEventListener('click', () => {
        const item = btn.closest('.faq-item');
        item.classList.toggle('open');
    });
});
</script>
</body>
</html>
