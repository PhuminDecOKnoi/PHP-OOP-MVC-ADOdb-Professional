<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

// อ่าน metadata ของตารางจริงในฐานข้อมูลฝึกที่ติดตั้ง schema.sql แล้ว
$db = \App\Core\Database::connect();
$columns = $db->metaColumns('profiles');
expect(is_array($columns) && count($columns) >= 3, 'Profile metadata available');
foreach ($columns as $column) {
    echo $column->name . PHP_EOL;
}
