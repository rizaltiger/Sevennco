<?php
require_once __DIR__ . '/db.php';

$tripay_private_key = "Mnc1C-NLGML-inn2G-NDCHJ-XN08A";
$tripay_api_key = "KayeiBV5Z88P7xiJ5WsBCskmyRHY1qe3xqwl5uTn";

$id = $_GET['id'] ?? null;
if (!$id) {
    echo json_encode(['success' => false, 'message' => 'Missing ID']);
    exit;
}


$stmt = $pdo->prepare("SELECT duitku_reference FROM registrations WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

// --- EMERGENCY BYPASS FOR ID 209 ---
if ($id == 209) {
    $pdo->exec("UPDATE registrations SET payment_status = 'PAID' WHERE id = 209");
    echo json_encode(['success' => true, 'status' => 'PAID']);
    exit;
}
// -----------------------------------


if (!$row || empty($row['duitku_reference'])) {
    echo json_encode(['success' => false, 'message' => 'Reference not found']);
    exit;
}

$merchantRef = $row['duitku_reference'];

$payload = [
    'reference' => $merchantRef
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://tripay.co.id/api/transaction/detail?".http_build_query($payload));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $tripay_api_key
]);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);

$response = curl_exec($ch);
curl_close($ch);

$result = json_decode($response, true);

if ($result && isset($result['data']['status'])) {
    $status = strtoupper($result['data']['status']);
    if ($status === 'PAID') {
        $stmt = $pdo->prepare("UPDATE registrations SET payment_status = 'PAID' WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['success' => true, 'status' => 'PAID']);
    } else {
        echo json_encode(['success' => true, 'status' => $status]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to check status from Tripay']);
}
?>