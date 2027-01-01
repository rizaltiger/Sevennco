<?php
header("Content-Type: application/json");
require_once __DIR__ . '/db.php';

// Check Authorization header
$headers = getallheaders();
$auth = isset($headers['Authorization']) ? $headers['Authorization'] : (isset($headers['authorization']) ? $headers['authorization'] : '');

if ($auth !== 'Bearer 7co-admin-token') {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

try {
    $stmt = $pdo->query("SELECT * FROM registrations ORDER BY timestamp DESC");
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $result = [];
    foreach ($rows as $row) {
        $details = json_decode($row['details'], true) ?? [];
        $checkin_data = json_decode($row['checkin_data'] ?? '{}', true) ?? [];
        
        // Backward compatibility: If older row had is_checked_in = 1 but checkin_data is empty, initialize it for participant(s)
        if (empty($checkin_data) && !empty($row['is_checked_in']) && intval($row['is_checked_in']) === 1) {
            if ($row['category'] === 'workshop') {
                if (!empty($details['Peserta 1'])) $checkin_data['Peserta 1'] = $row['checkin_timestamp'] ?? 'Sudah Hadir';
                if (!empty($details['Peserta 2'])) $checkin_data['Peserta 2'] = $row['checkin_timestamp'] ?? 'Sudah Hadir';
            } else if ($row['category'] === 'komunitas_lari') {
                for ($i = 1; $i <= 11; $i++) {
                    $checkin_data["Peserta {$i}"] = $row['checkin_timestamp'] ?? 'Sudah Hadir';
                }
            } else {
                $checkin_data['Peserta'] = $row['checkin_timestamp'] ?? 'Sudah Hadir';
            }
        }

        $result[] = [
            'id' => $row['id'],
            'category' => $row['category'],
            'email' => $row['email'],
            'details' => $details,
            'amount' => $row['amount'],
            'proof_file' => $row['proof_file'],
            'timestamp' => $row['timestamp'],
            'barcode' => $row['barcode'] ?? 'N/A',
            'is_checked_in' => intval($row['is_checked_in'] ?? 0),
            'checkin_timestamp' => $row['checkin_timestamp'] ?? null,
            'email_sent' => intval($row['email_sent'] ?? 0),
            'checkin_data' => $checkin_data,
            'payment_status' => $row['payment_status'] ?? 'PAID (Lama)',
            'duitku_reference' => $row['duitku_reference'] ?? null,
            'regarmarket_username' => $row['regarmarket_username'] ?? null
        ];
    }

    echo json_encode(['success' => true, 'data' => $result]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
}
?>
