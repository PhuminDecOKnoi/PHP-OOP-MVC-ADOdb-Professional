<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

use App\Models\Profile;
// new สร้าง Instance; readonly ป้องกันการแก้ property หลังสร้างแล้ว
$profile = new Profile(1, 'ข้อมูลสมมติ', 'Developer');
expect($profile->id === 1, 'Typed domain entity');
try {
    new Profile(0, '', '');
    throw new RuntimeException('Invalid entity should fail.');
} catch (InvalidArgumentException) {
    expect(true, 'Domain validation rejects invalid values');
}
