<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/vendor/autoload.php';

use App\Core\Database;

// ทุก lab ที่เขียนข้อมูลจะสร้าง TEMPORARY TABLE เฉพาะ connection นี้
// ไม่ลบหรือแก้ไขตารางจริง; หลัง process จบ temporary table จะหายไป
function labDb(): ADOConnection
{
    $db = Database::connect();
    checkDb($db->execute(
        'CREATE TEMPORARY TABLE profiles (
            id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
            name VARCHAR(120) NOT NULL,
            occupation VARCHAR(120) NOT NULL,
            version INT UNSIGNED NOT NULL DEFAULT 1
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4'
    ), 'Create temporary table');

    checkDb($db->execute(
        'INSERT INTO profiles (name, occupation) VALUES (?, ?), (?, ?)',
        ['สมชาย ตัวอย่าง', 'Developer', 'นภา ตัวอย่าง', 'Engineer']
    ), 'Seed temporary records');
    return $db;
}

// ADOdb execute() คืน Recordset/empty recordset เมื่อสำเร็จ หรือ false เมื่อ fail
// ไม่ใช้ assert() ของ PHP เพราะอาจถูกปิดใน php.ini
function checkDb(mixed $result, string $operation): void
{
    if ($result === false) {
        throw new RuntimeException($operation . ' failed.');
    }
}

function expect(bool $condition, string $label): void
{
    if (!$condition) {
        throw new RuntimeException('FAIL: ' . $label);
    }
    echo "PASS: " . $label . PHP_EOL;
}
