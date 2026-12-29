<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$db = labDb();
// Granular Transaction: รูปแบบหนึ่งเท่านั้น ไม่ผสมกับ startTrans()
checkDb($db->beginTrans(), 'Begin transaction');
try {
    checkDb($db->execute('UPDATE profiles SET occupation = ? WHERE id = ?', ['Temporary change', 1]), 'Transactional update');
    // จำลอง business-rule failure แล้ว rollback โดยตั้งใจ
    checkDb($db->rollbackTrans(), 'Rollback');
} catch (Throwable $error) {
    $db->rollbackTrans();
    throw $error;
}
expect($db->getOne('SELECT occupation FROM profiles WHERE id = ?', [1]) === 'Developer', 'Rollback restored original value');
