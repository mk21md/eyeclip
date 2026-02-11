<?php

declare(strict_types=1);

require_once __DIR__ . '/../../lib/Auth.php';

header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input') ?: '{}', true) ?: [];
    $email = trim((string) ($data['email'] ?? ''));
    $password = (string) ($data['password'] ?? '');

    if (loginAdmin($email, $password)) {
        echo json_encode(['success' => true]);
        exit;
    }

    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Invalid credentials']);
    exit;
}

if ($method === 'DELETE') {
    logoutAdmin();
    echo json_encode(['success' => true]);
    exit;
}

http_response_code(405);
echo json_encode(['success' => false]);
