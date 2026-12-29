<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

use App\Repositories\AdoProfileRepository;
use App\Services\ProfileService;
// Service รู้จัก repository ผ่าน interface จึงไม่ต้องรู้ SQL หรือ driver
$service = new ProfileService(new AdoProfileRepository(labDb()));
expect(count($service->listProfiles()) === 2, 'Service lists profiles');
expect($service->findProfile(1)?->name === 'สมชาย ตัวอย่าง', 'Service finds domain object');
