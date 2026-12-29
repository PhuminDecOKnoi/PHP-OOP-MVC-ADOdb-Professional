<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

use App\Repositories\AdoProfileRepository;
// Dependency Injection: Model adapter รับ connection ที่เตรียมไว้
$db = labDb();
$repo = new AdoProfileRepository($db);
expect(count($repo->all()) === 2, 'Injected ADOdb connection');
expect($repo->find(999) === null, 'Repository maps missing row to null');
