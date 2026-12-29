<?php

declare(strict_types=1);

namespace App\Core;

use ADOConnection;
use RuntimeException;

/**
 * Connection Factory: แยกการสร้าง ADOdb Object ออกจาก Model/Controller
 */
final class Database
{
    public static function connect(): ADOConnection
    {
        // อ่านค่าจาก environment เท่านั้น ห้ามใส่รหัสผ่านจริงใน source code
        $host = getenv('DB_HOST') ?: '127.0.0.1';
        $port = filter_var(getenv('DB_PORT') ?: '3306', FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 65535],
        ]);
        $database = getenv('DB_NAME') ?: 'adodb_learning';
        $user = getenv('DB_USER') ?: 'adodb_student';
        $password = getenv('DB_PASSWORD');

        if ($password === false || $port === false) {
            throw new RuntimeException('Set DB_PASSWORD and a valid DB_PORT.');
        }

        // ADONewConnection() เป็น factory function ของ ADOdb (ไม่ใช่ PHP built-in)
        $db = \ADONewConnection('mysqli');
        if (!$db instanceof ADOConnection) {
            throw new RuntimeException('Cannot initialize ADOdb mysqli.');
        }

        // ADOdb แนะนำ setConnectionParameter() ก่อน connect() สำหรับ MySQLi
        // API PHPDoc รับ string; mysqli driver รองรับ numeric string สำหรับ option และ port
        $db->setConnectionParameter((string) MYSQLI_SET_CHARSET_NAME, 'utf8mb4');
        $db->setConnectionParameter('port', (string) $port);

        // ห้ามเปิด debug ใน production เพราะอาจแสดง SQL/ข้อมูลสำคัญ
        $db->debug = false;
        if (!$db->connect($host, $user, $password, $database)) {
            throw new RuntimeException('Database connection failed.');
        }

        // กำหนดให้ getRow/getAll คืน Associative Array
        $db->setFetchMode(ADODB_FETCH_ASSOC);
        return $db;
    }
}
