<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

// ADOdb v5 แยก Active Record ออกจาก core
require_once dirname(__DIR__) . '/vendor/adodb/adodb-php/adodb-active-record.inc.php';
$db = \App\Core\Database::connect();

// ใช้ตาราง profiles ที่ติดตั้ง schema.sql ไว้ (read-only ใน lab นี้)
checkDb(ADOdb_Active_Record::setDatabaseAdapter($db), 'Set adapter');
$profile = new ADOdb_Active_Record('profiles');
// MySQL บน Linux อาจแยกตัวพิมพ์ใหญ่/เล็กของชื่อตาราง
// NATIVE รักษาชื่อ profiles ตาม schema และ quote identifier ด้วย driver
$profile->_quoteNames = 'NATIVE';
checkDb($profile->load('id = ?', [1]), 'Load record');
expect((int) $profile->id === 1, 'Active Record loaded');
// Repository Pattern ยังคงเป็นแนวทางหลักของ MVC app
