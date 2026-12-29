<?php

declare(strict_types=1);

use App\Core\SmartyFactory;
use App\Models\Profile;
use App\Views\SmartyView;
use PHPUnit\Framework\TestCase;

final class SmartyViewTest extends TestCase
{
    private function view(): SmartyView
    {
        return new SmartyView(SmartyFactory::create());
    }

    public function testRendersLayoutAndData(): void
    {
        $html = $this->view()->renderProfiles([new Profile(1, 'สมชาย & นภา', 'Engineer')]);
        self::assertStringContainsString('<title>ADOdb MVC — Profile Directory</title>', $html);
        self::assertStringContainsString('สมชาย &amp; นภา', $html);
        self::assertStringNotContainsString('&amp;amp;', $html);
        self::assertStringContainsString('href="?id=1"', $html);
    }

    public function testEscapesUntrustedHtml(): void
    {
        // ข้อมูลสมมติที่ใช้ทดสอบ XSS เท่านั้น; ไม่ให้เป็น executable markup
        $html = $this->view()->renderProfiles([new Profile(1, '<script>alert(1)</script>', '"Test"')]);
        self::assertStringNotContainsString('<script>', $html);
        self::assertStringContainsString('&lt;script&gt;', $html);
        self::assertStringContainsString('&quot;Test&quot;', $html);
    }

    public function testEmptyListDoesNotExposePreviousRows(): void
    {
        $view = $this->view();
        $view->renderProfiles([new Profile(1, 'Previous row', 'Tester')]);
        $html = $view->renderProfiles([]);
        self::assertStringContainsString('ไม่พบข้อมูลบุคคล', $html);
        self::assertStringNotContainsString('Previous row', $html);
    }
}
