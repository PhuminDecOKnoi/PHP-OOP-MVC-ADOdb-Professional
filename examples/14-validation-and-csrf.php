<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

// Code lab แบบ CLI: จำลอง input validation และ CSRF token comparison
// การนำไปใช้ใน form จริงต้องผูก token กับ session และตรวจทุก POST ที่เปลี่ยนข้อมูล
$token = bin2hex(random_bytes(32));
$submitted = $token;
expect(hash_equals($token, $submitted), 'Valid CSRF token');
expect(!hash_equals($token, 'wrong'), 'Invalid token rejected');
$name = trim('  ตัวอย่าง  ');
expect($name !== '' && strlen($name) <= 480, 'Name input validated');
expect(htmlspecialchars('<script>', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') === '&lt;script&gt;', 'HTML escaped');
