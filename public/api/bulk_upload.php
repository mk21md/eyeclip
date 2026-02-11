<?php

declare(strict_types=1);

require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    respond(['success' => false, 'message' => 'Method not allowed'], 405);
}

if (empty($_FILES['sheet']['tmp_name'])) {
    respond(['success' => false, 'message' => 'Excel file is required'], 422);
}

$expectedHeaders = ['sku', 'name', 'description', 'price', 'stock'];
$sheet = IOFactory::load($_FILES['sheet']['tmp_name'])->getActiveSheet();
$rows = $sheet->toArray(null, true, true, true);

$headerRow = array_map(static fn($v) => strtolower(trim((string) $v)), $rows[1] ?? []);
$headerValues = array_values($headerRow);
if (array_slice($headerValues, 0, count($expectedHeaders)) !== $expectedHeaders) {
    respond(['success' => false, 'message' => 'Invalid headers. Expected: sku,name,description,price,stock'], 422);
}

$pdo = db();
$stmt = $pdo->prepare('INSERT INTO products (sku, name, description, price, stock) VALUES (:sku, :name, :description, :price, :stock)
ON DUPLICATE KEY UPDATE name=VALUES(name), description=VALUES(description), price=VALUES(price), stock=VALUES(stock)');

$count = 0;
$pdo->beginTransaction();

try {
    foreach ($rows as $index => $row) {
        if ($index === 1) {
            continue;
        }

        $sku = preg_replace('/[^a-zA-Z0-9_-]/', '', trim((string) ($row['A'] ?? '')));
        $name = trim(strip_tags((string) ($row['B'] ?? '')));
        $description = trim(strip_tags((string) ($row['C'] ?? '')));
        $price = (float) ($row['D'] ?? 0);
        $stock = (int) ($row['E'] ?? 0);

        if ($sku === '' || $name === '' || $price <= 0) {
            continue;
        }

        $stmt->execute([
            'sku' => $sku,
            'name' => $name,
            'description' => $description,
            'price' => $price,
            'stock' => $stock,
        ]);
        $count++;
    }
    $pdo->commit();
} catch (Throwable $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    respond(['success' => false, 'message' => 'Import failed', 'error' => $e->getMessage()], 500);
}

respond(['success' => true, 'imported' => $count]);
