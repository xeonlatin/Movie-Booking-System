<?php
session_start();
require_once "includes/db.php";

$error = "";

// Agar pehle se logged in hai toh profile par bhejo
if (isset($_SESSION['user_id'])) {
    header("Location: profile.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email    = trim($_POST['email']    ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $error = "Email and password are required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        // ✅ Database se user dhundo
        $stmt = mysqli_prepare($conn, "SELECT id, full_name, email, password, avatar, status FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user   = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if (!$user) {
            $error = "No account found with this email.";
        } elseif ($user['status'] === 'inactive') {
            $error = "Your account has been deactivated.";
        } elseif (!password_verify($password, $user['password'])) {
            $error = "Incorrect password.";
        } else {
            // ✅ Session set karo
            $_SESSION['user_id']   = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            $_SESSION['user_email']= $user['email'];
            $_SESSION['user_avatar']= $user['avatar'];

            // Profile page par bhejo
            $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';
header("Location: " . $redirect);
exit();
        }
    }
}

// Registered success message
$registered         = isset($_GET['registered'])         && $_GET['registered']         == 1;
$already_registered = isset($_GET['already_registered']) && $_GET['already_registered'] == 1;
$login_required     = isset($_GET['redirect']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CineMax</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/pages.css">
    <link rel="stylesheet" href="css/additional.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>
<?php include "includes/header.php"; ?>

<div class="auth-page">

    <div class="auth-bg">
        <div class="auth-bg-orb auth-bg-orb--1"></div>
        <div class="auth-bg-orb auth-bg-orb--2"></div>
        <div class="auth-bg-orb auth-bg-orb--3"></div>
        <div class="auth-film-strip">
            <div class="film-hole"></div><div class="film-hole"></div><div class="film-hole"></div>
            <div class="film-hole"></div><div class="film-hole"></div><div class="film-hole"></div>
        </div>
    </div>

    <div class="auth-container">

        <!-- Left Panel -->
        <div class="auth-left">
            <div class="auth-branding">
                <a href="index.php" class="auth-logo">
                    <i class="fas fa-film"></i>
                    <span>CineMax</span>
                </a>
                <div class="auth-hero-text">
                    <h2>Welcome<br><span class="text-gradient">Back!</span></h2>
                    <p>Your cinema adventure continues. Log in to access your bookings, exclusive deals, and personalized recommendations.</p>
                </div>
                <div class="auth-features">
                    <div class="auth-feature-item">
                        <div class="auth-feature-icon"><i class="fas fa-bolt"></i></div>
                        <div><strong>Instant Booking</strong><span>Skip the queue, book in seconds</span></div>
                    </div>
                    <div class="auth-feature-item">
                        <div class="auth-feature-icon"><i class="fas fa-history"></i></div>
                        <div><strong>Booking History</strong><span>All your tickets in one place</span></div>
                    </div>
                    <div class="auth-feature-item">
                        <div class="auth-feature-icon"><i class="fas fa-gift"></i></div>
                        <div><strong>Exclusive Offers</strong><span>Members-only deals & discounts</span></div>
                    </div>
                </div>
                <div class="auth-social-proof">
                    <div class="proof-avatars">
                        <img src="https://images.unsplash.com/photo-1535713875002-d1d0cf377fde?w=60" alt="">
                        <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?w=60" alt="">
                        <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=60" alt="">
                    </div>
                    <p><strong>5M+</strong> happy moviegoers trust CineMax</p>
                </div>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="auth-right">
            <div class="auth-form-container">

                <a href="index.php" class="back-home">
                    <i class="fas fa-arrow-left"></i> Back to Home
                </a>

                <div class="auth-form-header">
                    <h1>Sign In</h1>
                    <p>Don't have an account? <a href="signup.php">Create one free</a></p>
                </div>

                <?php if ($registered): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    showToast('Account created successfully! Please sign in.', 'success');
});
</script>
<?php endif; ?>

<?php if ($already_registered): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    showToast('This email is already registered. Please sign in.', 'warning');
});
</script>
<?php endif; ?>

<?php if ($login_required): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    showToast('🎬 Please log in to book movies.', 'warning');
});
</script>
<?php endif; ?>

                <!-- ✅ Error message -->
                <?php if (!empty($error)): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    showToast('<?php echo addslashes(htmlspecialchars($error)); ?>', 'error');
});
</script>
<?php endif; ?>



                <div class="auth-divider"><span>or sign in with email</span></div>

                <!-- ✅ Proper PHP form -->
                <form class="auth-form" method="POST" action="" novalidate>

                    <div class="form-group">
                        <label>Email Address</label>
                        <div class="input-with-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="email" placeholder="Enter your email" required
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                   autocomplete="email">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>
                            Password
                            <a href="forgot-password.php" class="forgot-password">Forgot password?</a>
                        </label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" placeholder="Enter your password"
                                   required id="password" autocomplete="current-password">
                            <button type="button" class="toggle-password-btn" onclick="togglePassword('password', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-options">
                        <label class="remember-me">
    <input type="checkbox" name="remember">
    <span class="checkmark"><i class="fas fa-check"></i></span>
    <span class="remember-label">Keep me signed in</span>
</label>
                    </div>

                    <button type="submit" class="btn-auth">
                        <span>Sign In</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>

                </form>
                <script>
document.querySelector('.auth-form').addEventListener('submit', function(e) {
    const email    = this.querySelector('[name="email"]');
    const password = this.querySelector('[name="password"]');
    let valid = true;

    const markError = (input) => {
        input.classList.add('cx-input-error');
        setTimeout(() => input.classList.remove('cx-input-error'), 1500);
        valid = false;
    };

    if (!email.value.trim()) {
        showToast('📧 Please enter your email address.', 'error');
        markError(email); e.preventDefault(); return;
    }
    if (!email.value.includes('@')) {
        showToast('📧 Email must contain "@".', 'error');
        markError(email); e.preventDefault(); return;
    }
    if (!/\.[a-z]{2,}$/i.test(email.value)) {
        showToast('📧 Email must have a valid domain (e.g. gmail.com).', 'error');
        markError(email); e.preventDefault(); return;
    }
    if (!password.value.trim()) {
        showToast('🔒 Please enter your password.', 'error');
        markError(password); e.preventDefault(); return;
    }
});
</script>

                <p class="auth-footer-note">
                    By signing in you agree to our <a href="terms.php">Terms of Service</a> and <a href="privacy.php">Privacy Policy</a>
                </p>

            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php"; ?>
<script src="js/main.js"></script>
<script>
function togglePassword(id, btn) {
    const input = document.getElementById(id);
    const icon  = btn.querySelector('i');
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
}
</script>
</body>
</html>