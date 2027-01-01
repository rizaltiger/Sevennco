<?php
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';

// Check Authorization header
$headers = getallheaders();
$auth = isset($headers['Authorization']) ? $headers['Authorization'] : (isset($headers['authorization']) ? $headers['authorization'] : '');

if ($auth !== 'Bearer 7co-admin-token') {
    http_response_code(401);
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Read JSON body
    $json = file_get_contents('php://input');
    $data = json_decode($json, true);
    
    if (!isset($data['id']) || !isset($data['details'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing ID or Details']);
        exit;
    }
    
    $id = intval($data['id']);
    $details = json_encode($data['details']);
    
    try {
        $query = "UPDATE registrations SET details = :details";
        if (isset($data['email'])) {
            $query .= ", email = :email";
        }
        if (isset($data['amount'])) {
            $query .= ", amount = :amount";
        }
        if (isset($data['payment_status'])) {
            $query .= ", payment_status = :payment_status";
        }
        $query .= " WHERE id = :id";
        
        $stmt = $pdo->prepare($query);
        $stmt->bindValue(':details', $details, PDO::PARAM_STR);
        if (isset($data['email'])) {
            $stmt->bindValue(':email', $data['email'], PDO::PARAM_STR);
        }
        if (isset($data['amount'])) {
            $stmt->bindValue(':amount', intval($data['amount']), PDO::PARAM_INT);
        }
        if (isset($data['payment_status'])) {
            $stmt->bindValue(':payment_status', $data['payment_status'], PDO::PARAM_STR);
        }
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);
        $result = $stmt->execute();
        
        if ($result && $stmt->rowCount() > 0) {
            echo json_encode(['success' => true]);
        } else {
            // It's possible the data is identical and rowCount is 0, let's just return success if it executed without error
            echo json_encode(['success' => true]); 
        }
    } catch (Exception $e) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}
?>
