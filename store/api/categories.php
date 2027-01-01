<?php
require_once __DIR__ . '/../config.php';

$pdo    = getDB();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $categories = $pdo->query("SELECT * FROM categories ORDER BY id ASC")->fetchAll();
    jsonResponse(['success'=>true, 'data'=>$categories]);
}

if ($method === 'POST') {
    if (session_status() === PHP_SESSION_NONE) session_start();
    if (empty($_SESSION['admin_logged_in'])) {
        jsonResponse(['success'=>false,'message'=>'Unauthorized'], 401);
    }

    $action = $_POST['action'] ?? '';

    switch ($action) {
        case 'create':
            $name = trim($_POST['name'] ?? '');
            $slug = trim($_POST['slug'] ?? '');
            $icon = trim($_POST['icon'] ?? 'package');

            if (!$name) {
                jsonResponse(['success'=>false,'message'=>'Nama kategori wajib diisi'], 422);
            }
            if (!$slug) {
                $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', $name));
                $slug = trim($slug, '-');
            }

            try {
                $stmt = $pdo->prepare("INSERT INTO categories (slug, name, icon) VALUES (?, ?, ?)");
                $stmt->execute([$slug, $name, $icon]);
                jsonResponse(['success'=>true, 'message'=>'Kategori berhasil ditambahkan']);
            } catch (Exception $e) {
                jsonResponse(['success'=>false, 'message'=>'Slug kategori sudah digunakan atau error DB'], 422);
            }
            break;

        case 'delete':
            $id = (int)($_POST['id'] ?? 0);
            if (!$id) jsonResponse(['success'=>false,'message'=>'ID tidak valid'], 422);
            
            $cat = $pdo->prepare("SELECT slug FROM categories WHERE id = ?");
            $cat->execute([$id]);
            $slug = $cat->fetchColumn();

            // Check if any product is using this
            if ($slug) {
                $count = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category = ?");
                $count->execute([$slug]);
                if ($count->fetchColumn() > 0) {
                    jsonResponse(['success'=>false,'message'=>'Kategori masih digunakan oleh produk! Ubah kategori produk terlebih dahulu.'], 422);
                }
            }

            $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
            $stmt->execute([$id]);
            jsonResponse(['success'=>true, 'message'=>'Kategori berhasil dihapus']);
            break;

        default:
            jsonResponse(['success'=>false,'message'=>'Invalid action'], 400);
    }
}
