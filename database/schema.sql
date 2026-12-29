-- สำหรับฐานข้อมูลฝึก adodb_learning เท่านั้น
-- ใช้บัญชีที่มีสิทธิ์เฉพาะฐานข้อมูลฝึก; ไม่ลบหรือแทนที่ตารางเดิม
CREATE TABLE IF NOT EXISTS profiles (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    occupation VARCHAR(120) NOT NULL,
    version INT UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ข้อมูลสมมติสำหรับหน้า MVC; ไม่เขียนทับข้อมูลเดิม
INSERT IGNORE INTO profiles (id, name, occupation)
VALUES (1, 'สมชาย ตัวอย่าง', 'Software Developer'),
       (2, 'นภา ตัวอย่าง', 'Database Engineer');
