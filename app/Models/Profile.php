<?php

declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;

/** Model / Domain Entity: เก็บข้อมูลและเงื่อนไขของ Profile */
final readonly class Profile
{
    public function __construct(
        public int $id,
        public string $name,
        public string $occupation
    ) {
        // ป้องกันข้อมูลผิดเงื่อนไขตั้งแต่สร้าง Object
        if ($id < 1 || trim($name) === '' || trim($occupation) === '') {
            throw new InvalidArgumentException('Invalid profile data.');
        }
    }
}
