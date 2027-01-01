<?php
// Report errors cleanly for debugging if needed
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);
define('TRIPAY_MERCHANT_CODE', 'T52852');
define('TRIPAY_API_KEY', 'KayeiBV5Z88P7xiJ5WsBCskmyRHY1qe3xqwl5uTn');
define('TRIPAY_PRIVATE_KEY', 'Mnc1C-NLGML-inn2G-NDCHJ-XN08A');
define('TRIPAY_API_URL', 'https://tripay.co.id/api');
define('SITE_URL', 'https://sevenco.pro/store');
define('TRIPAY_CALLBACK_URL', 'https://sevenco.pro/api/tripay_callback.php');
define('WA_NUMBER', '081324345577');
define('INSTAGRAM_URL', 'https://www.instagram.com/seven.co.pro/');
define('ADMIN_USER', 'admin');
define('ADMIN_PASS', 'se7ennco');
define('DB_PATH', __DIR__ . '/db/store.db');

function getDB(): PDO {
    $dbPath = DB_PATH;
    $dbDir  = dirname($dbPath);
    if (!is_dir($dbDir)) {
        @mkdir($dbDir, 0777, true);
    }
    if (file_exists($dbPath)) {
        @chmod($dbPath, 0666);
    }
    $initNeeded = !file_exists($dbPath);
    
    try {
        $pdo = new PDO('sqlite:' . $dbPath);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        @$pdo->exec('PRAGMA journal_mode=WAL');
        if ($initNeeded && file_exists(__DIR__ . '/db/init.sql')) {
            $sql = file_get_contents(__DIR__ . '/db/init.sql');
            $pdo->exec($sql);
        }
    } catch (PDOException $e) {
        die('<div style="font-family:sans-serif;padding:30px;max-width:600px;margin:50px auto;border:1px solid #E5E7EB;border-radius:12px;background:#FFF5F5;color:#991B1B;">' .
            '<h2 style="margin:0 0 10px 0;">Database Error</h2>' .
            '<p style="margin:0 0 10px 0;">Gagal mengakses database SQLite. Pastikan permission folder <code>store/db/</code> adalah <strong>755</strong> atau <strong>777</strong>.</p>' .
            '<p style="font-size:12px;color:#7F1D1D;background:#FEE2E2;padding:10px;border-radius:6px;font-family:monospace;">' . htmlspecialchars($e->getMessage()) . '</p>' .
            '</div>');
    }
    
    // Migrations check
    try {
        $pdo->query("SELECT sort_order FROM products LIMIT 1");
    } catch (Exception $e) {
        $pdo->exec("ALTER TABLE products ADD COLUMN sort_order INTEGER DEFAULT 0");
    }
    try {
        $pdo->query("SELECT icon FROM categories LIMIT 1");
    } catch (Exception $e) {
        $pdo->exec("CREATE TABLE IF NOT EXISTS categories (
          id INTEGER PRIMARY KEY AUTOINCREMENT,
          slug TEXT UNIQUE NOT NULL,
          name TEXT NOT NULL,
          icon TEXT DEFAULT 'package',
          created_at DATETIME DEFAULT CURRENT_TIMESTAMP
        )");
        $pdo->exec("INSERT OR IGNORE INTO categories (slug, name, icon) VALUES
          ('digital', 'Digital', 'laptop'),
          ('service', 'Service', 'sparkles'),
          ('physical', 'Physical', 'package')");
    }
    try {
        $pdo->query("SELECT file_url FROM products LIMIT 1");
    } catch (Exception $e) {
        $pdo->exec("ALTER TABLE products ADD COLUMN file_url TEXT");
    }
    try {
        $pdo->query("SELECT email_sent FROM orders LIMIT 1");
    } catch (Exception $e) {
        $pdo->exec("ALTER TABLE orders ADD COLUMN email_sent INTEGER DEFAULT 0");
    }

    return $pdo;
}

function formatRupiah(int $amount): string {
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

function generateMerchantRef(): string {
    return 'SC' . date('Ymd') . strtoupper(substr(uniqid(), -6));
}

function jsonResponse(array $data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function requireAdmin(): void {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['admin_logged_in'])) {
        header('Location: ' . SITE_URL . '/dashboard/login.php');
        exit;
    }
}

function sendDeliveryEmail(PDO $pdo, array $order): bool {
    if ($order['status'] !== 'PAID') return false;
    if (!empty($order['email_sent'])) return true;

    $stmt = $pdo->prepare('SELECT file_url, name FROM products WHERE id = ?');
    $stmt->execute([$order['product_id']]);
    $prod = $stmt->fetch();
    $fileUrl = $prod['file_url'] ?? '';

    $to = $order['customer_email'];
    $subject = 'Pesanan Berhasil: ' . $order['product_name'] . ' - Seven&co Creative Hub';

    $downloadSection = '';
    if (!empty($fileUrl)) {
        $downloadSection = '
        <div style="margin: 25px 0; padding: 20px; background: #EEF2FF; border-radius: 12px; border: 1px solid #C7D2FE; text-align: center;">
            <h3 style="margin: 0 0 10px 0; color: #1E3A8A; font-size: 18px;">Link Akses Produk Anda:</h3>
            <p style="margin: 0 0 15px 0; color: #4B5563; font-size: 14px;">Klik tombol di bawah ini untuk mengunduh / mengakses produk digital Anda:</p>
            <a href="' . htmlspecialchars($fileUrl) . '" style="display: inline-block; padding: 12px 28px; background: #1A448A; color: #FFFFFF; font-weight: 700; text-decoration: none; border-radius: 8px; font-size: 15px;">🚀 Akses Produk Sekarang</a>
            <p style="margin: 12px 0 0 0; color: #9CA3AF; font-size: 12px;">Simpan link ini baik-baik. Jangan dibagikan ke orang lain.</p>
        </div>';
    } else {
        $downloadSection = '
        <div style="margin: 25px 0; padding: 20px; background: #F3F4F6; border-radius: 12px; text-align: center;">
            <p style="margin: 0; color: #374151; font-size: 14px;">Terima kasih atas pesanan Anda. Tim Seven&co akan segera memproses layanan ini dan menghubungi Anda via WhatsApp (' . htmlspecialchars($order['customer_phone']) . ').</p>
        </div>';
    }

    $message = '<!DOCTYPE html>
    <html>
    <head><meta charset="UTF-8"></head>
    <body style="font-family: -apple-system, BlinkMacSystemFont, \'Segoe UI\', Roboto, Helvetica, Arial, sans-serif; background: #F9FAFB; padding: 30px 15px; margin: 0;">
        <div style="max-width: 580px; margin: 0 auto; background: #FFFFFF; border-radius: 16px; border: 1px solid #E5E7EB; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.05);">
            <div style="background: #1A448A; padding: 25px; text-align: center;">
                <img src="https://sevenco.pro/logo.png" alt="Seven&co" style="height: 48px; max-width: 180px; object-fit: contain; margin-bottom: 8px;">
                <h2 style="color: #FFFFFF; margin: 0; font-size: 20px; font-weight: 800;">Pembayaran Berhasil!</h2>
            </div>
            <div style="padding: 30px 25px;">
                <p style="font-size: 15px; color: #111827; margin: 0 0 15px 0;">Halo <strong>' . htmlspecialchars($order['customer_name']) . '</strong>,</p>
                <p style="font-size: 14px; color: #4B5563; line-height: 1.6; margin: 0 0 20px 0;">Terima kasih telah berbelanja di <strong>Seven&co Creative Hub</strong>. Pembayaran Anda untuk pesanan <code>#' . htmlspecialchars($order['merchant_ref']) . '</code> telah terverifikasi lunas.</p>
                
                <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
                    <tr style="border-bottom: 1px solid #F3F4F6;">
                        <td style="padding: 10px 0; color: #6B7280; font-size: 14px;">Produk</td>
                        <td style="padding: 10px 0; text-align: right; font-weight: 600; color: #111827; font-size: 14px;">' . htmlspecialchars($order['product_name']) . '</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #F3F4F6;">
                        <td style="padding: 10px 0; color: #6B7280; font-size: 14px;">Total Bayar</td>
                        <td style="padding: 10px 0; text-align: right; font-weight: 700; color: #1A448A; font-size: 15px;">' . formatRupiah((int)$order['amount']) . '</td>
                    </tr>
                    <tr style="border-bottom: 1px solid #F3F4F6;">
                        <td style="padding: 10px 0; color: #6B7280; font-size: 14px;">Metode</td>
                        <td style="padding: 10px 0; text-align: right; color: #374151; font-size: 14px;">' . htmlspecialchars($order['payment_method']) . '</td>
                    </tr>
                </table>

                ' . $downloadSection . '

                <div style="margin-top: 30px; padding-top: 20px; border-top: 1px solid #F3F4F6; text-align: center; color: #9CA3AF; font-size: 13px;">
                    <p style="margin: 0 0 8px 0;">Butuh bantuan? Hubungi CS kami di WhatsApp: <a href="https://wa.me/6281324345577" style="color: #1A448A; text-decoration: none; font-weight: 600;">081324345577</a></p>
                    <p style="margin: 0;">&copy; ' . date('Y') . ' Seven&co Creative Hub &bull; sevenco.pro</p>
                </div>
            </div>
        </div>
    </body>
    </html>';

    $headers  = "MIME-Version: 1.0
";
    $headers .= "Content-type: text/html; charset=UTF-8
";
    $headers .= "From: Seven&co Creative Hub <noreply@sevenco.pro>
";
    $headers .= "Reply-To: support@sevenco.pro
";
    $headers .= "X-Mailer: PHP/" . phpversion();

    $sent = @mail($to, $subject, $message, $headers);
    if ($sent) {
        $pdo->prepare('UPDATE orders SET email_sent = 1 WHERE id = ?')->execute([$order['id']]);
    }
    return (bool)$sent;
}
