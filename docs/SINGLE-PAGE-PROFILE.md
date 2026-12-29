# My Profile — Single Page MVC

**Professional Edition 2027 | PHP 8.5.x · ADOdb 5.22.12 · Smarty 5.9.5 · MySQL 8.4**

[เปิด Source Code: public/profile.php](../public/profile.php) — Model, View, Controller, Bootstrap ในไฟล์เดียวพร้อม Comment ภาษาไทย. ใช้ข้อมูลสมมติเท่านั้น ไม่ใช่โปรไฟล์บุคคลจริง.

## Architecture

```mermaid
flowchart TD
    B[Browser] --> C[ProfileController]
    C --> M[ProfileModel]
    M --> A[ADOdb Connection]
    A --> D[(MySQL single_page_profiles)]
    C --> V[ProfileView]
    V --> S[Smarty string resource]
    S --> B
```

Model ใช้ `getRow($sql, [$id])` อ่านข้อมูลจาก MySQL แบบ binding. View ใช้ `assign()`, `fetch('string:' . $template)` และ Nowdoc; Controller จัดการ not found แล้วให้ View render. Bootstrap สร้าง dependency และ config; ไม่มี SQL ใน View.

## Quick start

จาก root ของ repository (ไม่ใช่จาก public/):

```bash
composer install
export DB_HOST=127.0.0.1
export DB_PORT=3306
export DB_NAME=adodb_learning
export DB_USER=adodb_student
# กำหนด DB_PASSWORD ผ่าน environment/secret ของเครื่อง
mysql -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USER" -p "$DB_NAME" < database/schema.sql
mysql -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USER" -p "$DB_NAME" < database/single-page-profile.sql
php -S localhost:8080 -t public
```

สร้างฐานข้อมูลฝึกและ user ที่มีสิทธิ์เหมาะสมก่อนรัน SQL (runtime read-only ใช้ SELECT เท่านั้น; schema setup ต้องมีสิทธิ์ DDL/INSERT). ไม่ใช้ฐานข้อมูลจริง.

- [http://localhost:8080/profile.php](http://localhost:8080/profile.php) — Profile สมมติ (ID 1)
- [http://localhost:8080/profile.php?id=2](http://localhost:8080/profile.php?id=2) — ข้อมูลสำหรับทดสอบ HTML escaping
- `?id=999` — 404
- `?id=0` — 400
- POST — 405

PHP built-in server ใช้ local development เท่านั้น. แก้ seed สมมติใน [single-page-profile.sql](../database/single-page-profile.sql) หรือข้อมูลในฐานข้อมูลส่วนตัวเพื่อศึกษาการแสดงประวัติของตนเอง ไม่ commit ข้อมูลส่วนบุคคลจริง.

## Security and Quality Gates

- Bind value และ validate ID เป็น positive integer. ไม่เปิด write endpoint
- Smarty HTML auto-escape; template เป็น trusted static string ไม่รับ template source จาก request
- Response caching off; Cache-Control: no-store; CSP nonce สำหรับ static stylesheet
- Compiled templates อยู่ใน `var/smarty/single-page/` นอก `public/`, ไม่ commit
- CI: PHP lint, PHPStan Level 6 (รวม profile.php), 24 CLI labs, PHPUnit และ HTTP regression check สำหรับ HTML, 400, 404, 405, XSS escaping, headers, compiled-file isolation
- คง JSON API และ MVC app แบบแยกไฟล์เดิมไว้

ข้อจำกัด: Single Page MVC เป็น source-code example ไม่ใช่ production application; ไม่มี authentication/authorization หรือ CRUD write functionality. Composer dependencies, schema และ MySQL ยังต้องติดตั้ง. ระบบใหญ่ควรใช้ `app/Views/templates/*.tpl` และ Service/Repository ตามตัวอย่างหลัก.

## Official API references

- [ADOdb getRow](https://adodb.org/dokuwiki/doku.php?id=v5:reference:connection:getrow)
- [Smarty Template Resources](https://smarty-php.github.io/smarty/stable/api/resources/)
- [Smarty Configuring & HTML escaping](https://smarty-php.github.io/smarty/stable/api/configuring/)
- [Smarty Rendering](https://smarty-php.github.io/smarty/stable/api/rendering/)

Original code remains [MIT](../LICENSE); dependencies retain [upstream licenses](../THIRD_PARTY_NOTICES.md).
