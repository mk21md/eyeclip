<?php

declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

$pdo = db();
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'GET') {
    $stmt = $pdo->query('SELECT id, order_number, customer_name, total_amount, status, created_at FROM orders ORDER BY id DESC LIMIT 100');
    respond(['success' => true, 'data' => $stmt->fetchAll()]);
}

if ($method === 'PATCH') {
    $input = jsonInput();
    $id = (int) ($input['id'] ?? 0);
    $status = (int) ($input['status'] ?? -1);

    if ($id <= 0 || $status < 0 || $status > 3) {
        respond(['success' => false, 'message' => 'Invalid payload'], 422);
    }

    $stmt = $pdo->prepare('UPDATE orders SET status = :status WHERE id = :id');
    $stmt->execute(['status' => $status, 'id' => $id]);
    respond(['success' => true]);
}

respond(['success' => false, 'message' => 'Method not allowed'], 405);
