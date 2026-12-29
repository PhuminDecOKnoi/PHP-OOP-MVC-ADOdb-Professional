<?php

declare(strict_types=1);

require __DIR__ . '/bootstrap.php';

// แต่ละ connection มี temporary table และ transaction scope เป็นของตนเอง
$a = labDb();
$b = labDb();
checkDb($a->execute('INSERT INTO profiles (name, occupation) VALUES (?, ?)', ['Only A', 'Tester']), 'Write A');
expect((int) $a->getOne('SELECT COUNT(*) FROM profiles') === 3, 'A has extra row');
expect((int) $b->getOne('SELECT COUNT(*) FROM profiles') === 2, 'B remains separate');
$a->close();
$b->close();
