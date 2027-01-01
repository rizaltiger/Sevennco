<?php
require_once __DIR__ . '/../config.php';

$pdo    = getDB();
$method = $_SERVER['REQUEST_METHOD'];

// GET: list products (public = active only; admin = all)
if ($method === 'GET') {
    $isAdmin = false;
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (!empty($_SESSION['admin_logged_in'])) $isAdmin = true;

    $where = $isAdmin ? '1=1' : "status='active'";
    $cat   = $_GET['category'] ?? '';
    if ($cat && in_array($cat, ['digital','service','physical'])) {
        $where .= " AND category=" . $pdo->quote($cat);
    }

    $products = $pdo->query("SELECT * FROM products WHERE $where ORDER BY sort_order ASC, created_at DESC")->fetchAll();
    jsonResponse(['success'=>true,'data'=>$products]);
}

// POST: create / update / delete (admin only)
if ($method === 'POST') {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['admin_logged_in'])) {
        jsonResponse(['success'=>false,'message'=>'Unauthorized'], 401);
    }

    $action = $_POST['action'] ?? '';

    switch ($action) {

        case 'create':
            $name       = trim($_POST['name'] ?? '');
            $desc       = trim($_POST['description'] ?? '');
            $price      = (int)($_POST['price'] ?? 0);
            $category   = trim($_POST['category'] ?? 'digital');
            $stock      = (int)($_POST['stock'] ?? -1);
            $imageUrl   = trim($_POST['image_url'] ?? '');
            $fileUrl    = trim($_POST['file_url'] ?? '');
            $sortOrder  = (int)($_POST['sort_order'] ?? 0);
            $status     = trim($_POST['status'] ?? 'active');

            // Handle direct file upload
            if (!empty($_FILES['image_file']['name'])) {
                $file = $_FILES['image_file'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $allowed = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
                if (in_array($ext, $allowed) && $file['error'] === UPLOAD_ERR_OK) {
                    $uploadDir = __DIR__ . '/../uploads/';
                    if (!is_dir($uploadDir)) @mkdir($uploadDir, 0777, true);
                    $newFileName = 'prod_' . time() . '_' . substr(md5(uniqid()), 0, 8) . '.' . $ext;
                    if (move_uploaded_file($file['tmp_name'], $uploadDir . $newFileName)) {
                        $imageUrl = '/store/uploads/' . $newFileName;
                    }
                }
            }

            if (!$name || $price <= 0) {
                jsonResponse(['success'=>false,'message'=>'Nama dan harga wajib diisi'], 422);
            }

            if (!in_array($status, ['active','inactive'])) $status = 'active';

            $stmt = $pdo->prepare("
                INSERT INTO products (name, description, price, category, stock, image_url, file_url, sort_order, status)
                VALUES (?,?,?,?,?,?,?,?,?)
            ");
            $stmt->execute([$name, $desc ?: null, $price, $category, $stock, $imageUrl ?: null, $fileUrl ?: null, $sortOrder, $status]);
            jsonResponse(['success'=>true,'id'=>$pdo->lastInsertId(),'message'=>'Produk berhasil ditambahkan']);
            break;

        case 'update':
            $id       = (int)($_POST['id'] ?? 0);
            $name     = trim($_POST['name'] ?? '');
            $desc     = trim($_POST['description'] ?? '');
            $price    = (int)($_POST['price'] ?? 0);
            $category = trim($_POST['category'] ?? 'digital');
            $stock    = (int)($_POST['stock'] ?? -1);
            $imageUrl = trim($_POST['image_url'] ?? '');
            $fileUrl  = trim($_POST['file_url'] ?? '');
            $status   = trim($_POST['status'] ?? 'active');

            if (!$id || !$name || $price <= 0) {
                jsonResponse(['success'=>false,'message'=>'Data tidak lengkap'], 422);
            }

            $stmt = $pdo->prepare("
                UPDATE products
                SET name=?, description=?, price=?, category=?, stock=?, image_url=?, file_url=?, status=?
                WHERE id=?
            ");
            $stmt->execute([$name, $desc ?: null, $price, $category, $stock, $imageUrl ?: null, $fileUrl ?: null, $status, $id]);
            jsonResponse(['success'=>true,'message'=>'Produk berhasil diperbarui']);
            break;

        case 'delete':
            $id = (int)($_POST['id'] ?? 0);
            if (!$id) jsonResponse(['success'=>false,'message'=>'ID tidak valid'], 422);
            $pdo->prepare("DELETE FROM products WHERE id=?")->execute([$id]);
            jsonResponse(['success'=>true,'message'=>'Produk dihapus']);
            break;

        case 'toggle_status':
            $id = (int)($_POST['id'] ?? 0);
            if (!$id) jsonResponse(['success'=>false,'message'=>'ID tidak valid'], 422);
            $pdo->prepare("UPDATE products SET status = CASE WHEN status='active' THEN 'inactive' ELSE 'active' END WHERE id=?")
                ->execute([$id]);
            jsonResponse(['success'=>true]);
            break;

        default:
            jsonResponse(['success'=>false,'message'=>'Action tidak dikenal'], 400);
    }
}

jsonResponse(['success'=>false,'message'=>'Method not allowed'], 405);
