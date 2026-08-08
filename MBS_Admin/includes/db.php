<?php
// CineMax Admin — Database Connection
$host = "localhost";
$user = "root";
$pass = "";
$db   = "movie_booking_db";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("<div style='font-family:sans-serif;padding:40px;background:#111;color:#e50914;'>
        <h2>⚠ Database Connection Failed</h2>
        <p style='color:#b3b3b3;margin-top:10px;'>" . $conn->connect_error . "</p>
        <p style='color:#666;margin-top:6px;'>Check your database credentials in <code>mbs_admin/includes/db.php</code></p>
    </div>");
}
$conn->set_charset("utf8mb4");
?>
