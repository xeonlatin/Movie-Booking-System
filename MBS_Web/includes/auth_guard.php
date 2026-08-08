<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!isset($_SESSION['user_id'])) {
    $current_page = urlencode($_SERVER['REQUEST_URI']);
    header("Location: login.php?redirect=" . $current_page);
    exit();
}
?>