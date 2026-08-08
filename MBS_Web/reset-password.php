<?php
session_start();
require_once "includes/db.php";

$error   = "";
$success = "";
$token   = trim($_GET['token'] ?? $_POST['token'] ?? '');

$valid       = false;
$reset_email = "";

if (!empty($token)) {
    $stmt = mysqli_prepare($conn, "SELECT email FROM password_resets WHERE token = ? AND expires_at > NOW()");
    mysqli_stmt_bind_param($stmt, "s", $token);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $row    = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($row) {
        $valid       = true;
        $reset_email = $row['email'];
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && $valid) {
    $password = trim($_POST['password']         ?? '');
    $confirm  = trim($_POST['confirm_password'] ?? '');

    if (empty($password) || empty($confirm)) {
        $error = "Both fields are required.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters.";
    } elseif ($password !== $confirm) {
        $error = "Passwords do not match.";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        $upd = mysqli_prepare($conn, "UPDATE users SET password = ? WHERE email = ?");
        mysqli_stmt_bind_param($upd, "ss", $hashed, $reset_email);
        mysqli_stmt_execute($upd);
        mysqli_stmt_close($upd);

        $del = mysqli_prepare($conn, "DELETE FROM password_resets WHERE email = ?");
        mysqli_stmt_bind_param($del, "s", $reset_email);
        mysqli_stmt_execute($del);
        mysqli_stmt_close($del);

        $success = "Password changed successfully!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - CineMax</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/pages.css">
    <link rel="stylesheet" href="css/additional.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        /* ── Page wrapper ── */
        .rp-page {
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
        .rp-bg {
            position: fixed;
            inset: 0;
            pointer-events: none;
            z-index: 0;
            overflow: hidden;
        }
        .rp-orb {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: 0.22;
            animation: rpOrbDrift 14s ease-in-out infinite alternate;
        }
        .rp-orb--1 {
            width: 520px; height: 520px;
            background: radial-gradient(circle, #e50914, transparent);
            top: -160px; left: -160px;
            animation-duration: 16s;
        }
        .rp-orb--2 {
            width: 400px; height: 400px;
            background: radial-gradient(circle, #831010, transparent);
            bottom: -100px; right: -100px;
            animation-duration: 11s;
            animation-direction: alternate-reverse;
        }
        .rp-orb--3 {
            width: 280px; height: 280px;
            background: radial-gradient(circle, #3a0a0a, transparent);
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            animation-duration: 20s;
        }
        @keyframes rpOrbDrift {
            0%   { transform: translate(0, 0) scale(1); }
            100% { transform: translate(40px, 30px) scale(1.12); }
        }

        /* ── Card ── */
        .rp-card {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 480px;
            background: #141414;
            border: 1px solid #2a2a2a;
            border-radius: 20px;
            padding: 48px 44px;
            box-shadow: 0 30px 80px rgba(0,0,0,0.6), 0 0 0 1px rgba(229,9,20,0.06);
            animation: rpCardIn 0.5s cubic-bezier(0.22, 1, 0.36, 1) both;
        }
        @keyframes rpCardIn {
            from { opacity: 0; transform: translateY(28px) scale(0.97); }
            to   { opacity: 1; transform: translateY(0) scale(1); }
        }
        .rp-card::before {
            content: '';
            position: absolute;
            top: 0; left: 40px; right: 40px;
            height: 2px;
            background: linear-gradient(90deg, transparent, #e50914, transparent);
            border-radius: 0 0 2px 2px;
        }

        /* ── Back link ── */
        .rp-back {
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
        .rp-back:hover { color: #e50914; }
        .rp-back i { font-size: 12px; }

        /* ── Icon badge ── */
        .rp-icon-badge {
            width: 68px; height: 68px;
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            margin-bottom: 24px;
        }
        .rp-icon-badge--default {
            background: linear-gradient(135deg, rgba(229,9,20,0.18), rgba(131,16,16,0.10));
            border: 1px solid rgba(229,9,20,0.25);
            color: #e50914;
        }
        .rp-icon-badge--success {
            background: linear-gradient(135deg, rgba(70,211,105,0.18), rgba(30,100,50,0.10));
            border: 1px solid rgba(70,211,105,0.25);
            color: #46d369;
        }
        .rp-icon-badge--error {
            background: linear-gradient(135deg, rgba(229,9,20,0.12), rgba(100,0,0,0.08));
            border: 1px solid rgba(229,9,20,0.2);
            color: #e50914;
        }

        /* ── Heading ── */
        .rp-heading { margin-bottom: 32px; }
        .rp-heading h1 {
            font-size: 26px;
            font-weight: 800;
            color: #fff;
            margin-bottom: 6px;
        }
        .rp-heading p {
            color: #808080;
            font-size: 14px;
            line-height: 1.6;
        }

        /* ── Alert ── */
        .rp-alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 16px;
            border-radius: 10px;
            margin-bottom: 24px;
            font-size: 14px;
            line-height: 1.5;
            animation: rpFadeIn 0.35s ease both;
        }
        @keyframes rpFadeIn {
            from { opacity: 0; transform: translateY(-6px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .rp-alert i { font-size: 16px; flex-shrink: 0; margin-top: 1px; }
        .rp-alert--error {
            background: rgba(229,9,20,0.08);
            border: 1px solid rgba(229,9,20,0.35);
            color: #ff6b6b;
        }

        /* ── State panels ── */
        .rp-state-panel {
            text-align: center;
            padding: 10px 0 6px;
        }
        .rp-state-panel h2 {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 8px;
        }
        .rp-state-panel p {
            font-size: 14px;
            color: #808080;
            margin-bottom: 28px;
            line-height: 1.6;
        }
        .rp-state-panel--success h2 { color: #46d369; }
        .rp-state-panel--expired  h2 { color: #e50914; }

        /* ── Form ── */
        .rp-form-group { margin-bottom: 18px; }
        .rp-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #b3b3b3;
            margin-bottom: 8px;
        }
        .rp-input-wrap { position: relative; }
        .rp-input-wrap > i:first-child {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #555;
            font-size: 14px;
            pointer-events: none;
        }
        .rp-input-wrap input {
            width: 100%;
            padding: 14px 48px 14px 44px;
            background: #1f1f1f;
            border: 1.5px solid #2a2a2a;
            border-radius: 10px;
            color: #fff;
            font-size: 15px;
            font-family: inherit;
            outline: none;
            transition: border-color 0.3s, box-shadow 0.3s, background 0.3s;
        }
        .rp-input-wrap input:focus {
            border-color: #e50914;
            background: #242424;
            box-shadow: 0 0 0 3px rgba(229,9,20,0.12);
        }
        .rp-input-wrap input::placeholder { color: #555; }

        /* ── Eye toggle ── */
        .rp-eye-btn {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #555;
            cursor: pointer;
            font-size: 16px;
            padding: 6px 8px;
            transition: color 0.25s;
            line-height: 1;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .rp-eye-btn:hover { color: #b3b3b3; }

        /* ── Password strength bar ── */
        .rp-strength {
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .rp-strength-track {
            flex: 1;
            height: 4px;
            background: #2a2a2a;
            border-radius: 2px;
            overflow: hidden;
        }
        .rp-strength-fill {
            height: 100%;
            border-radius: 2px;
            transition: width 0.4s ease, background 0.4s ease;
            width: 0%;
        }
        .rp-strength-label {
            font-size: 11px;
            font-weight: 600;
            min-width: 44px;
            text-align: right;
            color: #555;
        }

        /* ── Match hint ── */
        .rp-match-hint {
            font-size: 12px;
            margin-top: 6px;
            min-height: 16px;
            display: flex;
            align-items: center;
            gap: 5px;
        }
        .rp-match-hint--ok    { color: #46d369; }
        .rp-match-hint--error { color: #ff6b6b; }

        /* ── Submit button ── */
        .rp-btn {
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
            margin-top: 8px;
            margin-bottom: 20px;
        }
        .rp-btn:hover {
            background: linear-gradient(135deg, #c5000f 0%, #7a0808 100%);
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(229,9,20,0.4);
        }
        .rp-btn:active { transform: translateY(0); }
        .rp-btn--outline {
            background: transparent;
            border: 1.5px solid #e50914;
            color: #e50914;
        }
        .rp-btn--outline:hover {
            background: rgba(229,9,20,0.1);
            box-shadow: 0 10px 30px rgba(229,9,20,0.2);
        }
        .rp-btn--green {
            background: linear-gradient(135deg, #46d369 0%, #2a8045 100%);
        }
        .rp-btn--green:hover {
            background: linear-gradient(135deg, #37b356 0%, #1f6333 100%);
            box-shadow: 0 10px 30px rgba(70,211,105,0.35);
        }

        /* ── Requirements list ── */
        .rp-requirements {
            background: rgba(255,255,255,0.02);
            border: 1px solid #222;
            border-radius: 10px;
            padding: 14px 16px;
            margin-bottom: 20px;
        }
        .rp-req-title {
            font-size: 12px;
            font-weight: 700;
            color: #555;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin-bottom: 10px;
        }
        .rp-req-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #555;
            margin-bottom: 6px;
            transition: color 0.25s;
        }
        .rp-req-item:last-child { margin-bottom: 0; }
        .rp-req-item i {
            font-size: 12px;
            width: 14px;
            color: #333;
            transition: color 0.25s;
        }
        .rp-req-item.met { color: #46d369; }
        .rp-req-item.met i { color: #46d369; }

        /* ── Footer note ── */
        .rp-footer-note {
            text-align: center;
            font-size: 13px;
            color: #555;
        }
        .rp-footer-note a {
            color: #e50914;
            text-decoration: none;
            font-weight: 600;
        }
        .rp-footer-note a:hover { text-decoration: underline; }

        /* ── Divider ── */
        .rp-divider {
            height: 1px;
            background: #1e1e1e;
            margin: 24px 0;
        }
    </style>
</head>
<body>
<?php include "includes/header.php"; ?>

<!-- Background orbs -->
<div class="rp-bg">
    <div class="rp-orb rp-orb--1"></div>
    <div class="rp-orb rp-orb--2"></div>
    <div class="rp-orb rp-orb--3"></div>
</div>

<div class="rp-page">
    <div class="rp-card">

        <a href="login.php" class="rp-back">
            <i class="fas fa-arrow-left"></i> Back to Login
        </a>

        <?php if (!$valid && empty($success)): ?>
            <!-- ── INVALID / EXPIRED TOKEN ── -->
            <div class="rp-icon-badge rp-icon-badge--error">
                <i class="fas fa-link-slash"></i>
            </div>
            <div class="rp-heading">
                <h1>Link Expired</h1>
                <p>This reset link is invalid or has already expired. Reset links are only valid for 1 hour.</p>
            </div>
            <div class="rp-state-panel rp-state-panel--expired">
                <a href="forgot-password.php" class="rp-btn" style="text-decoration:none;">
                    <i class="fas fa-redo"></i>
                    <span>Request a New Link</span>
                </a>
            </div>
            <p class="rp-footer-note">
                Remembered your password? <a href="login.php">Sign in</a>
            </p>

        <?php elseif (!empty($success)): ?>
            <!-- ── SUCCESS ── -->
            <div class="rp-icon-badge rp-icon-badge--success">
                <i class="fas fa-check"></i>
            </div>
            <div class="rp-heading">
                <h1>All Done!</h1>
                <p>Your password has been updated successfully. You can now sign in with your new password.</p>
            </div>
            <div class="rp-state-panel rp-state-panel--success">
                <a href="login.php" class="rp-btn rp-btn--green" style="text-decoration:none;">
                    <i class="fas fa-sign-in-alt"></i>
                    <span>Go to Login</span>
                </a>
            </div>

        <?php else: ?>
            <!-- ── RESET FORM ── -->
            <div class="rp-icon-badge rp-icon-badge--default">
                <i class="fas fa-shield-halved"></i>
            </div>
            <div class="rp-heading">
                <h1>Reset Password</h1>
                <p>Create a strong new password for your CineMax account.</p>
            </div>

            <?php if (!empty($error)): ?>
                <div class="rp-alert rp-alert--error">
                    <i class="fas fa-exclamation-circle"></i>
                    <span><?php echo htmlspecialchars($error); ?></span>
                </div>
            <?php endif; ?>

            <!-- Password requirements -->
            <div class="rp-requirements">
                <div class="rp-req-title">Password must have</div>
                <div class="rp-req-item" id="req-len">
                    <i class="fas fa-circle-xmark"></i> At least 8 characters
                </div>
                <div class="rp-req-item" id="req-upper">
                    <i class="fas fa-circle-xmark"></i> One uppercase letter
                </div>
                <div class="rp-req-item" id="req-num">
                    <i class="fas fa-circle-xmark"></i> One number
                </div>
            </div>

            <form method="POST" action="" id="resetForm">
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

                <!-- New password -->
                <div class="rp-form-group">
                    <label class="rp-label" for="password">New Password</label>
                    <div class="rp-input-wrap">
                        <i class="fas fa-lock"></i>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="At least 8 characters"
                            required
                            autocomplete="new-password"
                        >
                        <button type="button" class="rp-eye-btn" onclick="rpToggle('password', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <!-- Strength bar -->
                    <div class="rp-strength">
                        <div class="rp-strength-track">
                            <div class="rp-strength-fill" id="strengthFill"></div>
                        </div>
                        <span class="rp-strength-label" id="strengthLabel"></span>
                    </div>
                </div>

                <!-- Confirm password -->
                <div class="rp-form-group">
                    <label class="rp-label" for="confirmPassword">Confirm New Password</label>
                    <div class="rp-input-wrap">
                        <i class="fas fa-lock"></i>
                        <input
                            type="password"
                            name="confirm_password"
                            id="confirmPassword"
                            placeholder="Repeat your new password"
                            required
                            autocomplete="new-password"
                        >
                        <button type="button" class="rp-eye-btn" onclick="rpToggle('confirmPassword', this)">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <div class="rp-match-hint" id="matchHint"></div>
                </div>

                <button type="submit" class="rp-btn" id="submitBtn">
                    <i class="fas fa-lock"></i>
                    <span>Change Password</span>
                </button>
            </form>

            <p class="rp-footer-note">
                Remembered your password? <a href="login.php">Sign in</a>
            </p>
        <?php endif; ?>

    </div>
</div>

<?php include "includes/footer.php"; ?>
<script src="js/main.js"></script>
<script>
    /* ── Eye toggle ── */
    function rpToggle(id, btn) {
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

    /* ── Password strength ── */
    const pwInput      = document.getElementById('password');
    const confirmInput = document.getElementById('confirmPassword');
    const fillEl       = document.getElementById('strengthFill');
    const labelEl      = document.getElementById('strengthLabel');
    const matchHint    = document.getElementById('matchHint');

    const reqLen   = document.getElementById('req-len');
    const reqUpper = document.getElementById('req-upper');
    const reqNum   = document.getElementById('req-num');

    function setReq(el, met) {
        if (!el) return;
        el.classList.toggle('met', met);
        el.querySelector('i').className = met ? 'fas fa-circle-check' : 'fas fa-circle-xmark';
    }

    function checkStrength(val) {
        let score = 0;
        const hasLen   = val.length >= 8;
        const hasUpper = /[A-Z]/.test(val);
        const hasNum   = /[0-9]/.test(val);
        const hasSpec  = /[^A-Za-z0-9]/.test(val);
        if (hasLen)   score++;
        if (hasUpper) score++;
        if (hasNum)   score++;
        if (hasSpec)  score++;

        setReq(reqLen,   hasLen);
        setReq(reqUpper, hasUpper);
        setReq(reqNum,   hasNum);

        if (!fillEl || !labelEl) return;
        const levels = [
            { w: '0%',   color: '',        label: '' },
            { w: '25%',  color: '#e50914', label: 'Weak' },
            { w: '50%',  color: '#e87c03', label: 'Fair' },
            { w: '75%',  color: '#f5c518', label: 'Good' },
            { w: '100%', color: '#46d369', label: 'Strong' },
        ];
        const lvl = val.length === 0 ? levels[0] : levels[Math.min(score, 4)];
        fillEl.style.width      = lvl.w;
        fillEl.style.background = lvl.color;
        labelEl.textContent     = lvl.label;
        labelEl.style.color     = lvl.color;
    }

    function checkMatch() {
        if (!matchHint || !confirmInput) return;
        const pw  = pwInput  ? pwInput.value  : '';
        const cpw = confirmInput.value;
        if (cpw.length === 0) { matchHint.innerHTML = ''; return; }
        if (pw === cpw) {
            matchHint.className = 'rp-match-hint rp-match-hint--ok';
            matchHint.innerHTML = '<i class="fas fa-check-circle"></i> Passwords match';
        } else {
            matchHint.className = 'rp-match-hint rp-match-hint--error';
            matchHint.innerHTML = '<i class="fas fa-times-circle"></i> Passwords do not match';
        }
    }

    if (pwInput) {
        pwInput.addEventListener('input', function() {
            checkStrength(this.value);
            checkMatch();
        });
    }
    if (confirmInput) {
        confirmInput.addEventListener('input', checkMatch);
    }

    /* ── Form submit guard ── */
    const resetForm = document.getElementById('resetForm');
    if (resetForm) {
        resetForm.addEventListener('submit', function(e) {
            const pw  = pwInput      ? pwInput.value      : '';
            const cpw = confirmInput ? confirmInput.value : '';
            if (pw.length < 8) {
                e.preventDefault();
                pwInput.focus();
                return;
            }
            if (pw !== cpw) {
                e.preventDefault();
                confirmInput.focus();
                return;
            }
        });
    }
</script>
</body>
</html>
