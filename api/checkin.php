<?php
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

    try {
        if (isset($data['barcode']) && !empty(trim($data['barcode']))) {
            // STEP 1: Scan Barcode (Termasuk dukungan QR individu -P1, -P2)
            $raw_barcode = trim($data['barcode']);
            $main_barcode = $raw_barcode;
            $target_participant_key = null;

            // Cek apakah kode barcode berakhiran spesifik untuk peserta (misal WKS-0001-XXXXX-P1 atau -P2)
            if (preg_match('/^(.*?)-P([0-9]+)$/i', $raw_barcode, $matches)) {
                $main_barcode = $matches[1];
                $target_participant_key = 'Peserta ' . $matches[2];
            }

            // Cari di database menggunakan kode utama ataupun kode aslinya
            $stmt = $pdo->prepare("SELECT * FROM registrations WHERE LOWER(barcode) = LOWER(:bc) OR LOWER(barcode) = LOWER(:raw_bc)");
            $stmt->bindValue(':bc', $main_barcode, PDO::PARAM_STR);
            $stmt->bindValue(':raw_bc', $raw_barcode, PDO::PARAM_STR);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$row) {
                http_response_code(404);
                echo json_encode(['success' => false, 'error' => "Tiket dengan kode '{$raw_barcode}' tidak ditemukan dalam database!"]);
                exit;
            }

            $details_arr = json_decode($row['details'], true) ?? [];
            $checkin_data = json_decode($row['checkin_data'] ?? '{}', true) ?? [];

            // Identify all individual participants in this ticket
            $participants = [];

            if ($row['category'] === 'workshop') {
                if (!empty($details_arr['Peserta 1'])) {
                    $ts = $checkin_data['Peserta 1'] ?? null;
                    $participants[] = [
                        'key' => 'Peserta 1',
                        'name' => $details_arr['Peserta 1'],
                        'is_checked_in' => !empty($ts),
                        'timestamp' => $ts
                    ];
                }
                if (!empty($details_arr['Peserta 2'])) {
                    $ts = $checkin_data['Peserta 2'] ?? null;
                    $participants[] = [
                        'key' => 'Peserta 2',
                        'name' => $details_arr['Peserta 2'],
                        'is_checked_in' => !empty($ts),
                        'timestamp' => $ts
                    ];
                }
                if (empty($participants)) {
                    $ts = $checkin_data['Peserta 1'] ?? null;
                    $participants[] = [
                        'key' => 'Peserta 1',
                        'name' => $details_arr['Instansi Sekolah'] ?? ($row['email'] ?? 'Peserta'),
                        'is_checked_in' => !empty($ts),
                        'timestamp' => $ts
                    ];
                }
            } elseif ($row['category'] === 'funrun') {
                $name = $details_arr['Nama Lengkap'] ?? ($row['email'] ?? 'Pelari');
                $ts = $checkin_data['Peserta 1'] ?? null;
                $participants[] = [
                    'key' => 'Peserta 1',
                    'name' => $name,
                    'is_checked_in' => !empty($ts),
                    'timestamp' => $ts
                ];
            } elseif ($row['category'] === 'komunitas_lari') {
                $komunitasName = $details_arr['Nama Komunitas'] ?? 'Komunitas';
                for ($i = 1; $i <= 11; $i++) {
                    $pName = $details_arr["Nama Lengkap {$i}"] ?? ($details_arr["Nama Pelari {$i}"] ?? ($details_arr["Peserta {$i}"] ?? null));
                    if (!empty($pName)) {
                        $ts = $checkin_data["Peserta {$i}"] ?? null;
                        $participants[] = [
                            'key' => "Peserta {$i}",
                            'name' => $pName . " (" . $komunitasName . ")",
                            'is_checked_in' => !empty($ts),
                            'timestamp' => $ts
                        ];
                    }
                }
            } else {
                // Futsal / Dance
                if (!empty($details_arr['Peserta 1']) || !empty($details_arr['Peserta 2'])) {
                    if (!empty($details_arr['Peserta 1'])) {
                        $ts = $checkin_data['Peserta 1'] ?? null;
                        $participants[] = [
                            'key' => 'Peserta 1',
                            'name' => $details_arr['Peserta 1'],
                            'is_checked_in' => !empty($ts),
                            'timestamp' => $ts
                        ];
                    }
                    if (!empty($details_arr['Peserta 2'])) {
                        $ts = $checkin_data['Peserta 2'] ?? null;
                        $participants[] = [
                            'key' => 'Peserta 2',
                            'name' => $details_arr['Peserta 2'],
                            'is_checked_in' => !empty($ts),
                            'timestamp' => $ts
                        ];
                    }
                } else {
                    $name = $details_arr['Nama Tim'] ?? ($details_arr['Nama Grup Dance'] ?? ($details_arr['Nama Sekolah'] ?? ($row['email'] ?? 'Tim')));
                    $ts = $checkin_data['Peserta 1'] ?? null;
                    $participants[] = [
                        'key' => 'Peserta 1',
                        'name' => $name,
                        'is_checked_in' => !empty($ts),
                        'timestamp' => $ts
                    ];
                }
            }

            // Jika QR yang di-scan secara khusus ditujukan untuk 1 orang (misal -P2), filter hasil agar di layar scanner HANYA Muncul orang tersebut!
            if ($target_participant_key !== null) {
                $filtered = array_filter($participants, function($p) use ($target_participant_key) {
                    return strcasecmp($p['key'], $target_participant_key) === 0;
                });
                if (!empty($filtered)) {
                    $participants = array_values($filtered);
                }
            }

            echo json_encode([
                'success' => true,
                'mode' => 'lookup',
                'id' => $row['id'],
                'barcode' => $raw_barcode,
                'category' => strtoupper($row['category']),
                'email' => $row['email'],
                'instansi' => $details_arr['Instansi Sekolah'] ?? ($details_arr['Asal Kota/Instansi'] ?? ($details_arr['Nama Sekolah'] ?? '-')),
                'participants' => $participants
            ]);
            exit;

        } elseif (isset($data['id']) && isset($data['participant_key'])) {
            // STEP 2: Action Check-In or Toggle for a specific participant in the registration row
            $id = intval($data['id']);
            $key = trim($data['participant_key']); // e.g. 'Peserta 1' or 'Peserta 2'

            $stmt = $pdo->prepare("SELECT id, checkin_data, details, is_checked_in FROM registrations WHERE id = :id");
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if (!$row) {
                http_response_code(404);
                echo json_encode(['success' => false, 'error' => 'Data pendaftaran tidak ditemukan']);
                exit;
            }

            $checkin_data = json_decode($row['checkin_data'] ?? '{}', true) ?? [];
            $details_arr = json_decode($row['details'], true) ?? [];

            // Determine if we are checking in or cancelling (if set_status provided or toggle)
            $is_now_checked_in = empty($checkin_data[$key]);
            if (isset($data['action']) && $data['action'] === 'cancel') {
                $is_now_checked_in = false;
            } elseif (isset($data['action']) && $data['action'] === 'checkin') {
                $is_now_checked_in = true;
            }

            $now = date('Y-m-d H:i:s');
            if ($is_now_checked_in) {
                $checkin_data[$key] = $now;
            } else {
                unset($checkin_data[$key]);
            }

            // Update backward-compatible overall status
            $overall_status = !empty($checkin_data) ? 1 : 0;
            $overall_ts = !empty($checkin_data) ? end($checkin_data) : null;

            $upd = $pdo->prepare("UPDATE registrations SET checkin_data = :cd, is_checked_in = :st, checkin_timestamp = :ts WHERE id = :id");
            $upd->execute([
                ':cd' => json_encode($checkin_data),
                ':st' => $overall_status,
                ':ts' => $overall_ts,
                ':id' => $id
            ]);

            $p_name = $details_arr[$key] ?? ($key);
            echo json_encode([
                'success' => true,
                'mode' => 'update',
                'id' => $id,
                'participant_key' => $key,
                'is_checked_in' => $is_now_checked_in,
                'timestamp' => $is_now_checked_in ? $now : null,
                'checkin_data' => $checkin_data,
                'message' => $is_now_checked_in ? "Berhasil Check-In: {$key} ({$p_name})" : "Batal Check-In: {$key} ({$p_name})"
            ]);
            exit;
        } else {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Parameter tidak valid. Diperlukan id & participant_key atau barcode.']);
            exit;
        }

    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>
