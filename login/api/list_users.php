<?php
header('Content-Type: application/json');

$data_file = '../data/users.json';

if (file_exists($data_file)) {
    $users = json_decode(file_get_contents($data_file), true);
    $usernames = array_keys($users);
    echo json_encode(["success" => true, "users" => $usernames]);
} else {
    echo json_encode(["success" => true, "users" => []]);
}
?>
