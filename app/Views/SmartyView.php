<?php

declare(strict_types=1);

namespace App\Views;

use App\Models\Profile;
use Smarty\Smarty;

/** View adapter: แปลง Domain Object เป็นข้อมูลสำหรับ Template เท่านั้น */
final readonly class SmartyView
{
    public function __construct(private Smarty $smarty)
    {
    }

    /** @param list<Profile> $profiles */
    public function renderProfiles(array $profiles): string
    {
        // ส่งเฉพาะ scalar data ให้ View; ไม่ส่ง database connection หรือ domain methods
        $rows = array_map(
            static fn (Profile $profile): array => [
                'id' => $profile->id,
                'name' => $profile->name,
                'occupation' => $profile->occupation,
            ],
            $profiles
        );

        // assign() กำหนดตัวแปรใน Smarty; fetch() คืน HTML string
        // ชื่อ template คงที่จากโค้ด ไม่รับ resource path จาก HTTP input
        $this->smarty->assign('profiles', $rows);
        return $this->smarty->fetch('profiles.tpl');
    }
}
