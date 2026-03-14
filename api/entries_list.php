<?php
require_once __DIR__ . '/bootstrap_api.php';
$stmt = db()->prepare('SELECT e.id, e.count_type, e.count_date, e.document_no, e.status, c.code AS category_code
    FROM inventory_entries e
    INNER JOIN pdf_categories c ON c.id = e.category_id
    WHERE e.user_id = ?
    ORDER BY e.id DESC');
$stmt->execute([$user['id']]);
json_response(['ok' => true, 'entries' => $stmt->fetchAll()]);
