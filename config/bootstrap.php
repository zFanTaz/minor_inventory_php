<?php
session_start();
require_once __DIR__ . '/db.php';

function json_response(array $payload, int $status = 200): void
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function current_user(): ?array
{
    if (empty($_SESSION['user_id'])) {
        return null;
    }

    $stmt = db()->prepare('SELECT u.id, u.username, u.display_name, u.branch_id, b.code AS branch_code, b.name AS branch_name
        FROM users u
        INNER JOIN branches b ON b.id = u.branch_id
        WHERE u.id = ? LIMIT 1');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();
    return $user ?: null;
}

function require_auth(): array
{
    $user = current_user();
    if (!$user) {
        if (str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/api/')) {
            json_response(['ok' => false, 'message' => 'Unauthorized'], 401);
        }
        header('Location: index.php');
        exit;
    }
    return $user;
}

function translations(): array
{
    return [
        'th' => [
            'settingsTitle' => 'ตั้งค่า',
            'settingsTopbar' => 'ตั้งค่า',
            'thai' => 'ภาษาไทย',
            'english' => 'ENGLISH',
            'loginButton' => 'เข้าสู่ระบบ',
            'loginTitle' => 'Inventory Counting & WOS Client',
            'usernamePlaceholder' => 'ชื่อผู้ใช้',
            'passwordPlaceholder' => 'รหัสผ่าน',
            'alertLogin' => 'กรุณากรอกชื่อผู้ใช้และรหัสผ่าน',
            'alertSave' => 'บันทึกการตั้งค่าเรียบร้อยแล้ว',
            'alertSync' => 'เริ่มการซิงก์ข้อมูล',
            'dailyTitle' => 'DAILY',
            'weeklyTitle' => 'WEEKLY',
            'monthlyTitle' => 'MONTHLY',
            'syncTitle' => 'ซิงค์ & แบบร่าง',
            'dailySubtitle' => 'กรุณาเลือก Daily',
            'weeklySubtitle' => 'กรุณาเลือกสัปดาห์',
            'monthlySubtitle' => 'กรุณาเลือกเดือน',
            'menuDaily' => 'DAILY',
            'menuWeekly' => 'WEEKLY',
            'menuMonthly' => 'MONTHLY',
            'menuSync' => 'ซิงค์ & แบบร่าง',
            'menuSettings' => 'ตั้งค่า',
            'logout' => 'ออกจากระบบ',
            'weekLabel' => 'สัปดาห์',
            'periodLabel' => 'เดือน',
            'yearLabel' => 'ปี',
            'ok' => 'ตกลง',
            'enterButton' => 'ENTER',
            'syncSmallTitle' => 'ซิงก์',
            'readyToSync' => 'พร้อมซิงก์',
            'draft' => 'แบบร่าง',
            'countingType' => 'ประเภทการนับ',
            'countingDate' => 'วันที่นับ',
            'syncHead' => 'ซิงก์',
            'emptySync' => 'ยังไม่มีข้อมูลที่บันทึก',
            'entryTitleSuffix' => 'บันทึกข้อมูล',
            'entryCountTypeLabel' => 'ประเภทการนับ',
            'entryDateLabel' => 'วันที่นับ',
            'entryDocLabel' => 'เลขที่เอกสาร',
            'entryStatusLabel' => 'สถานะ',
            'entryRemarkLabel' => 'หมายเหตุ',
            'entryCancel' => 'ยกเลิก',
            'entrySave' => 'บันทึก',
            'statusDraft' => 'แบบร่าง',
            'statusReady' => 'พร้อมซิงก์',
            'entrySaved' => 'บันทึกข้อมูลเรียบร้อยแล้ว',
            'documentPlaceholder' => 'DOC-001',
            'remarkPlaceholder' => 'กรอกรายละเอียดเพิ่มเติม',
            'entryCategoryLabel' => 'หมวดหมู่ PDF',
            'entryItemHead' => 'รายการสินค้า',
            'entryCostHead' => 'ต้นทุนมาตรฐาน',
            'entryUnitHead' => 'หน่วย',
            'entryCountHead' => 'จำนวน',
            'entryEmptyTable' => 'ไม่พบรายการในหมวดที่เลือก',
            'actionsHead' => 'จัดการ',
            'editBtn' => 'แก้ไข',
            'deleteBtn' => 'ลบ',
            'confirmDelete' => 'ต้องการลบข้อมูลนี้ใช่หรือไม่',
        ],
        'en' => [
            'settingsTitle' => 'Settings',
            'settingsTopbar' => 'SETTINGS',
            'thai' => 'THAI',
            'english' => 'ENGLISH',
            'loginButton' => 'LOGIN',
            'loginTitle' => 'Inventory Counting & WOS Client',
            'usernamePlaceholder' => 'Username',
            'passwordPlaceholder' => 'Password',
            'alertLogin' => 'Please enter username and password',
            'alertSave' => 'Settings saved successfully',
            'alertSync' => 'Start syncing data',
            'dailyTitle' => 'DAILY',
            'weeklyTitle' => 'WEEKLY',
            'monthlyTitle' => 'MONTHLY',
            'syncTitle' => 'SYNC & DRAFT',
            'dailySubtitle' => 'Please select daily',
            'weeklySubtitle' => 'Please select week',
            'monthlySubtitle' => 'Please select month',
            'menuDaily' => 'DAILY',
            'menuWeekly' => 'WEEKLY',
            'menuMonthly' => 'MONTHLY',
            'menuSync' => 'Sync & Draft',
            'menuSettings' => 'Settings',
            'logout' => 'Logout',
            'weekLabel' => 'Week',
            'periodLabel' => 'Month',
            'yearLabel' => 'Year',
            'ok' => 'OK',
            'enterButton' => 'ENTER',
            'syncSmallTitle' => 'Sync',
            'readyToSync' => 'Ready to Sync',
            'draft' => 'Draft',
            'countingType' => 'Counting Type',
            'countingDate' => 'Counting Date',
            'syncHead' => 'Sync',
            'emptySync' => 'No saved items yet',
            'entryTitleSuffix' => 'ENTRY',
            'entryCountTypeLabel' => 'Counting Type',
            'entryDateLabel' => 'Counting Date',
            'entryDocLabel' => 'Document No.',
            'entryStatusLabel' => 'Status',
            'entryRemarkLabel' => 'Remark',
            'entryCancel' => 'Cancel',
            'entrySave' => 'Save',
            'statusDraft' => 'Draft',
            'statusReady' => 'Ready to Sync',
            'entrySaved' => 'Entry saved successfully',
            'documentPlaceholder' => 'DOC-001',
            'remarkPlaceholder' => 'Enter additional details',
            'entryCategoryLabel' => 'PDF Category',
            'entryItemHead' => 'Description',
            'entryCostHead' => 'Std. Cost',
            'entryUnitHead' => 'Unit',
            'entryCountHead' => 'Count',
            'entryEmptyTable' => 'No items found in the selected category',
            'actionsHead' => 'Actions',
            'editBtn' => 'Edit',
            'deleteBtn' => 'Delete',
            'confirmDelete' => 'Do you want to delete this entry?',
        ],
    ];
}
