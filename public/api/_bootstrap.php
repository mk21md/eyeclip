<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/session.php';

header('Content-Type: application/json');
requireAuth();

function jsonInput(): array
{
    $raw = file_get_contents('php://input') ?: '';
    return $raw !== '' ? (json_decode($raw, true) ?: []) : [];
}

function respond(array $payload, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($payload);
    exit;
}
