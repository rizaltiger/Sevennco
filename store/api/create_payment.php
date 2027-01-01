<?php
require_once __DIR__ . '/../config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['success'=>false,'message'=>'Method not allowed'], 405);
}

$productId     = (int)($_POST['product_id'] ?? 0);
$customerName  = trim($_POST['name'] ?? '');
$customerEmail = trim($_POST['email'] ?? '');
$customerPhone = trim($_POST['phone'] ?? '');
$notes         = trim($_POST['notes'] ?? '');
$paymentMethod = trim($_POST['payment_method'] ?? '');
$qty           = max(1, (int)($_POST['qty'] ?? 1));

// Validate
if (!$productId || !$customerName || !$customerEmail || !$customerPhone || !$paymentMethod) {
    jsonResponse(['success'=>false,'message'=>'Semua field wajib diisi'], 422);
}

if (!filter_var($customerEmail, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(['success'=>false,'message'=>'Format email tidak valid'], 422);
}

$allowedMethods = ['QRIS','QRISC','BRIVA','MANDIRIVA','BCAVA','BNIVA','ALFAMART','INDOMARET'];
if (!in_array($paymentMethod, $allowedMethods)) {
    jsonResponse(['success'=>false,'message'=>'Metode pembayaran tidak valid'], 422);
}

$pdo = getDB();

// Fetch product
$product = $pdo->prepare("SELECT * FROM products WHERE id=? AND status='active'");
$product->execute([$productId]);
$product = $product->fetch();

if (!$product) {
    jsonResponse(['success'=>false,'message'=>'Produk tidak ditemukan atau tidak aktif'], 404);
}

// Check stock
if ($product['stock'] !== null && $product['stock'] >= 0 && $product['stock'] < $qty) {
    jsonResponse(['success'=>false,'message'=>'Stok tidak mencukupi'], 422);
}

$amount       = (int)$product['price'] * $qty;
$merchantRef  = generateMerchantRef();

// TriPay signature
$signature = hash_hmac('sha256', TRIPAY_MERCHANT_CODE . $merchantRef . $amount, TRIPAY_PRIVATE_KEY);

// Build TriPay payload
$payload = [
    'method'         => $paymentMethod,
    'merchant_ref'   => $merchantRef,
    'amount'         => $amount,
    'customer_name'  => $customerName,
    'customer_email' => $customerEmail,
    'customer_phone' => $customerPhone,
    'order_items'    => [[
        'sku'      => 'SKU-' . $productId,
        'name'     => $product['name'],
        'price'    => (int)$product['price'],
        'quantity' => $qty,
        'product_url' => SITE_URL . '/checkout.php?product=' . $productId,
    ]],
    'callback_url'   => defined('TRIPAY_CALLBACK_URL') ? TRIPAY_CALLBACK_URL : 'https://sevenco.pro/api/tripay_callback.php',
    'return_url'     => SITE_URL . '/success.php?ref=' . $merchantRef,
    'expired_time'   => time() + (24 * 60 * 60), // 24 hours
    'signature'      => $signature,
];

// Call TriPay API (JSON Payload)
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
    jsonResponse(['success'=>false, 'message'=>'Koneksi ke TriPay Gagal: ' . $curlErr], 500);
}

$result = json_decode($response, true);

if (!$result || !isset($result['success']) || !$result['success']) {
    $errMsg = $result['message'] ?? 'Gagal membuat transaksi TriPay. Respons: ' . $response;
    error_log("TriPay API error: " . $response);
    jsonResponse(['success'=>false, 'message'=>$errMsg], 400);
}

$data       = $result['data'];
$paymentUrl = $data['checkout_url'] ?? $data['payment_url'] ?? '';
$tripayRef  = $data['reference'] ?? '';

savePendingOrder($pdo, $merchantRef, $tripayRef, $product, $qty, $amount,
                 $customerName, $customerEmail, $customerPhone, $notes, $paymentMethod);

jsonResponse(['success'=>true, 'payment_url'=>$paymentUrl, 'ref'=>$merchantRef]);


function savePendingOrder(PDO $pdo, string $merchantRef, string $tripayRef,
    array $product, int $qty, int $amount,
    string $name, string $email, string $phone, string $notes, string $method): void
{
    $stmt = $pdo->prepare("
        INSERT INTO orders
          (merchant_ref, tripay_ref, product_id, product_name, product_price,
           customer_name, customer_email, customer_phone, notes, payment_method, amount, status)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,'PENDING')
    ");
    $stmt->execute([
        $merchantRef, $tripayRef, $product['id'], $product['name'], (int)$product['price'],
        $name, $email, $phone, $notes, $method, $amount
    ]);

    // Reduce stock if limited
    if ((int)$product['stock'] >= 0) {
        $pdo->prepare("UPDATE products SET stock = MAX(0, stock - ?) WHERE id=?")
            ->execute([$qty, $product['id']]);
    }
}
