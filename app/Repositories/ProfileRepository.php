<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Profile;

/** Interface ช่วยให้ Service ไม่ต้องผูกกับ ADOdb โดยตรง */
interface ProfileRepository
{
    /** @return list<Profile> */
    public function all(): array;

    public function find(int $id): ?Profile;
}
