<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

// PHP built-ins สำหรับทดสอบ password hashing, authorization predicate และ XSS escape
// ไม่ใช่ระบบ authentication/session ที่พร้อม production
$password = 'example-password-for-lab-only';
$hash = password_hash($password, PASSWORD_DEFAULT);
expect(password_verify($password, $hash), 'Valid password');
expect(!password_verify('incorrect', $hash), 'Invalid password');
$canEdit = static fn (int $actorId, int $ownerId): bool => $actorId === $ownerId;
expect(!$canEdit(2, 1), 'Non-owner denied');
expect($canEdit(1, 1), 'Owner permitted');
expect(htmlspecialchars('<b>user</b>', ENT_QUOTES, 'UTF-8') === '&lt;b&gt;user&lt;/b&gt;', 'HTML escaped');
