<?php

declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';

$pdo = db();

$daily = $pdo->query("SELECT DATE(visited_at) AS label, COUNT(*) AS hits
FROM site_traffic
WHERE visited_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
GROUP BY DATE(visited_at)
ORDER BY DATE(visited_at) DESC")->fetchAll();

$weekly = $pdo->query("SELECT YEARWEEK(visited_at, 1) AS label, COUNT(*) AS hits
FROM site_traffic
WHERE visited_at >= DATE_SUB(NOW(), INTERVAL 12 WEEK)
GROUP BY YEARWEEK(visited_at, 1)
ORDER BY YEARWEEK(visited_at, 1) DESC")->fetchAll();

respond(['success' => true, 'daily' => $daily, 'weekly' => $weekly]);
