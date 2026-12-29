<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

// Database factory โหลด environment และเลือก mysqli driver
$db = \App\Core\Database::connect();
expect($db->isConnected(), 'ADOdb connected');
$db->close(); // ปิด connection เมื่อเสร็จงาน
