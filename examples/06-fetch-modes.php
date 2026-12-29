<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$db = labDb();
// getAll() คืนทุกแถว / getRow() คืนแถวแรก; getOne() คืนค่าเดียว
$db->setFetchMode(ADODB_FETCH_ASSOC);
$all = $db->getAll('SELECT id, name FROM profiles ORDER BY id');
$row = $db->getRow('SELECT name FROM profiles WHERE id = ?', [1]);
$missing = $db->getRow('SELECT name FROM profiles WHERE id = ?', [999]);
expect(is_array($all) && count($all) === 2, 'getAll');
expect(is_array($row) && $row['name'] === 'สมชาย ตัวอย่าง', 'getRow associative');
expect($missing === [], 'No row is an empty array');
expect((int) $db->getOne('SELECT COUNT(*) FROM profiles') === 2, 'getOne');
