<?php
header("Content-Type: application/json");
require_once __DIR__ . '/db.php';

// Semua booth yang tersedia
$allBooths = ['A1', 'A2', 'A3', 'A4', 'A5', 'A6'];

// Cari booth yang sudah dipesan di tabel registrations dengan kategori 'tenant'
$stmt = $pdo->query("SELECT details FROM registrations WHERE category = 'tenant'");
$registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);

$bookedBooths = [];
foreach ($registrations as $row) {
    $details = json_decode($row['details'], true);
    if (isset($details['Pilihan Booth'])) {
        $bookedBooths[] = $details['Pilihan Booth'];
    }
}

$availableBooths = array_values(array_diff($allBooths, $bookedBooths));

echo json_encode([
    'all' => $allBooths,
    'booked' => $bookedBooths,
    'available' => $availableBooths
]);
?>
