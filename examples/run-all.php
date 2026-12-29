<?php

declare(strict_types=1);

// รันตัวอย่างแยก process เพื่อแยก Connection, temp table และข้อผิดพลาดของแต่ละบท
$files = glob(__DIR__ . '/[0-9][0-9]-*.php') ?: [];
sort($files);
if ($files === []) {
    throw new RuntimeException('No lesson scripts found.');
}
$failed = [];
foreach ($files as $file) {
    echo PHP_EOL . '=== ' . basename($file) . ' ===' . PHP_EOL;
    passthru(escapeshellarg(PHP_BINARY) . ' ' . escapeshellarg($file), $status);
    if ($status !== 0) {
        $failed[] = basename($file);
    }
}
if ($failed !== []) {
    fwrite(STDERR, 'Failed: ' . implode(', ', $failed) . PHP_EOL);
    exit(1);
}
echo PHP_EOL . count($files) . ' executable labs passed.' . PHP_EOL;
