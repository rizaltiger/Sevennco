<?php
require_once __DIR__ . '/config.php';

header('Content-Type: text/html; charset=utf-8');
echo "<h2>Test Koneksi TriPay Sevenco Store</h2>";

$merchantRef = generateMerchantRef();
$amount = 10000;
$signature = hash_hmac('sha256', TRIPAY_MERCHANT_CODE . $merchantRef . $amount, TRIPAY_PRIVATE_KEY);

$payload = [
    'method'         => 'QRIS',
    'merchant_ref'   => $merchantRef,
    'amount'         => $amount,
    'customer_name'  => 'Test Rizal',
    'customer_email' => 'rizaltiger1@gmail.com',
    'customer_phone' => '081324345577',
    'order_items'    => [[
        'sku'      => 'TEST-01',
        'name'     => 'Test Produk',
        'price'    => 10000,
        'quantity' => 1,
    ]],
    'callback_url'   => defined('TRIPAY_CALLBACK_URL') ? TRIPAY_CALLBACK_URL : 'https://sevenco.pro/api/tripay_callback.php',
    'return_url'     => 'https://sevenco.pro/store/success.php?ref=' . $merchantRef,
    'expired_time'   => time() + (24 * 60 * 60),
    'signature'      => $signature,
];

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL            => TRIPAY_API_URL . '/transaction/create',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING       => '',
    CURLOPT_MAXREDIRS      => 10,
    CURLOPT_TIMEOUT        => 30,
    CURLOPT_HTTP_VERSION   => CURL_HTTP_VERSION_1_1,
    CURLOPT_CUSTOMREQUEST  => 'POST',
    CURLOPT_POSTFIELDS     => json_encode($payload),
    CURLOPT_HTTPHEADER     => [
        'Authorization: Bearer ' . TRIPAY_API_KEY,
        'Content-Type: application/json'
    ],
    CURLOPT_SSL_VERIFYPEER => false,
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$curlErr  = curl_error($ch);
curl_close($ch);

if ($curlErr) {
    echo "<p style='color:red;'>cURL Error: " . htmlspecialchars($curlErr) . "</p>";
} else {
    echo "<p>HTTP Code: <b>$httpCode</b></p>";
    echo "<pre style='background:#f4f4f4;padding:15px;border-radius:8px;'>" . htmlspecialchars($response) . "</pre>";
    $res = json_decode($response, true);
    if (!empty($res['data']['checkout_url'])) {
        echo "<p><a href='" . htmlspecialchars($res['data']['checkout_url']) . "' target='_blank' style='display:inline-block;padding:10px 20px;background:#1A448A;color:#fff;text-decoration:none;border-radius:6px;font-weight:bold;'>Buka Link Pembayaran TriPay</a></p>";
    }
}
