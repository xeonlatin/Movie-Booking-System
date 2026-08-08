<?php if (session_status() === PHP_SESSION_NONE) session_start(); ?>
<!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-logo">
                <i class="fas fa-film"></i>
                <span>CineMax</span>
            </div>
            <?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
            <ul class="nav-menu" id="navMenu">
                <li><a href="index.php" <?= $currentPage === 'index.php' ? 'class="active"' : '' ?>>Home</a></li>

                <!-- Dropdown: Movies -->
                <li class="nav-dropdown" id="moviesDropdown">
                    <a href="#" class="dropdown-toggle">
                        Movies <i class="fas fa-chevron-down dropdown-arrow"></i>
                    </a>
                    <ul class="dropdown-menu">
                        <li>
                            <a href="movies.php" <?= $currentPage === 'movies.php' ? 'class="active"' : '' ?>>
                                <i class="fas fa-film"></i> All Movies
                            </a>
                        </li>
                        <li>
                            <a href="kids.php" <?= $currentPage === 'kids.php' ? 'class="active"' : '' ?>>
                                <i class="fas fa-child"></i> Kids
                            </a>
                        </li>
                    </ul>
                </li>

                <li><a href="notifications.php" <?= $currentPage === 'notifications.php' ? 'class="active"' : '' ?>>
                    <i class="fas fa-bell"></i> Watchlist
                </a></li>
                <li><a href="about.php" <?= $currentPage === 'about.php' ? 'class="active"' : '' ?>>About</a></li>
                <li><a href="contact.php" <?= $currentPage === 'contact.php' ? 'class="active"' : '' ?>>Contact</a></li>

                <!-- Mobile auth buttons -->
                <!-- Mobile auth buttons -->
<li class="mobile-nav-auth">
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="profile.php" class="mobile-btn-login"><i class="fas fa-user"></i> Profile</a>
        <a href="logout.php" class="mobile-btn-signup">Logout</a>
    <?php else: ?>
        <a href="login.php" class="mobile-btn-login">Login</a>
        <a href="signup.php" class="mobile-btn-signup">Sign Up</a>
    <?php endif; ?>
</li>
            </ul>

<div class="nav-actions">
    <?php if (isset($_SESSION['user_id'])): ?>
        <a href="profile.php" class="btn-login" style="display:flex;align-items:center;gap:8px;">
    <?php if (!empty($_SESSION['user_avatar'])): ?>
        <img src="<?php echo htmlspecialchars($_SESSION['user_avatar']); ?>" 
             style="width:28px;height:28px;border-radius:50%;object-fit:cover;"
             onerror="this.style.display='none'">
    <?php else: ?>
        <i class="fas fa-user"></i>
    <?php endif; ?>
    <?php echo htmlspecialchars(explode(' ', $_SESSION['user_name'])[0]); ?>
</a>
        <a href="logout.php" class="btn-signup">Logout</a>
    <?php else: ?>
        <a href="login.php" class="btn-login">Login</a>
        <a href="signup.php" class="btn-signup">Sign Up</a>
    <?php endif; ?>
</div>

            <div class="hamburger" id="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- Nav script runs immediately after nav HTML — no DOMContentLoaded needed -->
    <script>
    (function () {
        var hamburger = document.getElementById('hamburger');
        var navMenu   = document.getElementById('navMenu');
        var moviesDropdown = document.getElementById('moviesDropdown');
        var dropdownToggle = moviesDropdown ? moviesDropdown.querySelector('.dropdown-toggle') : null;

        // Hamburger open/close
        if (hamburger && navMenu) {
            hamburger.addEventListener('click', function (e) {
                e.stopPropagation();
                var isOpen = navMenu.classList.toggle('active');
                hamburger.classList.toggle('active', isOpen);
            });
        }

        // Mobile dropdown toggle
        if (dropdownToggle && moviesDropdown) {
            dropdownToggle.addEventListener('click', function (e) {
                if (window.innerWidth > 768) return;
                e.preventDefault();
                e.stopPropagation();
                moviesDropdown.classList.toggle('active');
            });
        }

        // Close menu when tapping a regular nav link on mobile
        if (navMenu) {
            var links = navMenu.querySelectorAll('a:not(.dropdown-toggle)');
            for (var i = 0; i < links.length; i++) {
                links[i].addEventListener('click', function () {
                    if (window.innerWidth <= 768) {
                        navMenu.classList.remove('active');
                        hamburger.classList.remove('active');
                    }
                });
            }
        }

        // Close when tapping outside
        document.addEventListener('click', function (e) {
            if (window.innerWidth <= 768) {
                var navbar = document.querySelector('.navbar');
                if (navbar && !navbar.contains(e.target)) {
                    if (navMenu)   navMenu.classList.remove('active');
                    if (hamburger) hamburger.classList.remove('active');
                }
            }
        });
    })();
    </script>
