<?php
require_once __DIR__ . '/../config.php';

$pdo    = getDB();
$method = $_SERVER['REQUEST_METHOD'];

// GET: list orders (admin) or export CSV
if ($method === 'GET') {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['admin_logged_in'])) {
        jsonResponse(['success'=>false,'message'=>'Unauthorized'], 401);
    }

    $export = $_GET['export'] ?? '';
    $status = $_GET['status'] ?? '';

    $where = '1=1';
    $params = [];
    if ($status && in_array($status, ['PAID','PENDING','FAILED'])) {
        $where .= " AND status=?";
        $params[] = $status;
    }

    $stmt = $pdo->prepare("SELECT * FROM orders WHERE $where ORDER BY created_at DESC");
    $stmt->execute($params);
    $orders = $stmt->fetchAll();

    if ($export === 'csv') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="orders-' . date('Ymd-His') . '.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['Ref','TriPay Ref','Produk','Harga Produk','Pembeli','Email','WA','Notes','Metode','Total','Status','Dibayar','Dibuat']);
        foreach ($orders as $o) {
            fputcsv($out, [
                $o['merchant_ref'], $o['tripay_ref'], $o['product_name'], $o['product_price'],
                $o['customer_name'], $o['customer_email'], $o['customer_phone'], $o['notes'],
                $o['payment_method'], $o['amount'], $o['status'], $o['paid_at'], $o['created_at']
            ]);
        }
        fclose($out);
        exit;
    }

    jsonResponse(['success'=>true,'data'=>$orders]);
}

// POST: mark_paid / delete_order
if ($method === 'POST') {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['admin_logged_in'])) {
        jsonResponse(['success'=>false,'message'=>'Unauthorized'], 401);
    }

    $action = $_POST['action'] ?? '';

    switch ($action) {
        case 'mark_paid':
            $ref = trim($_POST['ref'] ?? '');
            if (!$ref) jsonResponse(['success'=>false,'message'=>'Ref required'], 422);

            $pdo->prepare("UPDATE orders SET status='PAID', paid_at=datetime('now') WHERE merchant_ref=?")
                ->execute([$ref]);
            jsonResponse(['success'=>true,'message'=>'Pesanan ditandai PAID']);
            break;

        case 'delete':
            $id = (int)($_POST['id'] ?? 0);
            if (!$id) jsonResponse(['success'=>false,'message'=>'ID required'], 422);
            $pdo->prepare("DELETE FROM orders WHERE id=?")->execute([$id]);
            jsonResponse(['success'=>true]);
            break;

        default:
            jsonResponse(['success'=>false,'message'=>'Unknown action'], 400);
    }
}

jsonResponse(['success'=>false,'message'=>'Method not allowed'], 405);
