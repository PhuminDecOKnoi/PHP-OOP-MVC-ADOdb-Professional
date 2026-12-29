<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

// ตรวจสภาพแวดล้อมก่อนเริ่ม; Composer autoload โหลด third-party และ App namespace
expect(PHP_VERSION_ID >= 80500 && PHP_VERSION_ID < 80600, 'PHP 8.5 runtime');
expect(extension_loaded('mysqli'), 'mysqli loaded');
expect(class_exists(\App\Core\Database::class), 'PSR-4 autoload');
