<?php
header("Content-Type: application/json");

// Read POST data
$input = json_decode(file_get_contents('php://input'), true);

if ($input && isset($input['email']) && isset($input['password'])) {
    if ($input['email'] === 'admin@sevenco.pro' && $input['password'] === 'Se7ennco') {
        echo json_encode(['success' => true, 'token' => '7co-admin-token']);
        exit;
    }
}

http_response_code(401);
echo json_encode(['success' => false, 'message' => 'Email atau Password salah']);
exit;
?>
