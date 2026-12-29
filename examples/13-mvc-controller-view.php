<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

use App\Controllers\ProfileController;
use App\Repositories\AdoProfileRepository;
use App\Services\ProfileService;
// Controller เรียก Service -> Repository -> ADOdb แล้วส่งผลให้ View
$controller = new ProfileController(new ProfileService(new AdoProfileRepository(labDb())));
ob_start();
$controller->index();
$html = ob_get_clean();
expect(is_string($html) && str_contains($html, 'สมชาย ตัวอย่าง'), 'MVC renders seeded profile');
