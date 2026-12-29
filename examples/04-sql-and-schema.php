<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

// CREATE TEMPORARY TABLE และ INSERT fixture ทำใน labDb() ไม่แตะตารางจริง
$db = labDb();
expect((int) $db->getOne('SELECT COUNT(*) FROM profiles') === 2, 'Seeded two rows');
