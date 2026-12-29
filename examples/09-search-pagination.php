<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$db = labDb();
// คอลัมน์และทิศทางเรียงลำดับต้องเลือกจาก allowlist (ไม่ใช่ bind variable)
$allowed = ['name' => 'name', 'id' => 'id'];
$sort = $allowed['id'];
// selectLimit(SQL, number of rows, offset, bindvars)
$rs = $db->selectLimit("SELECT id, name FROM profiles ORDER BY $sort", 1, 1);
checkDb($rs, 'Paginate');
$row = $rs->fetchRow();
expect(is_array($row) && (int) $row['id'] === 2, 'Page 2 returns second row');
$rs->close();
