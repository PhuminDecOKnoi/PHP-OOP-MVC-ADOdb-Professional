<?php
/** @var list<\App\Models\Profile> $profiles */
// View รับข้อมูลจาก Controller และ escape ทุกค่าก่อนแสดง HTML เพื่อป้องกัน XSS
?>
<!doctype html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ADOdb MVC — Profile Directory</title>
</head>
<body>
    <h1>ทะเบียนประวัติบุคคล (ข้อมูลสมมติ)</h1>
    <ul>
    <?php foreach ($profiles as $profile): ?>
        <li>
            <?= htmlspecialchars($profile->name, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
            — <?= htmlspecialchars($profile->occupation, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
            <a href="?id=<?= $profile->id ?>">JSON</a>
        </li>
    <?php endforeach; ?>
    </ul>
</body>
</html>
