<?php
require_once __DIR__ . '/bootstrap_api.php';
$categoryId = (int)($_GET['category_id'] ?? 0);
$stmt = db()->prepare('SELECT id, description, std_cost, unit_name FROM pdf_items WHERE category_id = ? ORDER BY id');
$stmt->execute([$categoryId]);
json_response(['ok' => true, 'items' => $stmt->fetchAll()]);
