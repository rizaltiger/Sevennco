<?php
// api.php - Backend JSON API for Seven&Co Tour Portal
require_once __DIR__ . '/helpers.php';

header('Content-Type: application/json; charset=utf-8');

$action = $_GET['action'] ?? $_POST['action'] ?? '';

// Check if request is JSON body
$rawInput = file_get_contents('php://input');
$bodyData = [];
if (!empty($rawInput)) {
    $decoded = json_decode($rawInput, true);
    if (is_array($decoded)) {
        $bodyData = $decoded;
        if (empty($action) && isset($bodyData['action'])) {
            $action = $bodyData['action'];
        }
    }
}

switch ($action) {
    case 'admin_login':
        $username = trim($_POST['username'] ?? $bodyData['username'] ?? '');
        $password = trim($_POST['password'] ?? $bodyData['password'] ?? '');
        
        if ($username === 'admin' && $password === 'se7ennco') {
            $_SESSION['sevenco_admin_logged_in'] = true;
            json_response(['success' => true, 'message' => 'Login berhasil']);
        } else {
            json_response(['success' => false, 'message' => 'Username atau password salah!'], 401);
        }
        break;

    case 'admin_logout':
        unset($_SESSION['sevenco_admin_logged_in']);
        json_response(['success' => true, 'message' => 'Logout berhasil']);
        break;

    case 'verify_event_password':
        $slug = trim($_POST['slug'] ?? $bodyData['slug'] ?? '');
        $password = trim($_POST['password'] ?? $bodyData['password'] ?? '');
        
        $event = load_event($slug);
        if (!$event) {
            json_response(['success' => false, 'message' => 'Event tidak ditemukan'], 404);
        }
        
        $expected = $event['password'] ?? 'cikal2026';
        if (empty($expected) || strtolower($password) === strtolower($expected)) {
            if (!isset($_SESSION['unlocked_events'])) {
                $_SESSION['unlocked_events'] = [];
            }
            $_SESSION['unlocked_events'][$slug] = true;
            json_response(['success' => true, 'message' => 'Password benar']);
        } else {
            json_response(['success' => false, 'message' => 'Password salah, silakan coba lagi'], 403);
        }
        break;

    case 'save_event':
        if (!is_admin_logged_in()) {
            json_response(['success' => false, 'message' => 'Akses ditolak. Silakan login sebagai admin.'], 401);
        }
        
        $eventData = $bodyData['event'] ?? $_POST['event'] ?? null;
        if (is_string($eventData)) {
            $eventData = json_decode($eventData, true);
        }
        
        if (!$eventData || empty($eventData['slug'])) {
            json_response(['success' => false, 'message' => 'Data event tidak valid'], 400);
        }
        
        $slug = $eventData['slug'];
        if (save_event($slug, $eventData)) {
            json_response(['success' => true, 'message' => 'Event berhasil disimpan!', 'slug' => $slug]);
        } else {
            json_response(['success' => false, 'message' => 'Gagal menyimpan data ke server'], 500);
        }
        break;

    case 'create_event':
        if (!is_admin_logged_in()) {
            json_response(['success' => false, 'message' => 'Akses ditolak.'], 401);
        }
        $name = trim($bodyData['name'] ?? $_POST['name'] ?? '');
        $slug = trim($bodyData['slug'] ?? $_POST['slug'] ?? '');
        $password = trim($bodyData['password'] ?? $_POST['password'] ?? '');
        $location = trim($bodyData['location'] ?? $_POST['location'] ?? '');
        $startDate = trim($bodyData['startDate'] ?? $_POST['startDate'] ?? '');
        $endDate = trim($bodyData['endDate'] ?? $_POST['endDate'] ?? '');
        $useTemplate = !empty($bodyData['useTemplate'] ?? $_POST['useTemplate'] ?? false);

        if (empty($name)) {
            json_response(['success' => false, 'message' => 'Nama event wajib diisi.'], 400);
        }
        if (empty($slug)) {
            $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '', $name));
        }
        $slug = preg_replace('/[^a-zA-Z0-9_-]/', '', $slug);

        if (load_event($slug)) {
            json_response(['success' => false, 'message' => 'Slug event "' . $slug . '" sudah ada. Gunakan slug lain.'], 400);
        }

        $newEvent = [
            'id' => 'event-' . time(),
            'slug' => $slug,
            'name' => $name,
            'description' => 'Tour & Perjalanan rombongan bersama Seven&Co Tour Organizer.',
            'startDate' => $startDate ?: date('Y-m-d'),
            'endDate' => $endDate ?: date('Y-m-d', strtotime('+3 days')),
            'location' => $location ?: 'Indonesia',
            'coverImage' => '',
            'headerBanner' => '',
            'password' => $password ?: 'tour2026',
            'status' => 'active',
            'createdAt' => date('c'),
            'updatedAt' => date('c'),
            'itinerary' => [],
            'rooms' => [],
            'activities' => [],
            'tickets' => [],
            'documents' => [],
            'contacts' => [],
            'announcements' => [
                [
                    'id' => 'ann-1',
                    'title' => 'Informasi Titik Kumpul',
                    'content' => 'Kumpul di lokasi titik kumpul paling lambat 30 menit sebelum jadwal keberangkatan.',
                    'date' => date('Y-m-d')
                ]
            ],
            'participants' => [],
            'groups' => [],
            'buses' => [],
            'emergencyFacilities' => [
                [
                    'id' => 'emg-1',
                    'name' => 'Call Center Darurat Indonesia (Bebas Pulsa)',
                    'type' => 'callcenter',
                    'address' => 'Layanan Darurat Terpadu Nasional',
                    'phone' => '112',
                    'distance' => 'Akses Bebas Pulsa 24 Jam',
                    'notes' => 'Polisi (110), Ambulans (118/119), Pemadam Kebakaran (113)'
                ]
            ]
        ];

        if ($useTemplate) {
            $newEvent['itinerary'] = [
                [
                    'id' => 'day-1',
                    'date' => $startDate ?: date('Y-m-d'),
                    'title' => 'Hari 1: Keberangkatan & Check-in Hotel',
                    'items' => [
                        [
                            'id' => 'item-1',
                            'time' => '07:00',
                            'endTime' => '10:00',
                            'duration' => '3 jam',
                            'title' => 'Keberangkatan Rombongan',
                            'description' => 'Perjalanan menuju destinasi tour bersama tim Seven&Co.',
                            'location' => 'Meeting Point',
                            'type' => 'transport'
                        ],
                        [
                            'id' => 'item-2',
                            'time' => '12:00',
                            'endTime' => '13:30',
                            'duration' => '1 jam 30 mnt',
                            'title' => 'Makan Siang & Istirahat',
                            'description' => 'Makan siang bersama seluruh rombongan.',
                            'location' => 'Resto Lokal',
                            'type' => 'meal'
                        ]
                    ]
                ]
            ];
            $newEvent['buses'] = [
                [
                    'id' => 'bus-1',
                    'busNumber' => 'Bus 1',
                    'busName' => 'Bus Pariwisata Eksekutif',
                    'plateNumber' => 'B 1234 ABC',
                    'driverName' => 'Pak Supir',
                    'driverPhone' => '081324345577',
                    'tourLeader' => 'Seven&Co Tour Leader',
                    'capacity' => 30,
                    'seats' => [],
                    'notes' => 'Fasilitas: AC Dingin, Audio, Reclining Seat, Charger USB.',
                    'busImage' => '',
                    'driverKtpImage' => '',
                    'driverSimImage' => '',
                    'stnkImage' => '',
                    'healthCertificateImage' => '',
                    'psychologicalTestImage' => ''
                ]
            ];
        }

        if (save_event($slug, $newEvent)) {
            json_response(['success' => true, 'message' => 'Event baru berhasil dibuat!', 'slug' => $slug]);
        } else {
            json_response(['success' => false, 'message' => 'Gagal menyimpan event ke server.'], 500);
        }
        break;

    case 'delete_event':
        if (!is_admin_logged_in()) {
            json_response(['success' => false, 'message' => 'Akses ditolak.'], 401);
        }
        $slug = trim($bodyData['slug'] ?? $_POST['slug'] ?? '');
        $slug = preg_replace('/[^a-zA-Z0-9_-]/', '', $slug);
        $filePath = DATA_DIR . '/' . $slug . '.json';
        if (file_exists($filePath)) {
            @unlink($filePath);
            json_response(['success' => true, 'message' => 'Event berhasil dihapus!']);
        } else {
            json_response(['success' => false, 'message' => 'Event tidak ditemukan.'], 404);
        }
        break;

    case 'upload_image':
        if (!is_admin_logged_in()) {
            json_response(['success' => false, 'message' => 'Akses ditolak'], 401);
        }
        
        if (empty($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
            json_response(['success' => false, 'message' => 'File tidak ditemukan atau terjadi kesalahan saat upload'], 400);
        }
        
        $file = $_FILES['image'];
        $maxBytes = 5 * 1024 * 1024; // 5MB limit
        if ($file['size'] > $maxBytes) {
            json_response(['success' => false, 'message' => 'Ukuran file terlalu besar. Maksimal 5MB.'], 400);
        }
        
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        if (!in_array($ext, $allowed)) {
            json_response(['success' => false, 'message' => 'Format file tidak didukung. Gunakan JPG, PNG, atau WEBP.'], 400);
        }
        
        if (!is_dir(UPLOADS_DIR)) {
            @mkdir(UPLOADS_DIR, 0755, true);
        }
        
        $newFilename = 'img_' . time() . '_' . substr(md5(uniqid()), 0, 8) . '.' . $ext;
        $destPath = UPLOADS_DIR . '/' . $newFilename;
        
        if (move_uploaded_file($file['tmp_name'], $destPath)) {
            // Auto optimize / compress if GD is enabled
            if (function_exists('imagecreatefromjpeg') && in_array($ext, ['jpg', 'jpeg', 'png'])) {
                optimize_image($destPath, $ext);
            }
            
            // Build public path relative to /event/
            $publicUrl = '/event/uploads/' . $newFilename;
            json_response(['success' => true, 'url' => $publicUrl, 'filename' => $newFilename]);
        } else {
            json_response(['success' => false, 'message' => 'Gagal memindahkan file yang diunggah'], 500);
        }
        break;

    case 'import_rundown':
        if (!is_admin_logged_in()) {
            json_response(['success' => false, 'message' => 'Akses ditolak'], 401);
        }
        
        $text = $bodyData['text'] ?? $_POST['text'] ?? '';
        $items = parse_rundown_text($text);
        json_response(['success' => true, 'items' => $items, 'count' => count($items)]);
        break;

    default:
        json_response(['error' => 'Action not found'], 404);
        break;
}

