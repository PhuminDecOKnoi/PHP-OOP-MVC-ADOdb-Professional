<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$db = labDb();
// CREATE
checkDb($db->execute('INSERT INTO profiles (name, occupation) VALUES (?, ?)', ['ทดสอบ', 'Tester']), 'Create');
$id = (int) $db->insert_ID();
// READ
expect($db->getOne('SELECT name FROM profiles WHERE id = ?', [$id]) === 'ทดสอบ', 'Read');
// UPDATE
checkDb($db->execute('UPDATE profiles SET occupation = ? WHERE id = ?', ['Engineer', $id]), 'Update');
expect((int) $db->affected_rows() === 1, 'Exactly one updated row');
// DELETE
checkDb($db->execute('DELETE FROM profiles WHERE id = ?', [$id]), 'Delete');
expect($db->getRow('SELECT id FROM profiles WHERE id = ?', [$id]) === [], 'Deleted only lab record');
