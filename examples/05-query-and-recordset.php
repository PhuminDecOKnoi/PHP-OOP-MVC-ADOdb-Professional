<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

$db = labDb();
// execute() คืน Recordset; fetchRow() อ่านทีละแถวจนไม่มีผล
$rs = $db->execute('SELECT id, name FROM profiles ORDER BY id');
checkDb($rs, 'Select');
$names = [];
while ($row = $rs->fetchRow()) {
    $names[] = $row['name'];
    echo $row['name'] . PHP_EOL;
}
$rs->close(); // ปิด recordset
expect(count($names) === 2, 'Recordset iteration');
