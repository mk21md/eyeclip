<?php

declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/../../lib/ImageProcessor.php';

$pdo = db();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $stmt = $pdo->query('SELECT id, title, image_path, category_id, starts_at, ends_at, is_active FROM posters ORDER BY id DESC LIMIT 100');
    respond(['success' => true, 'data' => $stmt->fetchAll()]);
}

if ($method === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $categoryId = !empty($_POST['category_id']) ? (int) $_POST['category_id'] : null;
    $startsAt = $_POST['starts_at'] ?? null;
    $endsAt = $_POST['ends_at'] ?? null;

    if ($title === '' || empty($_FILES['image']['tmp_name'])) {
        respond(['success' => false, 'message' => 'Title and image are required'], 422);
    }

    $uploadDir = dirname(__DIR__) . '/uploads/posters';
    $fileName = resizeAndSaveImage($_FILES['image'], $uploadDir, 1600, 900);
    $imagePath = '/uploads/posters/' . $fileName;

    $stmt = $pdo->prepare('INSERT INTO posters (title, image_path, category_id, starts_at, ends_at) VALUES (:title, :image_path, :category_id, :starts_at, :ends_at)');
    $stmt->execute([
        'title' => $title,
        'image_path' => $imagePath,
        'category_id' => $categoryId,
        'starts_at' => $startsAt,
        'ends_at' => $endsAt,
    ]);

    respond(['success' => true, 'id' => (int) $pdo->lastInsertId()]);
}

respond(['success' => false, 'message' => 'Method not allowed'], 405);
