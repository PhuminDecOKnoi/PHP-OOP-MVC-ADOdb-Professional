<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

// ADOdb เป็น library ชั้นกลาง; PHP extension mysqli ทำงานกับ MySQL จริง
print_r(['PHP' => PHP_VERSION, 'mysqli' => extension_loaded('mysqli')]);
expect(function_exists('ADONewConnection'), 'ADOdb core loaded by Composer');
