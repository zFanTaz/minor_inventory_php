# Minor Food Inventory PHP + MySQL

โปรเจกต์นี้แปลงจากหน้า HTML/JS ต้นแบบให้เป็น PHP + MySQL พร้อมฐานข้อมูล

## ความต้องการ
- PHP 8.1+
- MySQL / MariaDB
- XAMPP หรือ Laragon ก็ได้

## วิธีติดตั้ง
1. คัดลอกโฟลเดอร์ `minor_inventory_php` ไปไว้ใน `htdocs`
2. สร้างฐานข้อมูลโดยรันไฟล์ `database/schema.sql`
3. แก้ค่าฐานข้อมูลใน `config/config.php`
4. เปิดผ่านเบราว์เซอร์ที่ `http://localhost/minor_inventory_php/`

## บัญชีเข้าใช้งานเริ่มต้น
- username: `admin`
- password: `admin123`

## ฟีเจอร์
- Login ด้วย PHP session
- สลับภาษา TH / EN และบันทึกลงฐานข้อมูล
- DAILY / WEEKLY / MONTHLY
- Entry แบบตาราง พร้อม dropdown หมวด PDF
- Save/Edit/Delete ใน Sync & Draft
- ข้อมูลรายการสินค้าจาก PDF ถูก seed ลง MySQL

## โครงสร้างหลัก
- `index.php` หน้า login
- `app.php` หน้าระบบหลัก
- `api/` backend endpoints
- `database/schema.sql` ฐานข้อมูลพร้อม sample data
- `assets/style.css` และ `assets/app.js`
