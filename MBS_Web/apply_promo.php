<?php
session_start();
require_once 'includes/db.php';

$data = json_decode(file_get_contents('php://input'), true);
$code = strtoupper(trim($data['code'] ?? ''));

if (!$code) {
    echo json_encode(['success' => false, 'message' => 'No code provided']);
    exit();
}

$stmt = mysqli_prepare($conn, 
    "SELECT * FROM promo_codes 
     WHERE code = ? 
     AND status = 'active' 
     AND (expires_at IS NULL OR expires_at >= CURDATE())
     AND (max_uses IS NULL OR used_count < max_uses)"
);
mysqli_stmt_bind_param($stmt, "s", $code);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$promo  = mysqli_fetch_assoc($result);

if (!$promo) {
    echo json_encode(['success' => false, 'message' => 'Invalid or expired promo code']);
    exit();
}

header('Content-Type: application/json');
echo json_encode([
    'success'          => true,
    'discount_percent' => (float) $promo['discount_percent'],
    'code'             => $promo['code']
]);
?>