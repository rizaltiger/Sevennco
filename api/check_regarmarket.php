<?php
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

try {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!isset($input['username'])) throw new Exception("Username dibutuhkan");
    $username = trim($input['username']);
    if (empty($username)) throw new Exception("Username tidak boleh kosong");

    // 1. Cek apakah sudah dipakai di database lokal kita
    // Pastikan kolom regarmarket_username ada di tabel registrations
    try {
        $pdo->exec("ALTER TABLE registrations ADD COLUMN regarmarket_username TEXT");
    } catch(Exception $e) { /* Abaikan jika sudah ada */ }
    
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE regarmarket_username = ? AND payment_status != 'Dibatalkan'");
    $stmt->execute([$username]);
    if ($stmt->fetchColumn() > 0) {
        throw new Exception("Username Regarmarket ini sudah pernah digunakan untuk klaim diskon.");
    }
    
    // 2. Cek ke API Regarmarket
    $ch = curl_init('https://api.regarmarket.id/api/seven-co/check-username');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    $payload = json_encode(["username" => $username]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Cookie: did=2918dcbc-46fe-4937-92c6-cc0141d3fdfe'
    ]);
    
    $response = curl_exec($ch);
    $httpcode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if(curl_errno($ch)){
        throw new Exception("Gagal terhubung ke API Regarmarket");
    }
    curl_close($ch);
    
    $resData = json_decode($response, true);
    
    if ($httpcode == 200 && isset($resData['status']) && $resData['status'] == true) {
        echo json_encode(["success" => true, "message" => "Username valid! Diskon berhasil diaplikasikan."]);
    } else {
        $msg = isset($resData['message']) ? $resData['message'] : "Username tidak ditemukan di Regarmarket.";
        echo json_encode(["success" => false, "message" => $msg]);
    }

} catch(Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
