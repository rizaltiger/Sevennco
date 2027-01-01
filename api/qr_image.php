<?php
// 100% Local First-Party QR Code Generator (Zero outbound network connections, zero redirects)
// Ini adalah kunci mutlak untuk menghindari blokir 'Quishing' dari Rspamd MailBaby!
require_once __DIR__ . '/qrlib.php';

if (!isset($_GET['code']) || empty(trim($_GET['code']))) {
    http_response_code(400);
    exit('Missing barcode parameter');
}

$code = trim($_GET['code']);
// Sanitize code to alphanumeric and hyphens only for security
$code = preg_replace('/[^A-Za-z0-9\-]/', '', $code);

header('Content-Type: image/png');
header('Cache-Control: public, max-age=604800'); // Cache 7 hari agar cepat lada pembukaan email

// Generate and output PNG QR Code directly to output buffer (size 6, margin 2, error correction M)
QRcode::png($code, false, QR_ECLEVEL_M, 6, 2);
exit;
?>
