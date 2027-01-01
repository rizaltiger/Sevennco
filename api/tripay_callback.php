<?php
require_once __DIR__ . '/db.php';

$tripay_private_key = "Mnc1C-NLGML-inn2G-NDCHJ-XN08A";

// Ambil data JSON
$json = file_get_contents("php://input");

// Ambil callback signature
$callbackSignature = isset($_SERVER['HTTP_X_CALLBACK_SIGNATURE']) ? $_SERVER['HTTP_X_CALLBACK_SIGNATURE'] : '';

// Generate signature untuk validasi
$signature = hash_hmac('sha256', $json, $tripay_private_key);

// Validasi signature
if ($signature !== $callbackSignature) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Invalid signature']);
    exit;
}

$data = json_decode($json, true);
if (!$data) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid data']);
    exit;
}



$merchantRef = $data['reference'];
$status = strtoupper($data['status']); // PAID, UNPAID, EXPIRED, FAILED

if ($status === 'PAID') {
    // Update database
    $stmt = $pdo->prepare("UPDATE registrations SET payment_status = 'PAID' WHERE duitku_reference = ?");
    $stmt->execute([$merchantRef]);
} else if (in_array($status, ['EXPIRED', 'FAILED'])) {
    $stmt = $pdo->prepare("UPDATE registrations SET payment_status = 'FAILED' WHERE duitku_reference = ?");
    $stmt->execute([$merchantRef]);
}

echo json_encode(['success' => true]);
?>
