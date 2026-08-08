<?php
session_start();
require_once 'includes/db.php';

header('Cache-Control: no-store, no-cache, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

$showtime_id = isset($_GET['showtime_id']) ? intval($_GET['showtime_id']) : 0;

$booked = [];
if ($showtime_id) {
    $stmt = mysqli_prepare($conn, "SELECT seat FROM booked_seats WHERE showtime_id = ?");
    mysqli_stmt_bind_param($stmt, "i", $showtime_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result)) {
        $booked[] = $row['seat'];
    }
}

header('Content-Type: application/json');
echo json_encode(['booked' => $booked]);
?>