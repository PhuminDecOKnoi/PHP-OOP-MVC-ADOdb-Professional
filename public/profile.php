<?php

declare(strict_types=1);

namespace Example\SinglePage;

use ADOConnection;
use RuntimeException;
use Smarty\Smarty;
use Throwable;

// Single Page MVC: โค้ดแอปทั้งหมดอยู่ในไฟล์นี้
// Composer ยังติดตั้ง ADOdb และ Smarty ใน vendor/ ตามมาตรฐาน PHP
require_once dirname(__DIR__) . '/vendor/autoload.php';

// ========================================================
// 1. MODEL — PHP OOP + ADOdb
// ========================================================

final readonly class ProfileModel
{
    // Dependency Injection: รับ ADOdb Connection จาก Bootstrap
    public function __construct(private ADOConnection $db)
    {
    }

    /** @return array{name_th: string, name_en: string, occupation: string, biography: string}|null */
    public function getProfile(int $id): ?array
    {
        // Parameter Binding: ส่งค่า ID ผ่าน placeholder ไม่ต่อ string เข้า SQL
        // ใช้ตารางตัวอย่างแยกจาก profiles ของ MVC application หลัก
        $sql = 'SELECT name_th, name_en, occupation, biography
                FROM single_page_profiles
                WHERE id = ?';

        $row = $this->db->getRow($sql, [$id]);

        // ADOdb getRow() คืน false เมื่อ query ล้มเหลว
        if ($row === false) {
            throw new RuntimeException('Database query failed.');
        }

        // Array ว่างแปลว่าไม่พบข้อมูล (404) ไม่ใช่ database failure (500)
        if ($row === []) {
            return null;
        }

        // ตรวจสอบชนิดข้อมูลจริงก่อนส่งเข้า View; ไม่ส่ง object ของ DB
        $nameTh = $row['name_th'] ?? null;
        $nameEn = $row['name_en'] ?? null;
        $occupation = $row['occupation'] ?? null;
        $biography = $row['biography'] ?? null;

        if (!is_string($nameTh) || !is_string($nameEn)
            || !is_string($occupation) || !is_string($biography)) {
            throw new RuntimeException('Invalid profile record.');
        }

        return [
            'name_th' => $nameTh,
            'name_en' => $nameEn,
            'occupation' => $occupation,
            'biography' => $biography,
        ];
    }
}

// ========================================================
// 2. VIEW — Smarty Template Engine (template inline)
// ========================================================

