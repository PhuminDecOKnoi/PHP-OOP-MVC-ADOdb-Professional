-- Single Page MVC lab: ใช้เฉพาะฐานข้อมูลฝึก adodb_learning
-- ไม่แก้ไขตาราง profiles ของ MVC application หลัก
CREATE TABLE IF NOT EXISTS single_page_profiles (
    id INT UNSIGNED PRIMARY KEY,
    name_th VARCHAR(150) NOT NULL,
    name_en VARCHAR(150) NOT NULL,
    occupation VARCHAR(200) NOT NULL,
    biography TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ใช้ข้อมูลสมมติเท่านั้น; ไม่เผยแพร่ประวัติบุคคลจริง
INSERT IGNORE INTO single_page_profiles
    (id, name_th, name_en, occupation, biography)
VALUES
    (1, 'บุคคล ตัวอย่าง', 'Demo Profile', 'Software Developer',
     'สนใจการพัฒนาโปรแกรม ฐานข้อมูล และการเรียนรู้ด้วยตนเอง'),
    (2, 'ทดสอบการแสดงผล', 'Escaping & Test', 'Test Fixture',
     '<script>alert(1)</script>');

-- แถว 2 ใช้ทดสอบการแสดงข้อความที่ไม่ควรถูกตีความเป็น HTML เท่านั้น
