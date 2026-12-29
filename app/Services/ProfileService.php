<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Profile;
use App\Repositories\ProfileRepository;

final readonly class ProfileService
{
    // Interface Injection ทำให้เขียน Unit Test ด้วย Fake Repository ได้
    public function __construct(private ProfileRepository $repository)
    {
    }

    /** @return list<Profile> */
    public function listProfiles(): array
    {
        return $this->repository->all();
    }

    public function findProfile(int $id): ?Profile
    {
        return $this->repository->find($id);
    }
}
