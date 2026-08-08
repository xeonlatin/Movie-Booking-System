<?php
session_start();
require_once "includes/db.php";

$error   = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $firstname = trim($_POST['firstname'] ?? '');
    $lastname  = trim($_POST['lastname']  ?? '');
    $full_name = trim($firstname . ' ' . $lastname);
    $email     = trim($_POST['email']     ?? '');
    $phone     = trim($_POST['phone']     ?? '');
    $password  = trim($_POST['password']  ?? '');
    $confirm   = trim($_POST['confirm_password'] ?? '');

    // Username = firstname + lastname lowercase
    $username  = strtolower(str_replace(' ', '_', trim($firstname . '_' . $lastname)));

    // Validation
    if (empty($firstname) || empty($email) || empty($password) || empty($confirm)) {
        $error = "All required fields must be filled.";
    }
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    }
    elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    }
    elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    }
    else {
        // Check if email already exists
        $check_stmt = mysqli_prepare($conn, "SELECT 1 FROM users WHERE email = ?");
        mysqli_stmt_bind_param($check_stmt, "s", $email);
        mysqli_stmt_execute($check_stmt);
        mysqli_stmt_store_result($check_stmt);

        if (mysqli_stmt_num_rows($check_stmt) > 0) {
    header("Location: login.php?already_registered=1");
    exit();
}
        else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);

            $stmt = mysqli_prepare($conn, "INSERT INTO users (username, email, password, full_name, phone, avatar, status) VALUES (?, ?, ?, ?, ?, 'default-avatar.png', 'active')");
            mysqli_stmt_bind_param($stmt, "sssss", $username, $email, $hashed_password, $full_name, $phone);

            if (mysqli_stmt_execute($stmt)) {
                header("Location: login.php?registered=1");
                exit();
            }
            else {
                $error = "Something went wrong: " . mysqli_error($conn);
            }

            mysqli_stmt_close($stmt);
        }
        mysqli_stmt_close($check_stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up - CineMax</title>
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

    <div class="auth-container auth-container--signup">

        <!-- Left Panel -->
        <div class="auth-left">
            <div class="auth-branding">
                <a href="index.php" class="auth-logo">
                    <i class="fas fa-film"></i>
                    <span>CineMax</span>
                </a>
                <div class="auth-hero-text">
                    <h2>Join<br><span class="text-gradient">CineMax!</span></h2>
                    <p>Create a free account and unlock the ultimate movie booking experience.</p>
                </div>
                <div class="auth-perks">
                    <div class="perk-item"><i class="fas fa-check-circle"></i><span>Free to sign up — no credit card needed</span></div>
                    <div class="perk-item"><i class="fas fa-check-circle"></i><span>Access to 500+ theatres across 100+ cities</span></div>
                    <div class="perk-item"><i class="fas fa-check-circle"></i><span>Exclusive member discounts and early access</span></div>
                    <div class="perk-item"><i class="fas fa-check-circle"></i><span>Earn loyalty points on every booking</span></div>
                    <div class="perk-item"><i class="fas fa-check-circle"></i><span>Instant e-tickets on your phone</span></div>
                </div>
                <div class="trust-badges">
                    <div class="trust-badge"><i class="fas fa-shield-alt"></i><span>Secure</span></div>
                    <div class="trust-badge"><i class="fas fa-lock"></i><span>Private</span></div>
                    <div class="trust-badge"><i class="fas fa-star"></i><span>4.9 Rated</span></div>
                </div>
            </div>
        </div>

        <!-- Right Panel -->
        <div class="auth-right">
            <div class="auth-form-container">

                <a href="index.php" class="back-home"><i class="fas fa-arrow-left"></i> Back to Home</a>

                <div class="auth-form-header">
                    <h1>Create Account</h1>
                    <p>Already a member? <a href="login.php">Sign in here</a></p>
                </div>

                <?php if (!empty($error)): ?>
<script>
document.addEventListener('DOMContentLoaded', function () {
    showToast('<?php echo addslashes(htmlspecialchars($error)); ?>', 'error');
});
</script>
<?php endif; ?>


                <div class="auth-divider"><span>or create account with email</span></div>

                <form class="auth-form" method="POST" action="" novalidate>

                    <div class="form-row-2">
                        <div class="form-group">
                            <label>First Name *</label>
                            <div class="input-with-icon">
                                <i class="fas fa-user"></i>
                                <input type="text" placeholder="First name" required name="firstname"
                                    value="<?php echo htmlspecialchars($_POST['firstname'] ?? ''); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Last Name</label>
                            <div class="input-with-icon">
                                <i class="fas fa-user"></i>
                                <input type="text" placeholder="Last name" name="lastname"
                                    value="<?php echo htmlspecialchars($_POST['lastname'] ?? ''); ?>">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Email Address *</label>
                        <div class="input-with-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email" placeholder="your@email.com" required name="email"
                                value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        </div>
                    </div>

                    <!-- ✅ Phone field add kiya -->
                    <div class="form-group">
                        <label>Phone Number</label>
                        <div class="input-with-icon">
                            <i class="fas fa-phone"></i>
                            <input type="tel" placeholder="+1 234 567 8900" name="phone"
                                value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Password *</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" placeholder="At least 8 characters" required id="password" name="password" autocomplete="new-password">
                            <button type="button" class="toggle-password-btn" onclick="togglePassword('password', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="password-strength" id="strengthBar">
                            <div class="strength-track"><div class="strength-fill" id="strengthFill"></div></div>
                            <span id="strengthLabel">Enter a password</span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Confirm Password *</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" placeholder="Repeat your password" required id="confirmPassword" name="confirm_password" autocomplete="new-password">
                            <button type="button" class="toggle-password-btn" onclick="togglePassword('confirmPassword', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="form-checkbox-fancy">
                        <input type="checkbox" id="terms" required>
                        <label for="terms">
                            <span class="cb-box"><i class="fas fa-check"></i></span>
                            I agree to the <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>
                        </label>
                    </div>

                    <button type="submit" class="btn-auth">
                        <span>Create My Account</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>

                </form>

                <script>
document.querySelector('.auth-form').addEventListener('submit', function(e) {
    const firstname = this.querySelector('[name="firstname"]');
    const email     = this.querySelector('[name="email"]');
    const password  = this.querySelector('[name="password"]');
    const confirm   = this.querySelector('[name="confirm_password"]');
    const terms     = this.querySelector('#terms');

    const markError = (input) => {
        input.classList.add('cx-input-error');
        setTimeout(() => input.classList.remove('cx-input-error'), 1500);
    };

    if (!firstname.value.trim()) {
        showToast('👤 First name is required.', 'error');
        markError(firstname); e.preventDefault(); return;
    }
    if (!email.value.trim()) {
        showToast('📧 Email address is required.', 'error');
        markError(email); e.preventDefault(); return;
    }
    if (!email.value.includes('@')) {
        showToast('📧 Email must contain "@" — e.g. name@gmail.com', 'error');
        markError(email); e.preventDefault(); return;
    }
    if (!/\.[a-z]{2,}$/i.test(email.value)) {
        showToast('📧 Email needs a valid domain — e.g. gmail.com', 'error');
        markError(email); e.preventDefault(); return;
    }
    if (!password.value) {
        showToast('🔒 Password is required.', 'error');
        markError(password); e.preventDefault(); return;
    }
    if (password.value.length < 8) {
        showToast('🔒 Password must be at least 8 characters.', 'error');
        markError(password); e.preventDefault(); return;
    }
    if (confirm.value !== password.value) {
        showToast('🔒 Passwords do not match.', 'error');
        markError(confirm); e.preventDefault(); return;
    }
    if (!terms.checked) {
        showToast('☑️ Please accept the Terms of Service to continue.', 'warning');
        e.preventDefault(); return;
    }
});
</script>
                <p class="auth-footer-note">
                    🔒 Your data is safe and will never be shared with third parties.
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

document.getElementById('password')?.addEventListener('input', function () {
    const val   = this.value;
    const fill  = document.getElementById('strengthFill');
    const label = document.getElementById('strengthLabel');
    let score = 0;
    if (val.length >= 8)          score++;
    if (/[A-Z]/.test(val))        score++;
    if (/[0-9]/.test(val))        score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const levels = [
        { pct: '0%',   color: 'transparent', text: 'Enter a password' },
        { pct: '25%',  color: '#e50914',      text: 'Weak' },
        { pct: '50%',  color: '#e87c03',      text: 'Fair' },
        { pct: '75%',  color: '#ffc107',      text: 'Good' },
        { pct: '100%', color: '#46d369',      text: 'Strong ✓' },
    ];
    const lvl = levels[score];
    fill.style.width      = lvl.pct;
    fill.style.background = lvl.color;
    label.textContent     = lvl.text;
    label.style.color     = lvl.color === 'transparent' ? '#808080' : lvl.color;
});
</script>
</body>
</html>