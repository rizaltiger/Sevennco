<?php
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'] ?? '';
    $asal_sekolah = $_POST['asal_sekolah'] ?? '';
    $nomor_hp = $_POST['nomor_hp'] ?? '';

    if (empty($nama) || empty($asal_sekolah) || empty($nomor_hp)) {
        echo json_encode(['success' => false, 'message' => 'Semua kolom wajib diisi.']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO attendees (nama, asal_sekolah, nomor_hp) VALUES (?, ?, ?)");
        $stmt->execute([$nama, $asal_sekolah, $nomor_hp]);
        
        echo json_encode(['success' => true, 'message' => 'Data berhasil disimpan.']);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan data: ' . $e->getMessage()]);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'DELETE' || ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_GET['action']) && $_GET['action'] === 'delete')) {
    // Delete data
    $data = json_decode(file_get_contents("php://input"), true) ?? [];
    $id = $data['id'] ?? null;
    $deleteAll = $data['delete_all'] ?? false;

    try {
        if ($deleteAll) {
            $pdo->exec("DELETE FROM attendees");
            echo json_encode(['success' => true, 'message' => 'Semua data berhasil dihapus.']);
        } else if ($id) {
            $stmt = $pdo->prepare("DELETE FROM attendees WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'message' => 'Data berhasil dihapus.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'ID tidak ditemukan.']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus data: ' . $e->getMessage()]);
    }
} else if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    try {
        $stmt = $pdo->query("SELECT * FROM attendees ORDER BY id DESC");
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode(['success' => true, 'data' => $data]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Gagal memuat data: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
