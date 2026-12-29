<?php

declare(strict_types=1);

use App\Repositories\AdoProfileRepository;
use PHPUnit\Framework\TestCase;

require_once dirname(__DIR__) . '/examples/bootstrap.php';

final class RepositoryIntegrationTest extends TestCase
{
    public function testTemporaryFixtureRepository(): void
    {
        // ทดสอบกับ MySQL จริงใน temporary table ไม่แก้ตาราง app
        $db = labDb();
        try {
            $repo = new AdoProfileRepository($db);
            self::assertCount(2, $repo->all());
            self::assertSame('สมชาย ตัวอย่าง', $repo->find(1)?->name);
            self::assertNull($repo->find(999));
            self::assertNull($repo->find(-1));
        } finally {
            $db->close();
        }
    }
}
