<?php
require_once __DIR__ . '/bootstrap_api.php';
$input = json_decode(file_get_contents('php://input'), true);
$id = (int)($input['id'] ?? 0);
if ($id <= 0) {
    json_response(['ok' => false, 'message' => 'Invalid entry id'], 422);
}
$stmt = db()->prepare('DELETE FROM inventory_entries WHERE id = ? AND user_id = ?');
$stmt->execute([$id, $user['id']]);
json_response(['ok' => true]);
