<?php
header('Content-Type: application/json');

$file_path = '../data/users.json';
if (!file_exists($file_path)) {
    echo json_encode([]);
    exit;
}

$content = file_get_contents($file_path);
echo $content;
?>
