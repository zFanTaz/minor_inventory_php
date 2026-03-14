<?php
require_once __DIR__ . '/bootstrap_api.php';
$language = $_POST['language'] ?? '';
if (!in_array($language, ['th', 'en'], true)) {
    json_response(['ok' => false, 'message' => 'Invalid language'], 422);
}
$stmt = db()->prepare('INSERT INTO user_settings (user_id, language_code) VALUES (?, ?)
    ON DUPLICATE KEY UPDATE language_code = VALUES(language_code)');
$stmt->execute([$user['id'], $language]);
json_response(['ok' => true]);
