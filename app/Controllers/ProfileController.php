<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Services\ProfileService;
use JsonException;

final readonly class ProfileController
{
    public function __construct(private ProfileService $service)
    {
    }

    // Controller เตรียมข้อมูลให้ View เท่านั้น ไม่เขียน SQL
    public function index(): void
    {
        $profiles = $this->service->listProfiles();
        require __DIR__ . '/../Views/profiles.php';
    }

    /** @throws JsonException */
    public function show(int $id): void
    {
        $profile = $this->service->findProfile($id);
        if ($profile === null) {
            http_response_code(404);
            $this->json(['error' => 'Profile not found']);
            return;
        }

        $this->json([
            'id' => $profile->id,
            'name' => $profile->name,
            'occupation' => $profile->occupation,
        ]);
    }

    /** @param array<string, int|string> $data */
    private function json(array $data): void
    {
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
    }
}
