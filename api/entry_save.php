<?php
require_once __DIR__ . '/bootstrap_api.php';

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
    json_response(['ok' => false, 'message' => 'Invalid payload'], 422);
}

$id = isset($input['id']) ? (int)$input['id'] : 0;
$categoryId = (int)($input['category_id'] ?? 0);
$countType = trim((string)($input['count_type'] ?? ''));
$countDate = trim((string)($input['count_date'] ?? ''));
$documentNo = trim((string)($input['document_no'] ?? ''));
$status = trim((string)($input['status'] ?? 'draft'));
$remark = trim((string)($input['remark'] ?? ''));
$lines = $input['lines'] ?? [];

if ($categoryId <= 0 || $countType === '' || $countDate === '' || !in_array($status, ['draft', 'ready'], true)) {
    json_response(['ok' => false, 'message' => 'Missing required fields'], 422);
}

$pdo = db();
$pdo->beginTransaction();
try {
    if ($id > 0) {
        $check = $pdo->prepare('SELECT id FROM inventory_entries WHERE id = ? AND user_id = ? LIMIT 1');
        $check->execute([$id, $user['id']]);
        if (!$check->fetch()) {
            throw new RuntimeException('Entry not found');
        }

        $stmt = $pdo->prepare('UPDATE inventory_entries
            SET category_id = ?, count_type = ?, count_date = ?, document_no = ?, status = ?, remark = ?, updated_at = NOW()
            WHERE id = ? AND user_id = ?');
        $stmt->execute([$categoryId, $countType, $countDate, $documentNo, $status, $remark, $id, $user['id']]);
        $pdo->prepare('DELETE FROM inventory_entry_lines WHERE entry_id = ?')->execute([$id]);
        $entryId = $id;
    } else {
        $stmt = $pdo->prepare('INSERT INTO inventory_entries (user_id, branch_id, category_id, count_type, count_date, document_no, status, remark)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$user['id'], $user['branch_id'], $categoryId, $countType, $countDate, $documentNo, $status, $remark]);
        $entryId = (int)$pdo->lastInsertId();
    }

    if (is_array($lines)) {
        $lineStmt = $pdo->prepare('INSERT INTO inventory_entry_lines (entry_id, item_id, count_value) VALUES (?, ?, ?)');
        foreach ($lines as $line) {
            $itemId = (int)($line['item_id'] ?? 0);
            $countValue = (string)($line['count_value'] ?? '');
            if ($itemId > 0) {
                $lineStmt->execute([$entryId, $itemId, $countValue === '' ? null : $countValue]);
            }
        }
    }

    $pdo->commit();
    json_response(['ok' => true, 'entry_id' => $entryId]);
} catch (Throwable $e) {
    $pdo->rollBack();
    json_response(['ok' => false, 'message' => APP_DEBUG ? $e->getMessage() : 'Save failed'], 500);
}
