<?php
require_once __DIR__ . '/bootstrap_api.php';
$stmt = db()->query('SELECT id, code, label_th, label_en FROM pdf_categories ORDER BY code');
json_response(['ok' => true, 'categories' => $stmt->fetchAll()]);
