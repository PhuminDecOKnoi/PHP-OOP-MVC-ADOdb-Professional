<?php

declare(strict_types=1);

use App\Controllers\ProfileController;
use App\Core\Database;
use App\Core\SmartyFactory;
use App\Repositories\AdoProfileRepository;
use App\Services\ProfileService;
use App\Views\SmartyView;

// Front Controller: จุดเข้า Application; ให้ web root ชี้เฉพาะ public/
require dirname(__DIR__) . '/vendor/autoload.php';

header('X-Content-Type-Options: nosniff');
header('Content-Type: text/html; charset=UTF-8');
header("Content-Security-Policy: default-src 'none'; base-uri 'none'; frame-ancestors 'none'");

// Route allowlist: PHP development server อาจ fallback มาที่ index.php เมื่อ path ไม่มีจริง
// ไม่ render หน้า Profile สำหรับ path อื่น รวมถึง path ภายในของ Smarty
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if ($path !== '/' && $path !== '/index.php') {
    http_response_code(404);
    echo 'Not found';
    return;
}

// Starter นี้อ่านข้อมูลสมมติอย่างเดียว ไม่เปิดการเขียนผ่าน HTTP
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    echo 'Method not allowed';
    return;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);
if (isset($_GET['id']) && ($id === null || $id === false)) {
    http_response_code(400);
    echo 'Invalid profile ID';
    return;
}

try {
    $db = Database::connect();
    $repository = new AdoProfileRepository($db);
    $service = new ProfileService($repository);
    // Dependency Injection: PHP Controller ไม่สร้าง Template Engine เอง
    $view = new SmartyView(SmartyFactory::create());
    $controller = new ProfileController($service, $view);

    if (is_int($id)) {
        $controller->show($id);
    } else {
        $controller->index();
    }
} catch (Throwable $error) {
    // ไม่แสดง stack trace, credentials หรือ SQL errors ให้ Browser
    error_log('Profile request failed: ' . get_class($error));
    http_response_code(500);
    echo 'Unable to complete request';
}
