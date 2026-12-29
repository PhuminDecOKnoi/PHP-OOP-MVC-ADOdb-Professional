<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$db = labDb();
// Optimistic Locking: version ใน WHERE ต้องตรงกับ version ที่อ่านมา
$previous = (int) $db->getOne('SELECT version FROM profiles WHERE id = ?', [1]);
$sql = 'UPDATE profiles SET occupation = ?, version = version + 1 WHERE id = ? AND version = ?';
checkDb($db->execute($sql, ['Senior Developer', 1, $previous]), 'First update');
expect((int) $db->affected_rows() === 1, 'First update accepted');
checkDb($db->execute($sql, ['Stale change', 1, $previous]), 'Stale update');
expect((int) $db->affected_rows() === 0, 'Stale version cannot overwrite newer data');
