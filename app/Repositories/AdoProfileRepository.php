<?php

declare(strict_types=1);

namespace App\Repositories;

use ADOConnection;
use App\Models\Profile;
use RuntimeException;

/** Repository Adapter: เก็บ SQL และแปลง Record ให้เป็น Domain Object */
final class AdoProfileRepository implements ProfileRepository
{
    // Constructor Injection: รับ Connection จากภายนอก ไม่สร้างซ้ำในแต่ละ method
    public function __construct(private readonly ADOConnection $db)
    {
    }

    /** @return list<Profile> */
    public function all(): array
    {
        $rows = $this->db->getAll(
            'SELECT id, name, occupation FROM profiles ORDER BY id'
        );
        if (!is_array($rows)) {
            throw new RuntimeException('Cannot read profiles.');
        }

        $profiles = [];
        foreach ($rows as $row) {
            if (!is_array($row)) {
                throw new RuntimeException('Unexpected database record.');
            }
            $profiles[] = $this->hydrate($row);
        }
        return $profiles;
    }

    public function find(int $id): ?Profile
    {
        if ($id < 1) {
            return null;
        }

        // Parameter binding: ไม่ต่อค่าจากผู้ใช้เข้า SQL String
        $row = $this->db->getRow(
            'SELECT id, name, occupation FROM profiles WHERE id = ?',
            [$id]
        );

        // แยก Database error ออกจาก not found
        if (!is_array($row)) {
            throw new RuntimeException('Cannot read profile.');
        }

        return $row === [] ? null : $this->hydrate($row);
    }

    /** @param array<mixed> $row */
    private function hydrate(array $row): Profile
    {
        $id = filter_var($row['id'] ?? null, FILTER_VALIDATE_INT);
        $name = $row['name'] ?? null;
        $occupation = $row['occupation'] ?? null;

        if ($id === false || !is_string($name) || !is_string($occupation)) {
            throw new RuntimeException('Unexpected profile data.');
        }

        return new Profile($id, $name, $occupation);
    }
}
