<?php
header("Content-Type: application/json");

if (!function_exists('getallheaders')) {
    function getallheaders() {
        $headers = [];
        foreach ($_SERVER as $name => $value) {
            if (substr($name, 0, 5) == 'HTTP_') {
                $headers[str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))))] = $value;
            }
        }
        return $headers;
    }
}

try {
    $headers = getallheaders();
    $auth = isset($headers['Authorization']) ? $headers['Authorization'] : (isset($headers['authorization']) ? $headers['authorization'] : '');

    if ($auth !== 'Bearer 7co-admin-token') {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }

    $json = file_get_contents('php://input');
    $postData = json_decode($json, true);

    if (!$postData || empty($postData['whatsapp']) || empty($postData['status_seleksi'])) {
        echo json_encode(['success' => false, 'message' => 'Data tidak lengkap.']);
        exit;
    }

    $SUPABASE_URL = "https://vvcdoakzaxvhdobarrld.supabase.co";
    $SUPABASE_KEY = "sb_publishable_B60JLg3HGBwxs_pNZ22xLg_xhZJCQZr";
    $SUPABASE_HEADERS = [
        "apikey: " . $SUPABASE_KEY,
        "Authorization: Bearer " . $SUPABASE_KEY,
        "Content-Type: application/json",
        "Prefer: return=representation"
    ];

    // Fetch existing data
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
            $volunteers = $decoded[0]['value'] ?? [];
            $found = false;

            // Find and update the specific volunteer
            foreach ($volunteers as &$vol) {
                if ($vol['whatsapp'] === $postData['whatsapp']) {
                    $vol['status_seleksi'] = $postData['status_seleksi'];
                    $vol['divisi_diterima'] = $postData['divisi_diterima'] ?? '';
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                echo json_encode(['success' => false, 'message' => 'Peserta dengan nomor WA tersebut tidak ditemukan.']);
                exit;
            }

            // Push updated data back to Supabase
            $chUpdate = curl_init();
            curl_setopt($chUpdate, CURLOPT_URL, $SUPABASE_URL . "/rest/v1/sevenco_db?key=eq.VOLUNTEERS_DATA");
            curl_setopt($chUpdate, CURLOPT_CUSTOMREQUEST, 'PATCH');
            curl_setopt($chUpdate, CURLOPT_POSTFIELDS, json_encode(['value' => $volunteers]));
            curl_setopt($chUpdate, CURLOPT_HTTPHEADER, $SUPABASE_HEADERS);
            curl_setopt($chUpdate, CURLOPT_RETURNTRANSFER, true);
            $updateResponse = curl_exec($chUpdate);
            $updateHttpCode = curl_getinfo($chUpdate, CURLINFO_HTTP_CODE);
            curl_close($chUpdate);

            if ($updateHttpCode >= 200 && $updateHttpCode < 300) {
                echo json_encode(['success' => true, 'message' => 'Status berhasil diperbarui.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal menyimpan pembaruan ke database.', 'details' => $updateResponse]);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'Format data database tidak valid.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal mengambil data dari database.']);
    }

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server Error: ' . $e->getMessage()]);
}
?>
