<?php
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

try {
    // Only fetch PAID participants
    $stmt = $pdo->query("SELECT category, details, barcode, payment_status FROM registrations WHERE UPPER(payment_status) = 'PAID' AND category IN ('funrun', 'komunitas_lari')");
    $registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $publicData = [];

    foreach ($registrations as $row) {
        $details = json_decode($row['details'], true) ?? [];
        $cat = $row['category'];
        
        if ($cat === 'funrun') {
            $name = $details['Nama Lengkap'] ?? 'Tanpa Nama';
            $size = $details['Ukuran Jersey'] ?? ($details['Ukuran Kaos'] ?? '-');
            $publicData[] = [
                'nama' => $name,
                'kategori' => 'Fun Run',
                'nomor_peserta' => $row['barcode'],
                'jersey' => $size,
                'pace' => $details['Pace'] ?? ($details['Estimasi Pace (Menit/Km)'] ?? '-')
            ];
        } else if ($cat === 'komunitas_lari') {
            // Loop 1 to 11
            $komunitasName = $details['Nama Komunitas'] ?? 'Komunitas';
            for ($i = 1; $i <= 11; $i++) {
                $pName = $details["Nama Lengkap $i"] ?? ($details["Nama Pelari $i"] ?? ($details["Peserta $i"] ?? null));
                if (!empty($pName)) {
                    $name = $pName . " (" . $komunitasName . ")";
                    $size = $details["Ukuran Jersey $i"] ?? ($details["Ukuran Kaos $i"] ?? '-');
                    $pace = $details["Pace $i"] ?? ($details['Pace'] ?? ($details['Estimasi Pace (Menit/Km)'] ?? '-'));
                    $publicData[] = [
                        'nama' => $name,
                        'kategori' => 'Komunitas Lari',
                        'nomor_peserta' => $row['barcode'] . "-$i",
                        'jersey' => $size,
                        'pace' => $pace
                    ];
                }
            }
        } else if ($cat === 'futsal') {
            $name = $details['Nama Sekolah'] ?? 'Sekolah';
            $tingkat = $details['Kategori Tim'] ?? '';
            $publicData[] = [
                'nama' => $name . " " . $tingkat,
                'kategori' => 'Futsal',
                'nomor_peserta' => $row['barcode'],
                'jersey' => '-'
            ];
        } else if ($cat === 'dance') {
            $name = $details['Nama Grup Dance'] ?? 'Grup Dance';
            $publicData[] = [
                'nama' => $name,
                'kategori' => 'Modern Dance',
                'nomor_peserta' => $row['barcode'],
                'jersey' => '-'
            ];
        }
    }

    echo json_encode(['success' => true, 'data' => $publicData]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Database error']);
}
?>
