<?php
ob_start();
error_reporting(E_ALL);
ini_set('display_errors', 0);
header("Content-Type: application/json");

// Define Supabase credentials
$SUPABASE_URL = "https://vvcdoakzaxvhdobarrld.supabase.co";
$SUPABASE_KEY = "sb_publishable_B60JLg3HGBwxs_pNZ22xLg_xhZJCQZr";
$SUPABASE_HEADERS = [
    "apikey: " . $SUPABASE_KEY,
    "Authorization: Bearer " . $SUPABASE_KEY,
    "Content-Type: application/json",
    "Prefer: return=representation"
];

function fetchSupabaseData() {
    global $SUPABASE_URL, $SUPABASE_HEADERS;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $SUPABASE_URL . "/rest/v1/sevenco_db?key=eq.VOLUNTEERS_DATA&select=value");
    curl_setopt($ch, CURLOPT_HTTPHEADER, $SUPABASE_HEADERS);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if ($httpCode == 200 && $response) {
        $decoded = json_decode($response, true);
        if (is_array($decoded) && count($decoded) > 0) {
            return $decoded[0]['value'] ?? [];
        }
    }
    return [];
}

function patchSupabaseData($dataArray) {
    global $SUPABASE_URL, $SUPABASE_HEADERS;
    $patchData = json_encode(["value" => $dataArray]);
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $SUPABASE_URL . "/rest/v1/sevenco_db?key=eq.VOLUNTEERS_DATA");
    curl_setopt($ch, CURLOPT_HTTPHEADER, $SUPABASE_HEADERS);
    curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PATCH');
    curl_setopt($ch, CURLOPT_POSTFIELDS, $patchData);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    return $httpCode;
}

try {
    $nama_lengkap = $_POST['nama_lengkap'] ?? '';
    $nama_panggilan = $_POST['nama_panggilan'] ?? '';
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? '';
    $usia = $_POST['usia'] ?? '';
    $whatsapp = $_POST['whatsapp'] ?? '';
    $sosmed = $_POST['sosmed'] ?? '';
    $status = $_POST['status'] ?? '';
    $instansi = $_POST['instansi'] ?? '';
    $domisili = $_POST['domisili'] ?? '';
    $ukuran_baju = $_POST['ukuran_baju'] ?? '';
    $divisi1 = $_POST['divisi1'] ?? '';
    $divisi2 = $_POST['divisi2'] ?? '';
    $pengalaman = $_POST['pengalaman'] ?? '';
    $portofolio = $_POST['portofolio'] ?? '';
    $motivasi = $_POST['motivasi'] ?? '';
    $riwayat_penyakit = $_POST['riwayat_penyakit'] ?? '';
    $komitmen_rapat = $_POST['komitmen_rapat'] ?? '';
    $komitmen_hadir = $_POST['komitmen_hadir'] ?? '';

    // Validasi
    if (empty($nama_lengkap) || empty($whatsapp) || empty($divisi1)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Masih ada kolom wajib yang belum diisi.']);
        exit;
    }

    // Handle Upload File
    $filename = '';
    if (!isset($_FILES['pas_foto']) || $_FILES['pas_foto']['error'] === UPLOAD_ERR_NO_FILE) {
        ob_end_clean();
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Foto pas foto wajib diunggah.']);
        exit;
    }
    
    if ($_FILES['pas_foto']['error'] !== UPLOAD_ERR_OK) {
        $err = $_FILES['pas_foto']['error'];
        $msg = 'Terjadi kesalahan saat mengunggah foto (Error Code: '.$err.').';
        if ($err == UPLOAD_ERR_INI_SIZE || $err == UPLOAD_ERR_FORM_SIZE) {
            $msg = 'Ukuran file foto terlalu besar. Server menolak file ini.';
        }
        ob_end_clean();
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => $msg]);
        exit;
    }

    $file = $_FILES['pas_foto'];
    if ($file['size'] > 5 * 1024 * 1024) { // 5MB limit
        ob_end_clean();
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Ukuran file foto maksimal 5MB.']);
        exit;
    }

        $allowed_extensions = ['png', 'jpg', 'jpeg'];
        $file_ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($file_ext, $allowed_extensions)) {
            http_response_code(400);
            echo json_encode(['success' => false, 'message' => 'Format file foto tidak didukung. Gunakan JPG/PNG.']);
            exit;
        }

        $upload_dir = dirname(__DIR__) . '/uploads/';
        if (!@is_dir($upload_dir)) {
            @mkdir($upload_dir, 0755, true);
        }

        $filename = "vol_" . preg_replace('/[^0-9]/', '', $whatsapp) . "_" . time() . "." . $file_ext;
        $file_path = $upload_dir . $filename;

        if (!@move_uploaded_file($file['tmp_name'], $file_path)) {
            ob_end_clean();
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan foto di server. Pastikan folder uploads/ memiliki izin tulis (755 atau 777).']);
            exit;
        }

    $new_volunteer = [
        'nama_lengkap' => $nama_lengkap,
        'nama_panggilan' => $nama_panggilan,
        'jenis_kelamin' => $jenis_kelamin,
        'usia' => $usia,
        'whatsapp' => $whatsapp,
        'sosmed' => $sosmed,
        'status' => $status,
        'instansi' => $instansi,
        'domisili' => $domisili,
        'ukuran_baju' => $ukuran_baju,
        'divisi1' => $divisi1,
        'divisi2' => $divisi2,
        'pengalaman' => $pengalaman,
        'portofolio' => $portofolio,
        'motivasi' => $motivasi,
        'riwayat_penyakit' => $riwayat_penyakit,
        'komitmen_rapat' => $komitmen_rapat,
        'komitmen_hadir' => $komitmen_hadir,
        'pas_foto' => $filename,
        'timestamp' => date('c') // ISO 8601 string
    ];

    $current_data = fetchSupabaseData();
    if (!is_array($current_data)) {
        $current_data = [];
    }
    
    $current_data[] = $new_volunteer;
    
    $patchStatus = patchSupabaseData($current_data);
    
    if ($patchStatus >= 200 && $patchStatus < 300) {
        ob_end_clean();
        echo json_encode(['success' => true, 'message' => 'Pendaftaran volunteer berhasil tersimpan!']);
    } else {
        ob_end_clean();
        http_response_code(500);
        echo json_encode(['success' => false, 'message' => 'Gagal menyimpan ke Database (Supabase). Status: ' . $patchStatus]);
    }

} catch (Exception $e) {
    ob_end_clean();
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan pada server: ' . $e->getMessage()]);
}
?>
