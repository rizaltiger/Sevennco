<?php
header("Content-Type: application/json");
require_once __DIR__ . '/db.php';

// Tripay Credentials
$tripay_merchant_code = "T52852";
$tripay_api_key = "KayeiBV5Z88P7xiJ5WsBCskmyRHY1qe3xqwl5uTn";
$tripay_private_key = "Mnc1C-NLGML-inn2G-NDCHJ-XN08A";
$tripay_url = "https://tripay.co.id/api/transaction/create";
$tripay_callback_url = "https://sevenco.pro/api/tripay_callback.php";
$return_url = "https://sevenco.pro/sportainment/index.html";

try {
    $category = $_POST['category'] ?? '';
    $email = $_POST['email'] ?? '';
    $amount = (int)($_POST['amount'] ?? 0);
    $details = $_POST['details'] ?? '{}';
    $payment_channel = $_POST['payment_channel'] ?? 'manual';
    $filename = '';

    if (in_array($category, ['funrun', 'komunitas_lari'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'status' => 'error', 'message' => 'Mohon maaf, pendaftaran Night Fun Run dan Komunitas Lari telah ditutup.']);
        exit;
    }

    if (!empty($email) && $category !== 'tenant') {
        $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE email = ? AND category = ?");
        $stmt_check->execute([$email, $category]);
        if ($stmt_check->fetchColumn() > 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Email ini sudah terdaftar untuk kategori tersebut.']);
            exit;
        }
    }

    if ($payment_channel === 'manual' && $amount > 0) {
        if (!isset($_FILES['proof']) || $_FILES['proof']['error'] !== UPLOAD_ERR_OK) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Gagal mengunggah file bukti transfer.']);
            exit;
        }
        $file = $_FILES['proof'];
        $allowed_extensions = ['png', 'jpg', 'jpeg'];
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($file_ext, $allowed_extensions)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Format file tidak diizinkan. Hanya menerima JPG/PNG.']);
            exit;
        }
        $upload_dir = dirname(__DIR__) . '/uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9_\.-]/', '_', basename($file['name']));
        if (!move_uploaded_file($file['tmp_name'], $upload_dir . $filename)) {
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan file di server.']);
            exit;
        }
    } else if ($category === 'workshop') {
        $amount = 0;
    }

    $prefix = ($category === 'workshop') ? 'WKS-' : 'EVT-';
    $random_str = strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
    $barcode = $prefix . date('His') . $random_str;
    
    $details_arr = json_decode($details, true) ?? [];
    $participant_name = $details_arr['Nama Lengkap'] ?? ($details_arr['Nama Kapten'] ?? ($details_arr['Nama Brand'] ?? ($details_arr['Nama PIC'] ?? 'Peserta')));
    $phone = $details_arr['No WhatsApp'] ?? '08111111111';
    if (substr($phone, 0, 1) === '0') $phone = '62' . substr($phone, 1);
    
    $regarmarket_username = $details_arr['regarmarket_username'] ?? ($details_arr['Contoh: pelari_wonogiri'] ?? null);

    $customerEmail = $email ? $email : 'marketing@sevenco.pro';

    $payment_status = ($payment_channel === 'manual') ? 'PAID' : 'UNPAID';
    
    // Check if voucher was used to make amount 0
    $voucher_used = $details_arr['Kode Voucher'] ?? null;
    
    if ($amount == 0 && $category !== 'workshop') {
        if (!empty($voucher_used)) {
            $payment_status = 'PAID';
        } else {
            $payment_status = 'WAITING_LIST';
        }
    }
    
    // Prevent duplicate booth booking for tenants
    if ($category === 'tenant' && isset($details_arr['Pilihan Booth'])) {
        $booth = $details_arr['Pilihan Booth'];
        $searchBooth = '"Pilihan Booth":"' . $booth . '"';
        $stmtCheck = $pdo->prepare("SELECT COUNT(*) FROM registrations WHERE category = 'tenant' AND details LIKE ?");
        $stmtCheck->execute(['%' . $searchBooth . '%']);
        if ($stmtCheck->fetchColumn() > 0) {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Booth ' . $booth . ' sudah dipesan oleh tenant lain. Silakan refresh halaman dan pilih booth lain.']);
            exit;
        }
    }

    $duitku_reference = '';
    $paymentUrl = '';

    $stmt = $pdo->prepare("INSERT INTO registrations (category, email, details, amount, proof_file, barcode, is_checked_in, payment_status, duitku_reference, regarmarket_username) VALUES (?, ?, ?, ?, ?, ?, 0, ?, ?, ?)");
    $stmt->execute([$category, $email, $details, $amount, $filename, $barcode, $payment_status, $duitku_reference, $regarmarket_username]);
    $registration_id = $pdo->lastInsertId();

    if (in_array(strtoupper($payment_channel), ['QRIS', 'BCAVA', 'BRIVA', 'MANDIRIVA', 'BNIVA', 'ALFAMART', 'INDOMARET', 'OVO']) && $amount > 0) {
        $merchantRef = "EVT-" . $registration_id . "-" . time();
        $productDetails = "Pendaftaran " . strtoupper($category) . " Sportainment Week";
        
        $data = [
            'method'         => strtoupper($payment_channel),
            'merchant_ref'   => $merchantRef,
            'amount'         => $amount,
            'customer_name'  => $participant_name,
            'customer_email' => $customerEmail,
            'customer_phone' => $phone,
            'order_items'    => [
                [
                    'sku'      => strtoupper($category) . '-01',
                    'name'     => $productDetails,
                    'price'    => $amount,
                    'quantity' => 1
                ]
            ],
            'callback_url'   => $tripay_callback_url,
            'return_url'     => $return_url,
            'expired_time'   => (time() + (24 * 60 * 60)),
            'signature'      => hash_hmac('sha256', $tripay_merchant_code . $merchantRef . $amount, $tripay_private_key)
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $tripay_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_MAXREDIRS, 10);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $tripay_api_key,
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
        
        $response = curl_exec($ch);
        $curl_error = curl_error($ch);
        curl_close($ch);
        
        if ($response === false) {
            $pdo->exec("DELETE FROM registrations WHERE id = $registration_id");
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'CURL Error: ' . $curl_error]);
            exit;
        }

        $result = json_decode($response, true);
        
        if ($result === null) {
            $pdo->exec("DELETE FROM registrations WHERE id = $registration_id");
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Invalid Response: ' . $response]);
            exit;
        }
        
        if (isset($result['success']) && $result['success'] == true) {
            $paymentUrl = $result['data']['checkout_url'];
            $tripayRef = $result['data']['reference'];
            $stmt_update = $pdo->prepare("UPDATE registrations SET duitku_reference = ? WHERE id = ?");
            $stmt_update->execute([$tripayRef, $registration_id]);
        } else {
            $pdo->exec("DELETE FROM registrations WHERE id = $registration_id");
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Gagal membuat tagihan Tripay. Full Response: ' . $response]);
            exit;
        }
    }

    echo json_encode([
        'status' => 'success',
        'success' => true, 
        'message' => 'Pendaftaran berhasil disimpan!',
        'paymentUrl' => $paymentUrl
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan server: ' . $e->getMessage()]);
}
?>
