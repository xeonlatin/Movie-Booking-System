<?php
session_start();
require_once "includes/db.php";

$error = "";
$link  = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email'] ?? '');

    if (empty($email)) {
        $error = "Please enter your email address.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } else {
        $stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ?");
        mysqli_stmt_bind_param($stmt, "s", $email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_store_result($stmt);

        if (mysqli_stmt_num_rows($stmt) === 0) {
            $error = "No account found with that email.";
        } else {
            $token  = bin2hex(random_bytes(32));
            $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));

            $del = mysqli_prepare($conn, "DELETE FROM password_resets WHERE email = ?");
            mysqli_stmt_bind_param($del, "s", $email);
            mysqli_stmt_execute($del);
            mysqli_stmt_close($del);

            $ins = mysqli_prepare($conn, "INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
            mysqli_stmt_bind_param($ins, "sss", $email, $token, $expiry);
            mysqli_stmt_execute($ins);
            mysqli_stmt_close($ins);

            $link = "http://" . $_SERVER['HTTP_HOST'] . "/eprjassignment/eprj/mbs_fixed/mbs_fixed/reset-password.php?token=" . $token;
        }

        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - CineMax</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/pages.css">
    <link rel="stylesheet" href="css/additional.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ── Page wrapper ── */
        .fp-page {
            min-height: 100vh;
            background: #0a0a0a;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 100px 20px 60px;
            position: relative;
            overflow: hidden;
        }

        /* ── Animated background orbs ── */
        .fp-bg {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }
        .fp-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.22;
            animation: fpOrbDrift 14s ease-in-out infinite alternate;
        }
        .fp-orb--1 {
            width: 520px; height: 520px;
            background: radial-gradient(circle, #e50914, transparent);
            top: -160px; left: -160px;
            animation-duration: 16s;
        }
        .fp-orb--2 {
            width: 400px; height: 400px;
            background: radial-gradient(circle, #831010, transparent);
            bottom: -100px; right: -100px;
            animation-duration: 11s;
            animation-direction: alternate-reverse;
        }
        .fp-orb--3 {
            width: 280px; height: 280px;
            background: radial-gradient(circle, #3a0a0a, transparent);
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            animation-duration: 20s;
        }
        @keyframes fpOrbDrift {
            0%   { transform: translate(0, 0) scale(1); }
            100% { transform: translate(40px, 30px) scale(1.12); }
        }

        /* ── Card ── */
        .fp-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 480px;
            background: #141414;
            border: 1px solid #2a2a2a;
            border-radius: 20px;
            padding: 48px 44px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.6), 0 0 0 1px rgba(229,9,20,0.06);
            animation: fpCardIn 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        @keyframes fpCardIn {
            from { opacity: 0; transform: translateY(28px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }

        /* ── Top accent line ── */
        .fp-card::before {
            content: '';
            position: absolute;
            top: 0; left: 40px; right: 40px;
            height: 2px;
            background: linear-gradient(90deg, transparent, #e50914, transparent);
            border-radius: 0 0 2px 2px;
        }

        /* ── Back link ── */
        .fp-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: #b3b3b3;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 36px;
            transition: color 0.25s;
        }
        .fp-back:hover { color: #e50914; }
        .fp-back i { font-size: 12px; }

        /* ── Icon badge ── */
        .fp-icon-badge {
            width: 68px; height: 68px;
            background: linear-gradient(135deg, rgba(229,9,20,0.18), rgba(131,16,16,0.10));
            border: 1px solid rgba(229,9,20,0.25);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            color: #e50914;
            margin-bottom: 24px;
        }

        /* ── Heading ── */
        .fp-heading { margin-bottom: 32px; }
        .fp-heading h1 {
            font-size: 26px;
            font-weight: 800;
            color: #fff;
            margin-bottom: 6px;
        }
        .fp-heading p {
            color: #808080;
            font-size: 14px;
            line-height: 1.6;
        }

        /* ── Alert boxes ── */
        .fp-alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 24px;
            font-size: 14px;
            line-height: 1.5;
            animation: fpFadeIn 0.35s ease both;
        }
        @keyframes fpFadeIn {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .fp-alert i { font-size: 16px; flex-shrink: 0; margin-top: 1px; }
        .fp-alert--error {
            background: rgba(229,9,20,0.08);
            border: 1px solid rgba(229,9,20,0.35);
            color: #ff6b6b;
        }
        .fp-alert--success {
            background: rgba(70,211,105,0.07);
            border: 1px solid rgba(70,211,105,0.3);
            color: #46d369;
        }
        .fp-alert--success i { color: #46d369; }

        /* ── Success content ── */
        .fp-success-title {
            font-weight: 700;
            margin-bottom: 4px;
            color: #46d369;
        }
        .fp-success-sub {
            font-size: 12px;
            color: #808080;
            margin-bottom: 12px;
        }
        .fp-link-box {
            background: #1f1f1f;
            border: 1px solid #2a2a2a;
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 10px;
        }
        .fp-link-box a {
            color: #e50914;
            font-size: 13px;
            word-break: break-all;
            text-decoration: none;
            line-height: 1.6;
        }
        .fp-link-box a:hover { text-decoration: underline; }
        .fp-expiry-note {
            font-size: 12px;
            color: #555;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .fp-expiry-note i { color: #e87c03; font-size: 11px; }

        /* ── Form ── */
        .fp-form { margin-top: 4px; }
        .fp-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #b3b3b3;
            margin-bottom: 8px;
        }
        .fp-input-wrap {
            position: relative;
            margin-bottom: 24px;
        }
        .fp-input-wrap i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #555;
            font-size: 14px;
            pointer-events: none;
        }
        .fp-input-wrap input {
            width: 100%;
            padding: 14px 16px 14px 44px;
            background: #1f1f1f;
            border: 1.5px solid #2a2a2a;
            border-radius: 10px;
            color: #fff;
            font-size: 15px;
            font-family: inherit;
            outline: none;
            transition: border-color 0.3s, box-shadow 0.3s, background 0.3s;
        }
        .fp-input-wrap input:focus {
            border-color: #e50914;
            background: #242424;
            box-shadow: 0 0 0 3px rgba(229,9,20,0.12);
        }
        .fp-input-wrap input::placeholder { color: #555; }

        /* ── Submit button ── */
        .fp-btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #e50914 0%, #9b0a0a 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 15px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: all 0.3s ease;
            letter-spacing: 0.3px;
            margin-bottom: 20px;
        }
        .fp-btn:hover {
            background: linear-gradient(135deg, #c5000f 0%, #7a0808 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(229,9,20,0.4);
        }
        .fp-btn:active { transform: translateY(0); }

        /* ── Footer note ── */
        .fp-footer-note {
            text-align: center;
            font-size: 13px;
            color: #555;
        }
        .fp-footer-note a {
            color: #e50914;
            text-decoration: none;
            font-weight: 600;
        }
        .fp-footer-note a:hover { text-decoration: underline; }

        /* ── Info steps ── */
        .fp-steps {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 28px;
            padding: 18px 16px;
            background: rgba(255,255,255,0.02);
            border: 1px solid #222;
            border-radius: 12px;
        }
        .fp-step {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            color: #808080;
        }
        .fp-step-num {
            width: 22px; height: 22px;
            background: rgba(229,9,20,0.15);
            border: 1px solid rgba(229,9,20,0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            font-weight: 700;
            color: #e50914;
            flex-shrink: 0;
        }
    </style>
</head>
<body>
<?php include "includes/header.php"; ?>

<!-- Background orbs -->
<div class="fp-bg">
    <div class="fp-orb fp-orb--1"></div>
    <div class="fp-orb fp-orb--2"></div>
    <div class="fp-orb fp-orb--3"></div>
</div>

<div class="fp-page">
    <div class="fp-card">

        <a href="login.php" class="fp-back">
            <i class="fas fa-arrow-left"></i> Back to Login
        </a>

        <div class="fp-icon-badge">
            <i class="fas fa-key"></i>
        </div>

        <div class="fp-heading">
            <h1>Forgot Password?</h1>
            <p>No worries — enter your email and we'll generate a reset link for you.</p>
        </div>

        <?php if (!empty($error)): ?>
            <div class="fp-alert fp-alert--error">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
        <?php endif; ?>

        <?php if (!empty($link)): ?>
            <!-- Success state -->
            <div class="fp-alert fp-alert--success">
                <i class="fas fa-check-circle"></i>
                <div>
                    <div class="fp-success-title">Reset link generated!</div>
                    <div class="fp-success-sub">Since this is localhost, use the link below:</div>
                    <div class="fp-link-box">
                        <a href="<?php echo htmlspecialchars($link); ?>">
                            <?php echo htmlspecialchars($link); ?>
                        </a>
                    </div>
                    <div class="fp-expiry-note">
                        <i class="fas fa-clock"></i> This link expires in 1 hour
                    </div>
                </div>
            </div>

            <div style="text-align:center;">
                <a href="login.php" class="fp-btn" style="display:inline-flex;text-decoration:none;max-width:200px;">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back to Login</span>
                </a>
            </div>

        <?php else: ?>
            <!-- How it works -->
            <div class="fp-steps">
                <div class="fp-step">
                    <div class="fp-step-num">1</div>
                    <span>Enter your registered email address below</span>
                </div>
                <div class="fp-step">
                    <div class="fp-step-num">2</div>
                    <span>Click the reset link that appears on this page</span>
                </div>
                <div class="fp-step">
                    <div class="fp-step-num">3</div>
                    <span>Set your new password — done!</span>
                </div>
            </div>

            <form class="fp-form" method="POST" action="">
                <label class="fp-label" for="email">Email Address</label>
                <div class="fp-input-wrap">
                    <i class="fas fa-envelope"></i>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your registered email"
                        required
                        autocomplete="email"
                        value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                    >
                </div>

                <button type="submit" class="fp-btn">
                    <i class="fas fa-paper-plane"></i>
                    <span>Get Reset Link</span>
                </button>
            </form>

            <p class="fp-footer-note">
                Remembered your password? <a href="login.php">Sign in</a>
            </p>
        <?php endif; ?>

    </div>
</div>

<?php include "includes/footer.php"; ?>
<script src="js/main.js"></script>
</body>
</html>
