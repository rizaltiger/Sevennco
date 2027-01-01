<?php
header("Content-Type: application/json");
require_once __DIR__ . '/db.php';

$duitku_merchant_code = "DS35380";
$duitku_api_key = "ef977a6dc26ea29cc18b0e86b9f22899";

try {
    $merchantCode = $_POST['merchantCode'] ?? '';
    $amount = $_POST['amount'] ?? '';
    $merchantOrderId = $_POST['merchantOrderId'] ?? '';
    $signature = $_POST['signature'] ?? '';
    $reference = $_POST['reference'] ?? '';
    $resultCode = $_POST['resultCode'] ?? '';

    if (empty($merchantCode) || empty($merchantOrderId) || empty($signature)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Bad Request']);
        exit;
    }

    $stringToSign = $merchantCode . $amount . $merchantOrderId;
    $calcSignature = hash_hmac('sha256', $stringToSign, $duitku_api_key);

    if ($signature === $calcSignature) {
        if ($resultCode == "00") {
            // SUCCESS
            $stmt = $pdo->prepare("UPDATE registrations SET payment_status = 'PAID' WHERE duitku_reference = ?");
            $stmt->execute([$merchantOrderId]);
        } else {
            // FAILED / EXPIRED
            $stmt = $pdo->prepare("UPDATE registrations SET payment_status = 'FAILED' WHERE duitku_reference = ?");
            $stmt->execute([$merchantOrderId]);
        }
        echo json_encode(['success' => true]);
    } else {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Bad Signature']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>
