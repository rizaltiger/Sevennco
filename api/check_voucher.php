<?php
header("Content-Type: application/json");
require_once __DIR__ . '/db.php';

$code = $_GET['code'] ?? '';
$code = strtolower(trim($code));

if (empty($code)) {
    echo json_encode(['valid' => false, 'message' => 'Kode voucher kosong.']);
    exit;
}

$vouchers = [
    'se7ennco' => ['type' => 'nominal', 'value' => 10000, 'quota' => 999999],
    'solorayarun' => ['type' => 'percent', 'value' => 100, 'quota' => 1],
    'sevennco1' => ['type' => 'percent', 'value' => 100, 'quota' => 1],
    'sevennco2' => ['type' => 'percent', 'value' => 100, 'quota' => 1],
    'sevennco3' => ['type' => 'percent', 'value' => 100, 'quota' => 1],
    'sevennco4' => ['type' => 'percent', 'value' => 100, 'quota' => 1],
    'yonif448' => ['type' => 'percent', 'value' => 100, 'quota' => 4],
];

if (!isset($vouchers[$code])) {
    echo json_encode(['valid' => false, 'message' => 'Kode voucher tidak valid.']);
    exit;
}

$voucher = $vouchers[$code];

// Cek pemakaian di database dengan LIKE (karena details adalah text JSON)
$searchCode = '"Kode Voucher":"' . $code . '"';
$stmt = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE details LIKE ?");
$stmt->execute(['%' . $searchCode . '%']);
$used = $stmt->fetchColumn();

if ($used >= $voucher['quota']) {
    echo json_encode(['valid' => false, 'message' => 'Kuota voucher telah habis.']);
    exit;
}

echo json_encode([
    'valid' => true,
    'type' => $voucher['type'],
    'value' => $voucher['value'],
    'message' => 'Kode voucher berhasil digunakan!'
]);
?>
