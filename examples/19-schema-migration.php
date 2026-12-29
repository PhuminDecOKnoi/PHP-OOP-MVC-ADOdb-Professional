<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$db = \App\Core\Database::connect();
// Data Dictionary library ต้อง include แยกตามเอกสาร ADOdb v5
require_once dirname(__DIR__) . '/vendor/adodb/adodb-php/adodb-datadict.inc.php';
$dict = NewDataDictionary($db);
$sql = $dict->createTableSQL('lesson_schema_example', 'id I KEY, name C(80)');
// เพียง generate SQL เพื่อ review ไม่ execute DDL ในฐานข้อมูลจริง
expect(is_array($sql) && count($sql) > 0, 'Generated database-specific DDL');
print_r($sql);