/**
 * Image compressor using PHP GD
 */
function optimize_image($filePath, $ext) {
    if (!file_exists($filePath)) return;
    $info = @getimagesize($filePath);
    if (!$info) return;
    
    $width = $info[0];
    $height = $info[1];
    $maxDim = 1600;
    
    // Resize if too large
    $newWidth = $width;
    $newHeight = $height;
    if ($width > $maxDim || $height > $maxDim) {
        if ($width > $height) {
            $newWidth = $maxDim;
            $newHeight = (int)($height * ($maxDim / $width));
        } else {
            $newHeight = $maxDim;
            $newWidth = (int)($width * ($maxDim / $height));
        }
    }
    
    $src = null;
    if ($ext === 'jpg' || $ext === 'jpeg') {
        $src = @imagecreatefromjpeg($filePath);
    } elseif ($ext === 'png') {
        $src = @imagecreatefrompng($filePath);
    }
    
    if (!$src) return;
    
    $dst = imagecreatetruecolor($newWidth, $newHeight);
    if ($ext === 'png') {
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
    }
    imagecopyresampled($dst, $src, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
    
    if ($ext === 'jpg' || $ext === 'jpeg') {
        imagejpeg($dst, $filePath, 82);
    } elseif ($ext === 'png') {
        imagepng($dst, $filePath, 8);
    }
    
    imagedestroy($dst);
    imagedestroy($src);
}

/**
 * Intelligent Parser for Rundown Text (e.g. from PDF or WhatsApp)
 */
function parse_rundown_text($text) {
    $lines = explode("\n", (string)$text);
    $items = [];
    $idCounter = 1;
    
    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line)) continue;
        
        // Match patterns like:
        // 07:00 - 10:07 Berangkat dari Gubeng
        // 07.00 - 10.07 3:07 Berangkat dari Gubeng
        // 07:00 10:07 Berangkat
        $pattern = '/^(\d{1,2}[:.]\d{2})\s*(?:[-–—]\s*(\d{1,2}[:.]\d{2}))?\s*(?:(\d{1,2}[:.]\d{2}|\d+\s*(?:jam|mnt|menit))\s*)?(.*)$/i';
        
        if (preg_match($pattern, $line, $matches)) {
            $startTime = str_replace('.', ':', $matches[1]);
            if (strlen($startTime) === 4) $startTime = '0' . $startTime;
            
            $endTime = !empty($matches[2]) ? str_replace('.', ':', $matches[2]) : '';
            if (strlen($endTime) === 4) $endTime = '0' . $endTime;
            
            $durRaw = trim($matches[3] ?? '');
            $titleAndDesc = trim($matches[4] ?? '');
            
            // Calculate duration if not provided but start and end exist
            $duration = '';
            if (!empty($durRaw)) {
                if (strpos($durRaw, ':') !== false) {
                    $parts = explode(':', $durRaw);
                    $h = (int)$parts[0];
                    $m = (int)($parts[1] ?? 0);
                    $duration = ($h > 0 ? "$h jam " : '') . ($m > 0 ? "$m mnt" : '');
                } else {
                    $duration = $durRaw;
                }
            } elseif (!empty($startTime) && !empty($endTime)) {
                $startM = time_to_minutes($startTime);
                $endM = time_to_minutes($endTime);
                if ($endM > $startM) {
                    $diff = $endM - $startM;
                    $h = floor($diff / 60);
                    $m = $diff % 60;
                    $duration = ($h > 0 ? "$h jam " : '') . ($m > 0 ? "$m mnt" : '');
                }
            }
            
            // Guess type
            $type = 'activity';
            $lower = strtolower($titleAndDesc);
            if (strpos($lower, 'bus') !== false || strpos($lower, 'kereta') !== false || strpos($lower, 'perjalanan') !== false || strpos($lower, 'transfer') !== false) {
                $type = 'transport';
            } elseif (strpos($lower, 'makan') !== false || strpos($lower, 'lunch') !== false || strpos($lower, 'dinner') !== false || strpos($lower, 'sarapan') !== false || strpos($lower, 'soga resto') !== false) {
                $type = 'meal';
            } elseif (strpos($lower, 'hotel') !== false || strpos($lower, 'check-in') !== false || strpos($lower, 'istirahat') !== false) {
                $type = 'hotel';
            } elseif (strpos($lower, 'meeting') !== false || strpos($lower, 'briefing') !== false || strpos($lower, 'conclusion') !== false) {
                $type = 'meeting';
            }
            
            $items[] = [
                'id' => 'item-' . time() . '-' . ($idCounter++),
                'time' => $startTime,
                'endTime' => $endTime,
                'duration' => trim($duration) ?: '30 mnt',
                'title' => $titleAndDesc ?: 'Aktivitas Kegiatan',
                'description' => '',
                'location' => '',
                'type' => $type
            ];
        }
    }
    return $items;
}

function time_to_minutes($timeStr) {
    $parts = explode(':', $timeStr);
    return ((int)$parts[0] * 60) + (int)($parts[1] ?? 0);
}
