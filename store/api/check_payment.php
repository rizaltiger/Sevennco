<?php
require_once __DIR__ . '/../config.php';

$ref = trim($_GET['ref'] ?? '');
if (!$ref) {
    jsonResponse(['success'=>false,'message'=>'ref required'], 400);
}

$pdo   = getDB();
$order = $pdo->prepare("SELECT * FROM orders WHERE merchant_ref = ? LIMIT 1");
$order->execute([$ref]);
$order = $order->fetch();

if (!$order) {
    jsonResponse(['success'=>false,'message'=>'Order not found'], 404);
}

// If PAID or FAILED, return cached status immediately
if (in_array($order['status'], ['PAID', 'FAILED'])) {
    jsonResponse([
        'success' => true,
        'status'  => $order['status'],
        'ref'     => $order['merchant_ref'],
        'amount'  => $order['amount'],
        'paid_at' => $order['paid_at'],
    ]);
}

// If PENDING, re-check with TriPay API (optional live check)
if ($order['tripay_ref'] && !str_starts_with($order['tripay_ref'], 'DEMO-')) {
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL            => TRIPAY_API_URL . '/transaction/detail?reference=' . urlencode($order['tripay_ref']),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . TRIPAY_API_KEY],
        CURLOPT_TIMEOUT        => 10,
    ]);
    $resp    = curl_exec($ch);
    $curlErr = curl_error($ch);
    curl_close($ch);

    if (!$curlErr && $resp) {
        $data = json_decode($resp, true);
        if (isset($data['data']['status'])) {
            $map = [
                'PAID'    => 'PAID',
                'UNPAID'  => 'PENDING',
                'FAILED'  => 'FAILED',
                'EXPIRED' => 'FAILED',
            ];
            $newStatus = $map[$data['data']['status']] ?? 'PENDING';
            if ($newStatus !== 'PENDING') {
                $paidAt = isset($data['data']['paid_at']) ? date('Y-m-d H:i:s', $data['data']['paid_at']) : null;
                $pdo->prepare("UPDATE orders SET status=?, paid_at=? WHERE merchant_ref=?")
                    ->execute([$newStatus, $paidAt, $ref]);
                $order['status']  = $newStatus;
                $order['paid_at'] = $paidAt;
            }
        }
    }
}

jsonResponse([
    'success' => true,
    'status'  => $order['status'],
    'ref'     => $order['merchant_ref'],
    'amount'  => $order['amount'],
    'paid_at' => $order['paid_at'],
]);
