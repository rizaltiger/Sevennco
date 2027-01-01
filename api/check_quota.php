<?php
header('Content-Type: application/json');
$quotaFile = __DIR__ . '/futsal_quota.json';
if (file_exists($quotaFile)) {
    echo file_get_contents($quotaFile);
} else {
    echo json_encode(['sma_remaining' => 0]);
}
?>
