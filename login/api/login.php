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

if (!file_exists($data_file)) {
    if (!file_exists('../data')) {
        mkdir('../data', 0777, true);
    }
    file_put_contents($data_file, json_encode(new stdClass()));
}

$users = json_decode(file_get_contents($data_file), true);

if (!isset($users[$username])) {
    http_response_code(401);
    echo json_encode(["success" => false, "message" => "Username atau password salah."]);
    exit;
}

$stored_password = $users[$username];
list($salt, $pwd_hash) = explode(':', $stored_password);

$provided_hash = hash('sha256', $salt . $password);

if ($provided_hash === $pwd_hash) {
    echo json_encode(["success" => true, "message" => "Login berhasil."]);
} else {
    http_response_code(401);
    echo json_encode(["success" => false, "message" => "Username atau password salah."]);
}
?>
