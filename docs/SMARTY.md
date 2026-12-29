# Smarty View Layer — Professional PHP OOP MVC

**Baseline:** Smarty 5.9.5 / PHP 8.5.x / Composer · 29 ธันวาคม 2026

Smarty เป็น Template Engine (third-party library) ไม่ใช่ PHP built-in และไม่ใช่ MVC framework. ADOdb ยังรับผิดชอบ data access; Controller เรียก Service แล้วส่งข้อมูลให้ View. ไม่ให้ template query ฐานข้อมูล, ตรวจสิทธิ์ หรือเขียน business logic.

## 1. Install & run

ใช้ `composer install` ใน project นี้ (เพิ่ม `smarty/smarty:^5.9.5` ใน composer.json แล้ว). สำหรับแอปใหม่: `composer require "smarty/smarty:^5.9.5"`. ตั้งค่า MySQL ตาม [Coding Laboratory](CODING.md) แล้วรัน:

```bash
php examples/13-mvc-controller-view.php
composer test
composer analyse
php -S localhost:8000 -t public
```

หน้า `/` เป็น HTML จาก Smarty; `/?id=1` คืน JSON โดยไม่ใช้ Smarty template.

## 2. File structure

```text
app/
  Core/SmartyFactory.php
  Controllers/ProfileController.php
  Views/
    SmartyView.php
    templates/
      layout.tpl
      profiles.tpl
var/smarty/
  compile/  # generated PHP, private, ignored by Git
  cache/    # private; response caching disabled
public/index.php
tests/SmartyViewTest.php
```

## 3. Flow / API

```mermaid
flowchart LR
    I[HTTP request] --> C[PHP Controller]
    C --> S[Service]
    S --> D[ADOdb Repository]
    D --> DB[(MySQL)]
    S --> C
    C --> V[SmartyView]
    V --> T[Smarty templates]
    T --> H[HTML response]
```

| Name | Type | Parameters / Return | Purpose |
|---|---|---|---|
| `new Smarty()` | Third-party class instantiation | no args → Smarty object | สร้าง engine |
| `setTemplateDir($dir)` | Method | directory string/array | แหล่ง .tpl |
| `setCompileDir($dir)` | Method | directory path | เก็บ compiled PHP นอก public |
| `setCacheDir($dir)` | Method | directory path | กำหนดที่เก็บ output cache |
| `setCaching(Smarty::CACHING_OFF)` | Method + class constant | caching mode | ไม่ cache HTML ของผู้ใช้ |
| `setEscapeHtml(true)` | Method | bool | HTML escaping อัตโนมัติ |
| `assign('profiles', $rows)` | Method | name, value | ส่งข้อมูลให้ template |
| `fetch('profiles.tpl')` | Method | trusted template name → string | render HTML ให้ Controller |
| `display('profiles.tpl')` | Method | trusted template name → output | แสดงผลทันที (ตัวอย่างหลักใช้ fetch เพื่อทดสอบง่าย) |

## 4. Coding

```php
// Controller: ไม่ใช้ require ไฟล์ HTML/PHP โดยตรงแล้ว
echo $this->view->renderProfiles($this->service->listProfiles());
```

```smarty
{extends file="layout.tpl"}
{block name="content"}
    {* วนลูปข้อมูลที่ assign จาก PHP; auto-escape เปิดที่ Factory *}
    {foreach $profiles as $profile}
        <p>{$profile.name} — {$profile.occupation}</p>
    {foreachelse}
        <p>ไม่พบข้อมูลบุคคล</p>
    {/foreach}
{/block}
```

อ่านโค้ดจริงพร้อม Comment: [Factory](../app/Core/SmartyFactory.php), [View adapter](../app/Views/SmartyView.php), [Layout](../app/Views/templates/layout.tpl), [Profile template](../app/Views/templates/profiles.tpl), [MVC lab](../examples/13-mvc-controller-view.php).

Expected: HTML มีชื่อสมมติ สมชาย ตัวอย่าง; หากไม่มีแถวจะแสดงข้อความไม่พบข้อมูล. `<script>` ที่เป็นข้อมูลต้องถูก escape เป็นข้อความ ไม่ใช่ HTML tag.

### Single Page MVC (Smarty string resource)

สำหรับตัวอย่างรวม PHP และ Smarty ไว้ในไฟล์เดียว ให้ศึกษา [public/profile.php](../public/profile.php) และ [คู่มือ My Profile](SINGLE-PAGE-PROFILE.md). ตัวอย่างหลักของ repository ยังคงใช้ `.tpl` แยกไฟล์; Single Page เป็นตัวอย่างสำหรับเรียนรู้เท่านั้น.

## 5. Security & regression

- ใช้ template ที่ผู้พัฒนาเชื่อถือได้เท่านั้น; ไม่รับชื่อไฟล์ template, template source หรือ resource URL จาก request.
- `setEscapeHtml(true)` เหมาะกับ HTML text และ quoted HTML attributes. ไม่ใช่ sanitization สำหรับ JavaScript, URL หรือ CSS context; ไม่ใช้ `nofilter` กับข้อมูลผู้ใช้. id ใน link เป็น integer จาก domain.
- ไม่ส่ง db connection, secrets หรือ object ที่มี business methods ให้ template; ส่ง array ของ scalar values.
- `var/smarty/` ต้องเขียนได้โดย user ของ PHP, นอก web root, ไม่แชร์สิทธิ์เขียนกับผู้ไม่เกี่ยวข้อง. Runtime artifacts ไม่ commit.
- `CACHING_OFF` หลีกเลี่ยงการนำ response ของผู้ใช้หนึ่งไปแสดงอีกผู้ใช้; template compilation ไม่ใช่ response caching.
- [SmartyViewTest](../tests/SmartyViewTest.php) ตรวจ layout, HTML/quote escaping, ไม่ double-escape, empty state และไม่มี row ค้าง.
- CI ทดสอบ HTTP 200 / JSON / 400 / 404 / 405 และ path ของ templates/runtime ไม่ถูก serve. ใช้ `composer audit` ตรวจ dependency advisories.
- Starter ยังคง read-only; full MVC form CRUD, CSRF flow, session/authentication, authorization และ production deployment เป็นบทถัดไป.

## 6. Official references

- [Smarty 5 stable documentation](https://smarty-php.github.io/smarty/stable/)
- [Getting started](https://smarty-php.github.io/smarty/stable/getting-started/)
- [Configuring Smarty](https://smarty-php.github.io/smarty/stable/api/configuring/)
- [Template inheritance](https://smarty-php.github.io/smarty/5.x/api/inheritance/)
- [HTML auto-escaping](https://smarty-php.github.io/smarty/stable/programmers/api-variables/variable-escape-html/)
- [Official release v5.9.5](https://github.com/smarty-php/smarty/releases/tag/v5.9.5)
- [Smarty 3 manual (legacy)](https://www.smarty.net/docs/en/) — ใช้เทียบแนวคิดเท่านั้น; ไม่ใช้ global-class setup เก่าเป็น baseline ของ Smarty 5.

Project original code: MIT. Smarty dependency retains LGPL-3.0; see [Third-party Notices](../THIRD_PARTY_NOTICES.md).
