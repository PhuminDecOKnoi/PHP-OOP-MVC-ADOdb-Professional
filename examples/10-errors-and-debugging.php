<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$db = labDb();
// จัดการทั้ง false-return และ exception ตาม driver/error configuration
$failed = false;
try {
    $failed = $db->execute('SELECT nonexistent_column FROM profiles') === false;
} catch (Throwable) {
    $failed = true;
}
expect($failed, 'Invalid query rejected');
// ไม่พิมพ์ SQL error/stack trace ให้ผู้ใช้
expect($db->isConnected(), 'Connection remains usable');
