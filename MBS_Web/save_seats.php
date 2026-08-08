<?php
// save_seats.php
ini_set('display_errors', 0);
header('Content-Type: application/json');
session_start();

require_once 'includes/db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Please log in again.']);
    exit();
}

$data = json_decode(file_get_contents('php://input'), true);
$showtime_id = isset($data['showtime_id']) ? (int)$data['showtime_id'] : 0;
$seats = isset($data['seats']) ? $data['seats'] : [];
$user_id = (int)$_SESSION['user_id'];

if ($showtime_id <= 0 || empty($seats)) {
    echo json_encode(['success' => false, 'message' => 'Invalid data.']);
    exit();
}

mysqli_begin_transaction($conn);

try {
    // 1. Check if seats taken
    $placeholders = implode(',', array_fill(0, count($seats), '?'));
    $types = str_repeat('s', count($seats));
    $stmt_check = mysqli_prepare($conn, "SELECT seat FROM booked_seats WHERE showtime_id = ? AND seat IN ($placeholders)");
    $params = array_merge([$showtime_id], $seats);
    mysqli_stmt_bind_param($stmt_check, 'i' . $types, ...$params);
    mysqli_stmt_execute($stmt_check);
    if (mysqli_num_rows(mysqli_stmt_get_result($stmt_check)) > 0) {
        throw new Exception("Seats already taken.");
    }

    // 2. Insert Seats
    $stmt_ins = mysqli_prepare($conn, "INSERT INTO booked_seats (showtime_id, seat, user_id) VALUES (?, ?, ?)");
    foreach ($seats as $seat) {
        mysqli_stmt_bind_param($stmt_ins, "isi", $showtime_id, $seat, $user_id);
        mysqli_stmt_execute($stmt_ins);
    }

    // 3. Update count
    $count = count($seats);
    $stmt_upd = mysqli_prepare($conn, "UPDATE showtimes SET booked_seats = booked_seats + ? WHERE id = ?");
    mysqli_stmt_bind_param($stmt_upd, "ii", $count, $showtime_id);
    mysqli_stmt_execute($stmt_upd);

    mysqli_commit($conn);
    echo json_encode(['success' => true]);

} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>