<?php
header('Content-Type: application/json');

$json = file_get_contents('php://input');
$data = json_decode($json, true);

if (!$data || empty($data['email']) || empty($data['name'])) {
    echo json_encode(["success" => false, "message" => "Data tidak lengkap"]);
    exit;
}

$file_path = '../data/users.json';
if (!file_exists($file_path)) {
    file_put_contents($file_path, "[]");
}

$users = json_decode(file_get_contents($file_path), true);
if (!is_array($users)) {
    $users = [];
}

// Check if user exists
foreach ($users as $u) {
    if ($u['email'] === $data['email']) {
        echo json_encode(["success" => false, "message" => "Email sudah terdaftar"]);
        exit;
    }
}

$users[] = $data;

if (file_put_contents($file_path, json_encode($users, JSON_PRETTY_PRINT))) {
    echo json_encode(["success" => true, "message" => "User berhasil ditambahkan"]);
} else {
    echo json_encode(["success" => false, "message" => "Gagal menyimpan ke database"]);
}
?>
