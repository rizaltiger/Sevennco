<?php
header("Content-Type: application/json");
require_once __DIR__ . '/db.php';

try {
    // Cari semua duplikat berdasarkan email dan kategori (hanya pertahankan ID pertama yang masuk)
    // Query ini akan menghapus baris yang ID-nya bukan ID terkecil untuk kombinasi email & category yang sama.
    // Pengecualian jika email kosong.
    
    $query = "
        DELETE FROM registrations 
        WHERE id NOT IN (
            SELECT MIN(id) 
            FROM registrations 
            WHERE email IS NOT NULL AND email != '' 
            GROUP BY email, category
        ) 
        AND email IS NOT NULL 
        AND email != ''
    ";
    
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    
    $deletedRows = $stmt->rowCount();
    
    echo json_encode([
        'success' => true, 
        'message' => "Berhasil membersihkan data ganda. Total $deletedRows data duplikat dihapus."
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
}
?>
