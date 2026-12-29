<?php

declare(strict_types=1);

use App\Models\Profile;
use App\Repositories\ProfileRepository;
use App\Services\ProfileService;
use PHPUnit\Framework\TestCase;

final class ProfileServiceTest extends TestCase
{
    public function testDelegatesToRepository(): void
    {
        $profile = new Profile(1, 'ตัวอย่าง', 'Engineer');
        $repo = new class ($profile) implements ProfileRepository {
            public function __construct(private Profile $profile) {}
            public function all(): array { return [$this->profile]; }
            public function find(int $id): ?Profile
            {
                return $id === $this->profile->id ? $this->profile : null;
            }
        };

        $service = new ProfileService($repo);
        self::assertSame([$profile], $service->listProfiles());
        self::assertSame($profile, $service->findProfile(1));
        self::assertNull($service->findProfile(999));
    }

    public function testRejectsInvalidProfile(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Profile(0, '', '');
    }
}
