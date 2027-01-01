<?php
header('Content-Type: application/json');

$data_file = '../data/users.json';

// Get JSON POST data
$json = file_get_contents('php://input');
$data = json_decode($json, true);

$username = isset($data['username']) ? trim($data['username']) : '';
$password = isset($data['password']) ? $data['password'] : '';

if (empty($username) || empty($password)) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Username dan password harus diisi."]);
    exit;
}

if (strlen($username) < 3) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Username minimal 3 karakter."]);
    exit;
}

if (strlen($password) < 4) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Password minimal 4 karakter."]);
    exit;
}

if (!file_exists($data_file)) {
    if (!file_exists('../data')) {
        mkdir('../data', 0777, true);
    }
    file_put_contents($data_file, json_encode(new stdClass()));
}

$users = json_decode(file_get_contents($data_file), true);

if (isset($users[$username])) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "Username sudah terdaftar."]);
    exit;
}

$salt = bin2hex(random_bytes(16));
$pwd_hash = hash('sha256', $salt . $password);

$users[$username] = $salt . ':' . $pwd_hash;

file_put_contents($data_file, json_encode($users, JSON_PRETTY_PRINT));

echo json_encode(["success" => true, "message" => "Akun berhasil dibuat."]);
?>
