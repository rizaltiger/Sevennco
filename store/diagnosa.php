<?php
// Pastikan error selalu keluar ke layar
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "<h2>Diagnosa Sevenco Store</h2>";

// 1. Cek Ekstensi
echo "<b>1. PHP Extensions:</b><br>";
echo "- PDO: " . (extension_loaded('pdo') ? '✅ Aktif' : '❌ Mati') . "<br>";
echo "- SQLite3 / PDO SQLite: " . (in_array('sqlite', PDO::getAvailableDrivers()) ? '✅ Aktif' : '❌ Mati (Harus diaktifkan di cPanel)') . "<br>";
echo "- cURL: " . (extension_loaded('curl') ? '✅ Aktif' : '❌ Mati') . "<br><br>";

// 2. Cek File & Permission
echo "<b>2. Database & Folder:</b><br>";
$dbDir = __DIR__ . '/db';
$dbFile = $dbDir . '/store.db';
echo "- Folder db ada: " . (is_dir($dbDir) ? '✅ Ada' : '❌ Belum dibuat') . "<br>";
echo "- Folder db writable: " . (is_writable($dbDir) ? '✅ Bisa ditulisi (OK)' : '❌ Tidak bisa ditulisi (Permission tolak)') . "<br>";
echo "- File store.db ada: " . (file_exists($dbFile) ? '✅ Ada' : '❌ Belum ada') . "<br>";
if (file_exists($dbFile)) {
    echo "- File store.db writable: " . (is_writable($dbFile) ? '✅ Writable' : '❌ Read-only') . "<br>";
}
echo "<br>";

// 3. Test Koneksi SQLite
echo "<b>3. Test Koneksi Database SQLite:</b><br>";
try {
    $pdo = new PDO('sqlite:' . $dbFile);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $count = $pdo->query("SELECT count(*) FROM products")->fetchColumn();
    echo "✅ Berhasil koneksi! Jumlah produk ditemukan: <b>" . $count . "</b><br>";
} catch (Exception $e) {
    echo "<span style='color:red;'>❌ Gagal konek SQLite: " . htmlspecialchars($e->getMessage()) . "</span><br>";
}

echo "<br><hr>";
echo "<p>Jika halaman ini terbuka normal dan hijau semua, berarti index.php siap dibuka!</p>";
