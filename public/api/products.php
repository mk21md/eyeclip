<?php

declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/../../lib/ImageProcessor.php';

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$pdo = db();

if ($method === 'GET') {
    $stmt = $pdo->query('SELECT id, sku, name, price, stock, image_path, created_at FROM products ORDER BY id DESC LIMIT 200');
    respond(['success' => true, 'data' => $stmt->fetchAll()]);
}

if ($method === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $sku = trim($_POST['sku'] ?? '');
    $price = (float) ($_POST['price'] ?? 0);
    $stock = (int) ($_POST['stock'] ?? 0);
    $description = trim($_POST['description'] ?? '');

    if ($name === '' || $sku === '' || $price <= 0) {
        respond(['success' => false, 'message' => 'Validation failed.'], 422);
    }

    $imagePath = null;
    if (!empty($_FILES['image']['tmp_name'])) {
        $uploadDir = dirname(__DIR__) . '/uploads/products';
        $fileName = resizeAndSaveImage($_FILES['image'], $uploadDir);
        $imagePath = '/uploads/products/' . $fileName;
    }

    $stmt = $pdo->prepare('INSERT INTO products (sku, name, description, price, stock, image_path) VALUES (:sku, :name, :description, :price, :stock, :image_path)');
    $stmt->execute([
        'sku' => $sku,
        'name' => $name,
        'description' => $description,
        'price' => $price,
        'stock' => $stock,
        'image_path' => $imagePath,
    ]);

    respond(['success' => true, 'id' => (int) $pdo->lastInsertId()]);
}

if ($method === 'PUT') {
    $input = jsonInput();
    $id = (int) ($input['id'] ?? 0);
    $stmt = $pdo->prepare('UPDATE products SET name=:name, price=:price, stock=:stock WHERE id=:id');
    $stmt->execute([
        'id' => $id,
        'name' => trim((string) ($input['name'] ?? '')),
        'price' => (float) ($input['price'] ?? 0),
        'stock' => (int) ($input['stock'] ?? 0),
    ]);
    respond(['success' => true]);
}

if ($method === 'DELETE') {
    $input = jsonInput();
    $id = (int) ($input['id'] ?? 0);
    $stmt = $pdo->prepare('DELETE FROM products WHERE id=:id');
    $stmt->execute(['id' => $id]);
    respond(['success' => true]);
}

respond(['success' => false, 'message' => 'Method not allowed.'], 405);
