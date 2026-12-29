<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$db = labDb();
// ? คือ positional placeholder ของ MySQLi; array ส่งค่าตามลำดับ
$name = "ทดสอบ O'Connor";
checkDb($db->execute('INSERT INTO profiles (name, occupation) VALUES (?, ?)', [$name, 'Tester']), 'Bound insert');
expect($db->getOne('SELECT name FROM profiles WHERE name = ?', [$name]) === $name, 'Quote stored safely');
// payload เป็นข้อความทดสอบบน fixture ของเราเท่านั้น ไม่ใช่ SQL ที่นำไปรันโดยตรง
$payload = "' OR 1=1 -- ";
expect($db->getRow('SELECT id FROM profiles WHERE name = ?', [$payload]) === [], 'Injection payload treated as value');
