<?php

declare(strict_types=1);

require_once __DIR__ . '/../../config/database.php';

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    exit;
}

$pageId = trim((string) ($_POST['page_id'] ?? 'unknown'));
$ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
$userAgent = substr((string) ($_SERVER['HTTP_USER_AGENT'] ?? 'unknown'), 0, 255);

$packedIp = @inet_pton($ip);
if ($packedIp === false) {
    $packedIp = inet_pton('0.0.0.0');
}

$stmt = db()->prepare('INSERT INTO site_traffic (visitor_ip, user_agent, page_id) VALUES (:visitor_ip, :user_agent, :page_id)');
$stmt->bindValue('visitor_ip', $packedIp, PDO::PARAM_LOB);
$stmt->bindValue('user_agent', $userAgent);
$stmt->bindValue('page_id', $pageId);
$stmt->execute();

header('Content-Type: application/json');
echo json_encode(['success' => true]);
