<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

// private cache directory ต่อ process เหมาะกับข้อมูลสมมติเท่านั้น
// ห้ามแชร์ cache ของข้อมูลผู้ใช้ต่างสิทธิ์ และห้ามเก็บใต้ public/
$ADODB_CACHE_DIR = sys_get_temp_dir() . '/adodb-lesson-' . bin2hex(random_bytes(12));
if (!mkdir($ADODB_CACHE_DIR, 0700)) {
    throw new RuntimeException('Cannot create cache directory.');
}

$db = labDb();
$sql = 'SELECT id, name FROM profiles ORDER BY id';
try {
    // TTL 60 วินาที — cacheGetAll เก็บผล query; หลังแก้ข้อมูลต้อง invalidate
    $first = $db->cacheGetAll(60, $sql);
    $second = $db->cacheGetAll(60, $sql);
    expect(is_array($first) && count($first) === 2 && $first === $second, 'Repeated cached query');
    checkDb($db->execute('INSERT INTO profiles (name, occupation) VALUES (?, ?)', ['New', 'Tester']), 'Insert lab row');
    $db->cacheFlush($sql);
    $fresh = $db->cacheGetAll(60, $sql);
    expect(is_array($fresh) && count($fresh) === 3, 'Cache invalidation');
} finally {
    $db->cacheFlush();
    // ลบเฉพาะ directory ที่ process นี้สร้างเอง
    if (is_dir($ADODB_CACHE_DIR)) {
        $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($ADODB_CACHE_DIR, FilesystemIterator::SKIP_DOTS),
        RecursiveIteratorIterator::CHILD_FIRST
    );
    foreach ($iterator as $item) {
        if ($item->isLink() || $item->isFile()) {
            unlink($item->getPathname());
        } elseif ($item->isDir()) {
            rmdir($item->getPathname());
        }
    }
        rmdir($ADODB_CACHE_DIR);
    }
}
