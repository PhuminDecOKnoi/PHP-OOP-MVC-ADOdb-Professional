<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$db = labDb();
// selectLimit() ให้ ADOdb จัดการ syntax limit/offset ตาม driver
$rs = $db->selectLimit('SELECT id FROM profiles ORDER BY id', 1);
checkDb($rs, 'Portable limit');
$row = $rs->fetchRow();
expect(is_array($row) && (int) $row['id'] === 1, 'First row selected');
$rs->close();
// Lab นี้ทดสอบ MySQL เท่านั้น; การย้าย DB ต้องทดสอบ Driver และ SQL เพิ่มเติม
