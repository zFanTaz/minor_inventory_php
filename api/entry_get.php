<?php
require_once __DIR__ . '/bootstrap_api.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = db()->prepare('SELECT e.id, e.count_type, e.count_date, e.document_no, e.status, e.remark, e.category_id, c.code AS category_code
    FROM inventory_entries e
    INNER JOIN pdf_categories c ON c.id = e.category_id
    WHERE e.id = ? AND e.user_id = ? LIMIT 1');
$stmt->execute([$id, $user['id']]);
$entry = $stmt->fetch();
if (!$entry) {
    json_response(['ok' => false, 'message' => 'Not found'], 404);
}
$lineStmt = db()->prepare('SELECT item_id, count_value FROM inventory_entry_lines WHERE entry_id = ? ORDER BY item_id');
$lineStmt->execute([$id]);
$entry['lines'] = $lineStmt->fetchAll();
json_response(['ok' => true, 'entry' => $entry]);
