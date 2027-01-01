<?php
// helpers.php - Core utilities for Seven&Co Tour Portal

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('DATA_DIR', __DIR__ . '/data/events');
define('UPLOADS_DIR', __DIR__ . '/uploads');
define('SEVENCO_HOTLINE_PHONE', '6281324345577');

/**
 * Format Indonesian Phone number to international wa.me standard
 * Prevents "08..." turning into "+8..."
 */
function format_wa_number($phone) {
    $clean = preg_replace('/[^0-9]/', '', (string)$phone);
    if (empty($clean)) return '';
    
    // If starts with 08..., replace leading 0 with 62
    if (strpos($clean, '0') === 0) {
        $clean = '62' . substr($clean, 1);
    } elseif (strpos($clean, '62') !== 0) {
        $clean = '62' . $clean;
    }
    return $clean;
}

/**
 * Generate full wa.me URL
 */
function format_wa_url($phone, $text = '') {
    $number = format_wa_number($phone);
    if (empty($number)) return '#';
    $url = 'https://wa.me/' . $number;
    if (!empty($text)) {
        $url .= '?text=' . rawurlencode($text);
    }
    return $url;
}

/**
 * List all available event slugs
 */
function list_events() {
    $events = [];
    if (!is_dir(DATA_DIR)) {
        @mkdir(DATA_DIR, 0755, true);
    }
    $files = glob(DATA_DIR . '/*.json');
    foreach ($files as $file) {
        $content = @file_get_contents($file);
        if ($content) {
            $data = json_decode($content, true);
            if ($data && isset($data['slug'])) {
                $events[] = [
                    'id' => $data['id'] ?? basename($file, '.json'),
                    'slug' => $data['slug'],
                    'name' => $data['name'] ?? $data['title'] ?? 'Event Tour',
                    'location' => $data['location'] ?? '',
                    'startDate' => $data['startDate'] ?? '',
                    'endDate' => $data['endDate'] ?? '',
                    'participantCount' => count($data['participants'] ?? []),
                    'updatedAt' => $data['updatedAt'] ?? date('Y-m-d H:i:s')
                ];
            }
        }
    }
    return $events;
}

/**
 * Load event by slug
 */
function load_event($slug) {
    $slug = preg_replace('/[^a-zA-Z0-9_-]/', '', $slug);
    $filePath = DATA_DIR . '/' . $slug . '.json';
    if (file_exists($filePath)) {
        $content = @file_get_contents($filePath);
        if ($content) {
            return json_decode($content, true);
        }
    }
    return null;
}

/**
 * Save event by slug
 */
function save_event($slug, $data) {
    $slug = preg_replace('/[^a-zA-Z0-9_-]/', '', $slug);
    if (!is_dir(DATA_DIR)) {
        @mkdir(DATA_DIR, 0755, true);
    }
    $filePath = DATA_DIR . '/' . $slug . '.json';
    $data['updatedAt'] = date('c');
    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    return file_put_contents($filePath, $json) !== false;
}

/**
 * Check if current user is logged in as admin
 */
function is_admin_logged_in() {
    return !empty($_SESSION['sevenco_admin_logged_in']);
}

/**
 * Standard JSON Response
 */
function json_response($data, $statusCode = 200) {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * Format Indonesian human readable date
 */
function format_indo_date($dateStr) {
    if (empty($dateStr)) return '';
    $ts = strtotime($dateStr);
    if (!$ts) return $dateStr;
    $days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    $months = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];
    $dayName = $days[date('w', $ts)];
    $dayNum = date('j', $ts);
    $monthName = $months[(int)date('n', $ts)];
    $year = date('Y', $ts);
    return "$dayName, $dayNum $monthName $year";
}

/**
 * Format tour date range into format dd - dd / mm / yyyy
 * Example: 2026-11-24 to 2026-11-26 -> 24 - 26 / 11 / 2026
 */
function format_tour_date_range($startDate, $endDate = '') {
    if (empty($startDate) && empty($endDate)) return '-';
    
    $tsStart = !empty($startDate) ? strtotime($startDate) : null;
    $tsEnd = !empty($endDate) ? strtotime($endDate) : null;
    
    if (!$tsStart && !$tsEnd) {
        return trim($startDate . ' - ' . $endDate, ' -');
    }
    
    if ($tsStart && !$tsEnd) {
        return date('d / m / Y', $tsStart);
    }
    
    if (!$tsStart && $tsEnd) {
        return date('d / m / Y', $tsEnd);
    }
    
    $d1 = date('d', $tsStart);
    $m1 = date('m', $tsStart);
    $y1 = date('Y', $tsStart);
    
    $d2 = date('d', $tsEnd);
    $m2 = date('m', $tsEnd);
    $y2 = date('Y', $tsEnd);
    
    if ($d1 === $d2 && $m1 === $m2 && $y1 === $y2) {
        return "$d1 / $m1 / $y1";
    }
    
    if ($m1 === $m2 && $y1 === $y2) {
        return "$d1 - $d2 / $m1 / $y1";
    }
    
    if ($y1 === $y2) {
        return "$d1/$m1 - $d2/$m2 / $y1";
    }
    
    return "$d1/$m1/$y1 - $d2/$m2/$y2";
}
