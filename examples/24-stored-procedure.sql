-- Optional: MySQL client เท่านั้น ใน disposable training database
-- ไม่อยู่ใน automated labs และต้องมี CREATE ROUTINE / EXECUTE privileges
-- Routine อ่านข้อมูลสมมติอย่างเดียว จัดการชื่อ routine / migration ก่อนรันซ้ำ
DELIMITER //
CREATE PROCEDURE lesson_profile_by_id(IN requested_id INT UNSIGNED)
SQL SECURITY INVOKER
READS SQL DATA
BEGIN
    SELECT id, name, occupation
    FROM profiles
    WHERE id = requested_id;
END //
DELIMITER ;

CALL lesson_profile_by_id(1);
