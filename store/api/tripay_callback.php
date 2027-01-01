<?php
require_once __DIR__ . '/../config.php';

// TriPay sends callback as JSON body
$rawBody  = file_get_contents('php://input');
$callbackData = json_decode($rawBody, true);

if (!$callbackData) {
    http_response_code(400);
    echo json_encode(['success'=>false,'message'=>'Invalid payload']);
    exit;
}

// Verify signature from TriPay
$signature = $_SERVER['HTTP_X_CALLBACK_SIGNATURE'] ?? '';
$expectedSignature = hash_hmac('sha256', $rawBody, TRIPAY_PRIVATE_KEY);

if (!hash_equals($expectedSignature, $signature)) {
    http_response_code(403);
    echo json_encode(['success'=>false,'message'=>'Invalid signature']);
    exit;
}

$merchantRef  = $callbackData['merchant_ref']  ?? '';
$tripayRef    = $callbackData['reference']      ?? '';
$status       = $callbackData['status']         ?? '';
$paidAt       = $callbackData['paid_at']        ?? null;

if (!$merchantRef || !$status) {
    http_response_code(400);
    echo json_encode(['success'=>false,'message'=>'Missing required fields']);
    exit;
}

// Map TriPay status to our status
$statusMap = [
    'PAID'    => 'PAID',
    'UNPAID'  => 'PENDING',
    'FAILED'  => 'FAILED',
    'EXPIRED' => 'FAILED',
    'REFUND'  => 'FAILED',
];

$newStatus = $statusMap[$status] ?? 'PENDING';

try {
    $pdo = getDB();

    // Find existing order
    $order = $pdo->prepare("SELECT * FROM orders WHERE merchant_ref = ? LIMIT 1");
    $order->execute([$merchantRef]);
    $order = $order->fetch();

    if (!$order) {
        http_response_code(404);
        echo json_encode(['success'=>false,'message'=>'Order not found']);
        exit;
    }

    // Update order
    $paidAtFormatted = $paidAt ? date('Y-m-d H:i:s', $paidAt) : null;

    $update = $pdo->prepare("
        UPDATE orders
        SET status=?, tripay_ref=?, paid_at=?
        WHERE merchant_ref=?
    ");
    $update->execute([$newStatus, $tripayRef, $paidAtFormatted, $merchantRef]);

    if ($newStatus === 'PAID') {
        $freshOrder = $pdo->prepare("SELECT * FROM orders WHERE merchant_ref = ? LIMIT 1");
        $freshOrder->execute([$merchantRef]);
        $orderData = $freshOrder->fetch();
        if ($orderData) {
            sendDeliveryEmail($pdo, $orderData);
        }
    }

    // Success response required by TriPay
    http_response_code(200);
    echo json_encode(['success'=>true]);

} catch (Exception $e) {
    error_log("Callback DB error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>'Server error']);
}
