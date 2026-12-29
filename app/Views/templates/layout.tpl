{* Base layout: HTML โครงหลักใช้ซ้ำกับหน้าอื่นผ่าน block *}
<!doctype html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{block name="title"}PHP MVC · Smarty{/block}</title>
</head>
<body>
    <main>
        {* Child template กำหนดเนื้อหาของ block นี้ *}
        {block name="content"}{/block}
    </main>
</body>
</html>