final readonly class ProfileView
{
    public function __construct(private Smarty $smarty)
    {
    }

    /** @param array{name_th: string, name_en: string, occupation: string, biography: string} $profile */
    public function render(array $profile, string $nonce): string
    {
        // assign(): ส่งข้อมูลให้ Template โดยไม่สร้าง HTML ด้วยการต่อ SQL/PHP
        $this->smarty->assign('profile', $profile);
        $this->smarty->assign('nonce', $nonce);

        // Nowdoc: PHP ไม่ interpolate ตัวแปรของ Smarty ภายในข้อความ
        // Template source เป็นข้อความคงที่ที่ผู้พัฒนาควบคุมเท่านั้น
        $template = <<<'SMARTY'
<!doctype html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{$profile.name_en} — My Professional Profile</title>

    <style nonce="{$nonce}">
        {* literal: ไม่ให้ Smarty ตีความวงเล็บปีกกาของ CSS *}
        {literal}
        body {
            margin: 0;
            padding: 32px 20px;
            font-family: system-ui, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }
        .profile {
            max-width: 720px;
            margin: 36px auto;
            padding: clamp(20px, 5vw, 40px);
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 8px 30px #00000012;
        }
        h1 { margin: 0 0 8px; font-size: clamp(1.6rem, 4vw, 2.4rem); }
        .name-en { margin: 0; color: #475569; }
        .occupation { color: #087f5b; font-weight: 600; }
        hr { border: 0; border-top: 1px solid #cbd5e1; }
        p { line-height: 1.7; overflow-wrap: anywhere; }
        {/literal}
    </style>
</head>
<body>
    <main class="profile">
        {* ค่าจาก ADOdb ถูก escape อัตโนมัติใน Smarty *}
        <h1>{$profile.name_th}</h1>
        <p class="name-en" lang="en">{$profile.name_en}</p>
        <p class="occupation">{$profile.occupation}</p>
        <hr>
        <h2>About Me</h2>
        <p>{$profile.biography}</p>
    </main>
</body>
</html>
SMARTY;

        // string: resource ประมวลผล Template ภายในไฟล์ PHP เดียว
        // fetch() คืน HTML String ให้ Controller; ไม่ echo จาก Model
        return $this->smarty->fetch('string:' . $template);
    }
}

// ========================================================
// 3. CONTROLLER — PHP OOP
// ========================================================

final readonly class ProfileController
{
    public function __construct(
        private ProfileModel $model,
        private ProfileView $view,
    ) {
    }

    public function show(int $id, string $nonce): void
    {
        // Controller ประสาน Model และ View เท่านั้น
        $profile = $this->model->getProfile($id);

        if ($profile === null) {
            http_response_code(404);
            echo 'Profile not found.';
            return;
        }

        echo $this->view->render($profile, $nonce);
    }
}

// ========================================================
// 4. BOOTSTRAP — Configuration & Dependency Injection
// ========================================================

// อ่านเฉพาะข้อมูลสมมติจากฐานข้อมูลฝึก — ไม่เปิด write endpoint
header('Content-Type: text/html; charset=UTF-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

// URL นี้เป็นตัวอย่างแยกจาก Front Controller หลัก
$path = parse_url($_SERVER['REQUEST_URI'] ?? '/profile.php', PHP_URL_PATH);
if ($path !== '/profile.php') {
    http_response_code(404);
    echo 'Not found.';
    return;
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    http_response_code(405);
    header('Allow: GET');
    echo 'Method not allowed.';
    return;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT, [
    'options' => ['min_range' => 1],
]);

if (isset($_GET['id']) && ($id === false || $id === null)) {
    http_response_code(400);
    echo 'Invalid profile ID.';
    return;
}

try {
    // อ่าน config จาก environment; ห้ามเก็บรหัสผ่านจริงใน GitHub
    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = filter_var(getenv('DB_PORT') ?: '3306', FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1, 'max_range' => 65535],
    ]);
    $database = getenv('DB_NAME') ?: 'adodb_learning';
    $user = getenv('DB_USER') ?: 'adodb_student';
    $password = getenv('DB_PASSWORD');

    if ($password === false || $port === false) {
        throw new RuntimeException('Database configuration missing.');
    }

    // ADONewConnection(): สร้าง ADOdb adapter สำหรับ MySQLi
    $db = \ADONewConnection('mysqli');
    if (!$db instanceof ADOConnection) {
        throw new RuntimeException('Cannot initialize ADOdb.');
    }

    // ADOdb v5 รับ numeric string ตาม PHPDoc ของ setConnectionParameter()
    $db->setConnectionParameter((string) MYSQLI_SET_CHARSET_NAME, 'utf8mb4');
    $db->setConnectionParameter('port', (string) $port);

    $db->debug = false;
    if (!$db->connect($host, $user, $password, $database)) {
        throw new RuntimeException('Database connection failed.');
    }

    $db->setFetchMode(ADODB_FETCH_ASSOC);

    // Smarty compiles templates to PHP — ต้องเก็บนอก document root
    $compileDir = dirname(__DIR__) . '/var/smarty/single-page/compile';
    $cacheDir = dirname(__DIR__) . '/var/smarty/single-page/cache';

    foreach ([$compileDir, $cacheDir] as $directory) {
        if (!is_dir($directory) && !@mkdir($directory, 0700, true)
            && !is_dir($directory)) {
            throw new RuntimeException('Cannot create Smarty directory.');
        }
        if (!is_writable($directory)) {
            throw new RuntimeException('Smarty directory is not writable.');
        }
    }

    $smarty = new Smarty();
    $smarty->setCompileDir($compileDir);
    $smarty->setCacheDir($cacheDir);
    $smarty->setEscapeHtml(true); // HTML text/quoted attributes เท่านั้น
    $smarty->setCaching(Smarty::CACHING_OFF);

    // CSP nonce อนุญาตเฉพาะ style block ของเราต่อ request
    // ไม่มี script หรือ external resource ในหน้า profile นี้
    $nonce = base64_encode(random_bytes(18));
    header("Content-Security-Policy: default-src 'none'; style-src 'nonce-$nonce'; base-uri 'none'; frame-ancestors 'none'; form-action 'none'");

    // Composition root: สร้าง Model, View และ Controller ในไฟล์เดียว
    $model = new ProfileModel($db);
    $view = new ProfileView($smarty);
    $controller = new ProfileController($model, $view);

    $controller->show(is_int($id) ? $id : 1, $nonce);
} catch (Throwable $error) {
    // ไม่แสดง SQL, credentials หรือ stack trace ให้ผู้ใช้
    error_log('Single-page profile failed: ' . get_class($error));
    http_response_code(500);
    echo 'Unable to display profile.';
}
