<?php
// api/db.php

// Define the database path
$db_file = __DIR__ . '/registrations.sqlite';

try {
    // Create (connect to) SQLite database in file
    $pdo = new PDO('sqlite:' . $db_file);
    // Set errormode to exceptions
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create table if it doesn't exist
    $query = "
        CREATE TABLE IF NOT EXISTS registrations (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            category TEXT NOT NULL,
            email TEXT,
            details TEXT NOT NULL,
            amount INTEGER NOT NULL,
            proof_file TEXT NOT NULL,
            timestamp DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ";
    $pdo->exec($query);

    // Create attendees table for Lucky Draw / QR Scan
    $queryAttendees = "
        CREATE TABLE IF NOT EXISTS attendees (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nama TEXT NOT NULL,
            asal_sekolah TEXT NOT NULL,
            nomor_hp TEXT NOT NULL,
            timestamp DATETIME DEFAULT CURRENT_TIMESTAMP
        )
    ";
    $pdo->exec($queryAttendees);

    // MIGRATION: Check and add new columns for barcode ticketing and check-in status
    $cols = [];
    $colQuery = $pdo->query("PRAGMA table_info(registrations)");
    while ($row = $colQuery->fetch(PDO::FETCH_ASSOC)) {
        $cols[] = $row['name'];
    }

    if (!in_array('barcode', $cols)) {
        $pdo->exec("ALTER TABLE registrations ADD COLUMN barcode TEXT DEFAULT NULL");
        $oldRows = $pdo->query("SELECT id, category FROM registrations WHERE barcode IS NULL")->fetchAll(PDO::FETCH_ASSOC);
        foreach ($oldRows as $r) {
            $prefix = ($r['category'] === 'workshop') ? 'WKS-' : 'EVT-';
            $random_str = strtoupper(substr(md5($r['id'] . 'seven'), 0, 5));
            $code = $prefix . sprintf("%04d", $r['id']) . '-' . $random_str;
            $pdo->exec("UPDATE registrations SET barcode = '{$code}' WHERE id = {$r['id']}");
        }
    }
    if (!in_array('email_sent', $cols)) {
        $pdo->exec("ALTER TABLE registrations ADD COLUMN email_sent INTEGER DEFAULT 0");
    }
    if (!in_array('is_checked_in', $cols)) {
        $pdo->exec("ALTER TABLE registrations ADD COLUMN is_checked_in INTEGER DEFAULT 0");
    }
    if (!in_array('checkin_timestamp', $cols)) {
        $pdo->exec("ALTER TABLE registrations ADD COLUMN checkin_timestamp TEXT DEFAULT NULL");
    }
    // New column for per-participant checkin tracking: JSON mapping participant names/indices to timestamp
    if (!in_array('checkin_data', $cols)) {
        $pdo->exec("ALTER TABLE registrations ADD COLUMN checkin_data TEXT DEFAULT '{}'");
    }
    // Duitku columns
    if (!in_array('payment_status', $cols)) {
        $pdo->exec("ALTER TABLE registrations ADD COLUMN payment_status TEXT DEFAULT 'PAID'");
    }
    if (!in_array('duitku_reference', $cols)) {
        $pdo->exec("ALTER TABLE registrations ADD COLUMN duitku_reference TEXT DEFAULT NULL");
    }

} catch (PDOException $e) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Database connection failed: ' . $e->getMessage()]);
    exit;
}

// PHPMailer classes
require_once __DIR__ . '/PHPMailer/Exception.php';
require_once __DIR__ . '/PHPMailer/PHPMailer.php';
require_once __DIR__ . '/PHPMailer/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Function to send email using PHPMailer (ULTIMATE PLAIN TEXT TEST - Isolating MailBaby Blacklist)
function send_real_email($to_email, $category, $barcode = 'N/A', $participant_name = 'Peserta', $details_arr = []) {
    @ini_set('display_errors', 0);
    
    $mail = new PHPMailer(true);

    // Subject yang sangat sederhana agar tidak memicu filter kata kunci
    $subject = "Pesan Informasi dari Seven Co";
    
    if ($category === 'workshop') {
        $nama_panitia = "Tim Acara";
        $title_ac = "Workshop Ekonomi Kreatif";
    } else {
        $nama_panitia = "Tim Acara";
        $title_ac = "Sportainment Week 2026";
    }

    $participants = [];
    if ($category === 'workshop' || !empty($details_arr['Peserta 2'])) {
        if (!empty($details_arr['Peserta 1'])) {
            $participants[] = ['key' => 'P1', 'name' => $details_arr['Peserta 1'], 'barcode' => $barcode . '-P1'];
        }
        if (!empty($details_arr['Peserta 2'])) {
            $participants[] = ['key' => 'P2', 'name' => $details_arr['Peserta 2'], 'barcode' => $barcode . '-P2'];
        }
    }

    if (empty($participants)) {
        $p_name = !empty($participant_name) ? $participant_name : 'Peserta';
        $bc_suffix = ($category === 'workshop' && !str_contains($barcode, '-P1')) ? $barcode . '-P1' : $barcode;
        $participants[] = ['key' => 'P1', 'name' => $p_name, 'barcode' => $bc_suffix];
    }

    $body_plain = "Halo {$participant_name},\n\n";
    $body_plain .= "Terima kasih telah mendaftar di acara {$title_ac}.\n\n";
    $body_plain .= "Untuk melihat dan mengunduh QR Code tiket Anda, silakan buka tautan di bawah ini:\n\n";
    
    foreach ($participants as $p) {
        $encoded_bc = urlencode($p['barcode']);
        // Tautan langsung ke gambar statis
        $body_plain .= "- Tiket {$p['name']}: https://sevenco.pro/api/qr-ticket-{$encoded_bc}.png\n";
    }

    $body_plain .= "\nHarap simpan tautan tersebut untuk ditunjukkan kepada petugas.\n\n";
    $body_plain .= "Salam,\n{$nama_panitia}";

    try {
        $mail->CharSet    = 'UTF-8';
        // HANYA PLAIN TEXT! Tidak ada HTML sama sekali.
        $mail->isSMTP();
        $mail->Timeout    = 5; 
        
        $mail->Host       = 'localhost';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'marketing@sevenco.pro';
        $mail->Password   = 'Wonogiri_321';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        $mail->SMTPOptions = array(
            'ssl' => array(
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true
            )
        );

        $mail->Hostname = 'sevenco.pro';
        $mail->Sender   = 'marketing@sevenco.pro'; 
        $mail->XMailer  = ''; 
        
        $mail->setFrom('marketing@sevenco.pro', 'Seven Co');
        $mail->addReplyTo('marketing@sevenco.pro', 'Seven Co');
        $mail->addAddress($to_email, $participant_name);

        $mail->isHTML(false); // MEMATIKAN HTML TOTAL
        $mail->Subject = $subject;
        $mail->Body    = $body_plain; // Body hanya plain text

        $mail->send();
        return true;
    } catch (Exception $e) {
        $errorMsg = !empty($mail->ErrorInfo) ? $mail->ErrorInfo : $e->getMessage();
        error_log("SMTP Gagal: {$errorMsg}");
        return "SMTP Gagal ({$errorMsg})";
    }
}
?>
