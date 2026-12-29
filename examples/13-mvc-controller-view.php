<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

use App\Controllers\ProfileController;
use App\Core\SmartyFactory;
use App\Repositories\AdoProfileRepository;
use App\Services\ProfileService;
use App\Views\SmartyView;

// Controller -> Service -> Repository -> ADOdb; Smarty เป็น View Engine
$service = new ProfileService(new AdoProfileRepository(labDb()));
$view = new SmartyView(SmartyFactory::create());
$controller = new ProfileController($service, $view);

ob_start();
$controller->index();
$html = ob_get_clean();
expect(is_string($html) && str_contains($html, 'สมชาย ตัวอย่าง'), 'Smarty MVC renders seeded profile');
expect(str_contains($html, '<title>ADOdb MVC — Profile Directory</title>'), 'Smarty template inheritance');
