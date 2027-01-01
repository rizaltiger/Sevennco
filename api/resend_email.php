<?php
// MATIKAN SEMUA ERROR/WARNING AGAR TIDAK MERUSAK FORMAT JSON!
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

// Authentication middleware
$headers = getallheaders();
$auth = isset($headers['Authorization']) ? $headers['Authorization'] : (isset($headers['authorization']) ? $headers['authorization'] : '');

if ($auth !== 'Bearer 7co-admin-token') {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);

    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Missing ID parameter']);
        exit;
    }

    $id = intval($data['id']);

    try {
        $stmt = $pdo->prepare("SELECT * FROM registrations WHERE id = :id");
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            http_response_code(404);
            echo json_encode(['success' => false, 'error' => 'Data tidak ditemukan']);
            exit;
        }

        if (empty($row['email'])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Peserta tidak memiliki alamat email yang sah']);
            exit;
        }

        // Check if barcode exists, otherwise generate
        $barcode = $row['barcode'];
        if (empty($barcode) || $barcode === 'N/A') {
            $prefix = ($row['category'] === 'workshop') ? 'WKS-' : 'EVT-';
            $random_str = strtoupper(substr(md5($row['id'] . 'seven'), 0, 5));
            $barcode = $prefix . sprintf("%04d", $row['id']) . '-' . $random_str;
            $upd = $pdo->prepare("UPDATE registrations SET barcode = :bc WHERE id = :id");
            $upd->execute([':bc' => $barcode, ':id' => $id]);
        }

        // Extract Name
        $details_arr = json_decode($row['details'], true) ?? [];
        $participant_name = $details_arr['Instansi Sekolah'] ?? ($details_arr['Nama Lengkap'] ?? ($details_arr['Nama Ketua'] ?? ($details_arr['Peserta 1'] ?? 'Event Enthusiast')));

        $subject = "Konfirmasi Registrasi dan E-Ticket - Seven Co Sportainment";
        
        if ($row['category'] === 'workshop') {
            $nama_panitia = "Panitia Workshop Ekonomi Kreatif";
            $title_ac = "Workshop Ekonomi Kreatif: Manajemen Konser";
            $jadwal = "10 Agustus 2026, 07.45 WIB - Selesai";
            $lokasi = "Gedung MPP Nyawiji Wonogiri Lantai 2";
            $pesan = "Pendaftaran resmi instansi Anda telah diverifikasi. Di bawah ini terdapat QR Code tiket khusus untuk masing-masing peserta. Harap simpan dan tunjukkan kode milik Anda kepada petugas saat di meja registrasi.";
        } else {
            $nama_panitia = "Panitia Seven Co Sportainment";
            $cat_names = [
                'funrun'         => 'Night Fun Run',
                'komunitas_lari' => 'Night Fun Run (Komunitas)',
                'futsal'         => 'Futsal Tournament',
                'dance'          => 'Modern Dance'
            ];
            $display_cat = $cat_names[$row['category']] ?? ucwords(strtolower($row['category']));
            $title_ac = "Seven Co Sportainment Week 2026 (" . $display_cat . ")";
            $jadwal = "Jadwal resmi pertandingan akan diinfokan via WhatsApp";
            $lokasi = "GOR Giri Mandala Wonogiri";
            $pesan = "Pendaftaran dan pembayaran kompetisi Anda telah berhasil diverifikasi. Harap simpan QR Code tiket di bawah ini untuk ditunjukkan pada saat registrasi ulang di lokasi.";
        }

        $participants = [];
        if ($row['category'] === 'workshop' || !empty($details_arr['Peserta 2'])) {
            if (!empty($details_arr['Peserta 1'])) {
                $participants[] = ['key' => 'Peserta 1', 'name' => $details_arr['Peserta 1'], 'barcode' => $barcode . '-P1'];
            }
            if (!empty($details_arr['Peserta 2'])) {
                $participants[] = ['key' => 'Peserta 2', 'name' => $details_arr['Peserta 2'], 'barcode' => $barcode . '-P2'];
            }
        } elseif ($row['category'] === 'komunitas_lari') {
            for ($i = 1; $i <= 11; $i++) {
                $pName = $details_arr["Nama Lengkap {$i}"] ?? ($details_arr["Nama Pelari {$i}"] ?? ($details_arr["Peserta {$i}"] ?? null));
                if (!empty($pName)) {
                    $participants[] = ['key' => "Peserta {$i}", 'name' => $pName, 'barcode' => $barcode . "-P{$i}"];
                }
            }
        }

        if (empty($participants)) {
            $p_name = !empty($participant_name) ? $participant_name : 'Peserta';
            $bc_suffix = ($row['category'] === 'workshop' && !str_contains($barcode, '-P1')) ? $barcode . '-P1' : $barcode;
            $participants[] = ['key' => 'Peserta 1', 'name' => $p_name, 'barcode' => $bc_suffix];
        }

        // KEMBALIKAN DESAIN HTML AWAL YANG CANTIK
        $qr_cards_html = "";
        
        foreach ($participants as $p) {
            $encoded_bc = urlencode($p['barcode']);
            
            // Menggunakan QuickChart API karena kita tidak lagi mengirim lewat MailBaby (Bypass Gmail)
            $img_src = "https://quickchart.io/qr?text={$encoded_bc}&size=250&margin=2";
            
            $qr_cards_html .= "
            <div style='background-color: #f8fbfe; border: 1px solid #c8d7ee; border-left: 5px solid #1A448A; border-radius: 8px; padding: 20px; margin: 20px 0; text-align: center;'>
                <div style='font-size: 11px; font-weight: bold; color: #ffffff; background-color: #1A448A; display: inline-block; padding: 4px 12px; border-radius: 12px; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 8px;'>TIKET " . strtoupper($p['key']) . "</div>
                <h3 style='margin: 6px 0 14px 0; font-size: 18px; color: #1A448A; font-weight: bold; font-family: Arial, sans-serif;'>{$p['name']}</h3>
                <div style='padding: 10px; background: #ffffff; border: 1px solid #e2e8f0; border-radius: 8px; display: inline-block;'>
                    <img src='{$img_src}' alt='QR Code {$p['name']}' style='width: 180px; height: 180px; display: block; margin: 0 auto;' />
                </div>
                <div style='font-size: 16px; font-weight: bold; color: #1A448A; letter-spacing: 2px; margin-top: 14px; font-family: Courier New, Courier, monospace;'>{$p['barcode']}</div>
                <p style='font-size: 12px; color: #64748b; margin: 6px 0 0 0;'>Tunjukkan QR Code ini kepada panitia saat tiba di lokasi</p>
            </div>";
        }

        $info_table_html = "";
        if ($row['category'] === 'workshop') {
            $info_table_html .= "
                        <tr>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #475569; width: 32%;\">Nama Acara</td>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #1e293b;\">{$title_ac}</td>
                        </tr>
                        <tr>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #475569;\">Waktu &amp; Jadwal</td>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #1e293b;\">10 Agustus 2026, 07.45 WIB - Selesai</td>
                        </tr>
                        <tr>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #475569;\">Lokasi Kegiatan</td>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #1e293b;\">Gedung MPP Nyawiji Wonogiri Lantai 2</td>
                        </tr>";
        } elseif ($row['category'] === 'funrun' || $row['category'] === 'komunitas_lari') {
            $info_table_html .= "
                        <tr>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #475569; width: 32%;\">Nama Acara</td>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #1e293b;\">{$title_ac}</td>
                        </tr>
                        <tr>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #475569;\">Waktu &amp; Jadwal</td>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #1e293b;\">31 Oktober 2026 Pukul 18.30 &amp; Flag Off 19.15</td>
                        </tr>
                        <tr>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #475569;\">Pengambilan Racepack</td>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #1e293b;\">30 Oktober 2026 08.00 - 16.00, Tempat akan diinformasikan lebih lanjut melalui Instagram @sevenco.sportainment</td>
                        </tr>";
        } elseif ($row['category'] === 'futsal') {
            $info_table_html .= "
                        <tr>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #475569; width: 32%;\">Nama Acara</td>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #1e293b;\">{$title_ac}</td>
                        </tr>
                        <tr>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #475569;\">Waktu &amp; Jadwal</td>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #1e293b;\">31 Oktober - 1 November 2026 Pukul 07.00 - Selesai</td>
                        </tr>
                        <tr>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #475569;\">Technical Meeting</td>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #1e293b;\">Waktu dan Tempat akan diinformasikan lebih lanjut melalui Instagram @sevenco.sportainment &amp; Whatsapp Group</td>
                        </tr>";
        } elseif ($row['category'] === 'dance') {
            $info_table_html .= "
                        <tr>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #475569; width: 32%;\">Nama Acara</td>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #1e293b;\">{$title_ac}</td>
                        </tr>
                        <tr>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #475569;\">Waktu &amp; Jadwal</td>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #1e293b;\">1 November 2026, Waktu akan diinformasikan lebih lanjut melalui Instagram @sevenco.sportainment &amp; Whatsapp Group</td>
                        </tr>
                        <tr>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; font-weight: bold; color: #475569;\">Technical Meeting</td>
                            <td style=\"padding: 8px 0; border-bottom: 1px solid #e2e8f0; color: #1e293b;\">Waktu dan Tempat akan diinformasikan lebih lanjut melalui Instagram @sevenco.sportainment &amp; Whatsapp Group</td>
                        </tr>";
        }

        $body_html = "
        <div style=\"font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; background-color: #f1f5f9; padding: 20px;\">
            <div style=\"max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; border: 1px solid #cbd5e1;\">
                <div style=\"background-color: #1A448A; color: #ffffff; padding: 25px 20px; text-align: center;\">
                    <h1 style=\"margin: 0; font-size: 24px; font-weight: bold; letter-spacing: 1px;\">SEVEN<span style=\"color: #DDE618;\">&amp;</span>CO.</h1>
                    <p style=\"margin: 6px 0 0; font-size: 13px; opacity: 0.9;\">" . (($row['category'] === 'workshop') ? 'WORKSHOP EKONOMI KREATIF 2026' : 'SPORTAINMENT WEEK 2026') . "</p>
                </div>
                <div style=\"padding: 30px 25px; color: #334155; font-size: 15px; line-height: 1.6;\">
                    <p style=\"margin-top: 0;\">Halo <strong>{$participant_name}!</strong></p>
                    <p>{$pesan}</p>
                    
                    <div style=\"margin: 25px 0;\">
                        <h2 style=\"font-size: 16px; color: #1e293b; border-bottom: 2px solid #e2e8f0; padding-bottom: 8px; margin-bottom: 15px;\">Daftar Tiket dan QR Code Check-In:</h2>
                        {$qr_cards_html}
                    </div>

                    <h3 style=\"color: #1A448A; font-size: 16px; margin-bottom: 5px;\">Informasi Acara:</h3>
                    <table style=\"width: 100%; border-collapse: collapse; margin-top: 10px;\">
{$info_table_html}
                    </table>

                    <p style=\"margin-top: 25px;\">Demikian informasi ini kami sampaikan. Jika ada hal yang perlu ditanyakan, Anda dapat menghubungi layanan informasi resmi kami di Whatsapp 0813 - 2434 - 5577 (Nimda).</p>
                    <p style=\"margin-bottom: 0;\">Hormat kami,<br><strong>{$nama_panitia}</strong></p>
                </div>
            </div>
        </div>
        ";

// Set email_sent = 1
        $upd_email = $pdo->prepare("UPDATE registrations SET email_sent = 1 WHERE id = :id");
        $upd_email->execute([':id' => $id]);

        // BUAT URL GMAIL COMPOSER (BYPASS SMTP MAILBABY TOTAL)
        $gmail_url = "https://mail.google.com/mail/?view=cm&fs=1";
        $gmail_url .= "&to=" . urlencode($row['email']);
        $gmail_url .= "&su=" . urlencode($subject);

        echo json_encode([
            'success' => true,
            'message' => "Desain E-Ticket telah disalin! Silakan Paste (Ctrl+V) di kolom isi pesan Gmail Anda.",
            'gmail_url' => $gmail_url,
            'html_body' => $body_html
        ]);

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
