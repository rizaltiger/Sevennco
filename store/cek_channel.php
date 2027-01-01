<?php
require_once __DIR__ . '/config.php';

header('Content-Type: text/html; charset=utf-8');
echo "<h2>Daftar Channel Pembayaran Aktif di Akun TriPay Anda</h2>";

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL            => TRIPAY_API_URL . '/merchant/payment-channel',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER     => [
        'Authorization: Bearer ' . TRIPAY_API_KEY,
    ],
    CURLOPT_TIMEOUT        => 30,
    CURLOPT_SSL_VERIFYPEER => false,
]);

$response = curl_exec($ch);
$curlErr  = curl_error($ch);
curl_close($ch);

if ($curlErr) {
    echo "<p style='color:red;'>cURL Error: " . htmlspecialchars($curlErr) . "</p>";
    exit;
}

$res = json_decode($response, true);
if (empty($res['data'])) {
    echo "<p style='color:red;'>Gagal mengambil data atau response tidak valid: " . htmlspecialchars($response) . "</p>";
    exit;
}

echo "<table border='1' cellpadding='8' style='border-collapse:collapse;font-family:sans-serif;'>";
echo "<tr style='background:#f0f0f0;'><th>Kode Channel</th><th>Nama</th><th>Tipe</th><th>Status</th></tr>";
foreach ($res['data'] as $c) {
    $statusColor = !empty($c['activated']) ? 'green' : 'red';
    $statusText = !empty($c['activated']) ? 'AKTIF' : 'NON-AKTIF';
    echo "<tr>";
    echo "<td><code>" . htmlspecialchars($c['code']) . "</code></td>";
    echo "<td>" . htmlspecialchars($c['name']) . "</td>";
    echo "<td>" . htmlspecialchars($c['type']) . "</td>";
    echo "<td style='color:$statusColor;font-weight:bold;'>" . $statusText . "</td>";
    echo "</tr>";
}
echo "</table>";
