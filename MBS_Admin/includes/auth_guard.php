<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['admin_id'])) {
    // Find depth to mbs_admin root
    $scriptPath = realpath($_SERVER['SCRIPT_FILENAME']);
    $adminRoot  = realpath(__DIR__ . '/..');
    $rel = '';
    $cur = dirname($scriptPath);
    while (realpath($cur) !== $adminRoot && strlen($cur) > 3) {
        $rel .= '../';
        $cur  = dirname($cur);
    }
    header("Location: {$rel}login.php");
    exit();
}

// Refresh session data every 5 minutes
if (!isset($_SESSION['admin_last_refresh']) || (time() - $_SESSION['admin_last_refresh']) > 300) {
    require_once __DIR__ . '/db.php';
    $stmt = $conn->prepare("SELECT id, username, email, full_name, avatar, role FROM admins WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $_SESSION['admin_id']);
    $stmt->execute();
    $r = $stmt->get_result()->fetch_assoc();
    if ($r) {
        $_SESSION['admin_name']     = $r['full_name'];
        $_SESSION['admin_email']    = $r['email'];
        $_SESSION['admin_avatar']   = $r['avatar'];
        $_SESSION['admin_role']     = $r['role'];
        $_SESSION['admin_username'] = $r['username'];
    }
    $_SESSION['admin_last_refresh'] = time();
}
