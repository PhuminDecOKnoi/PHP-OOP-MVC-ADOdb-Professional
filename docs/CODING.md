# Coding Laboratory — PHP OOP + MVC + ADOdb + Smarty

อ่านคู่กับ [หลักสูตร 30 บท](CURRICULUM.md) และ [ADOdb Reference Manual](https://adodb.org/dokuwiki/doku.php?id=v5:reference:reference_index)

ไฟล์ `.php` เป็นโค้ดต้นฉบับสำหรับฝึกปฏิบัติพร้อม Comment ภาษาไทย ไม่ใช่การคัดลอกคู่มือ ADOdb ทั้งฉบับ

## Lab prerequisites

- PHP 8.5.x, Composer 2.x และ PHP extension mysqli + mysqlnd
- MySQL 8.4 สำหรับฐานข้อมูลฝึกแยกต่างหาก: `adodb_learning`
- ผู้ใช้ DB สำหรับฝึก (CREATE TEMPORARY TABLES, SELECT/INSERT/UPDATE/DELETE ใน DB ฝึก; schema setup ต้องมีสิทธิ์ DDL ที่เกี่ยวข้อง)
- ไม่ใช้ข้อมูลจริง รหัสผ่านจริงใน GitHub หรือ DB production

```bash
composer install
export DB_HOST=127.0.0.1
export DB_PORT=3306
export DB_NAME=adodb_learning
export DB_USER=adodb_student
# กำหนด DB_PASSWORD จาก secret/environment ของเครื่อง
mysql -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USER" -p "$DB_NAME" < database/schema.sql
php examples/07-binding-and-prepared.php
composer labs
composer test
composer analyse
php -S localhost:8000 -t public
```

PHP built-in server มีไว้สำหรับ local development เท่านั้น. เปิด [localhost:8000](http://localhost:8000/) เพื่อดูหน้า MVC และ `/?id=1` เพื่อดู JSON. Web starter อ่านข้อมูลสมมติอย่างเดียว ไม่เปิด CRUD write endpoints หรือระบบ session authentication จนกว่าจะพัฒนาและทดสอบครบ.

## Coding example: Model / Repository

`find()` ใช้ Parameter Binding และแยก Database Error จาก Not Found; คืน Domain Object ที่มี type ชัดเจน

```php
public function find(int $id): ?Profile
{
    if ($id < 1) {
        return null;
    }

    // ค่าจากผู้ใช้จะถูกส่งผ่าน bind variable ไม่ต่อเข้า SQL
    $row = $this->db->getRow(
        'SELECT id, name, occupation FROM profiles WHERE id = ?',
        [$id]
    );

    // Database failure ต่างจาก query ที่ไม่พบข้อมูล
    if (!is_array($row)) {
        throw new RuntimeException('Cannot read profile.');
    }

    return $row === [] ? null : $this->hydrate($row);
}
```

ดู [โค้ดจริง: AdoProfileRepository.php](../app/Repositories/AdoProfileRepository.php) และ [official getRow API](https://adodb.org/dokuwiki/doku.php?id=v5:reference:connection:getrow)

## Coding example: Smarty View

Controller ส่งข้อมูลให้ [SmartyView](../app/Views/SmartyView.php) ผ่าน `renderProfiles()`; template แยกเป็น [layout.tpl](../app/Views/templates/layout.tpl) และ [profiles.tpl](../app/Views/templates/profiles.tpl). ดู [Smarty Integration Guide](SMARTY.md) สำหรับโค้ด, API, security และการทดสอบ.

## Coding example: My Profile (Single Page MVC)

[public/profile.php](../public/profile.php) รวม Model, View, Controller และ Bootstrap ไว้ในไฟล์เดียวผ่าน Smarty `string:` resource แต่ยังใช้ Composer dependencies และ MySQL ตามมาตรฐาน repository. ใช้ตาราง `single_page_profiles` แยกจาก MVC starter หลัก; อ่าน [คู่มือการรันและ regression checks](SINGLE-PAGE-PROFILE.md).

## Coding example: CRUD

```php
// ใช้เฉพาะในฐานข้อมูลฝึก; labDb() จัดเตรียม temporary table ต่อ connection
$db = labDb();

checkDb(
    $db->execute(
        'INSERT INTO profiles (name, occupation) VALUES (?, ?)',
        ['ตัวอย่าง', 'Engineer']
    ),
    'Create'
);
$id = (int) $db->insert_ID();

checkDb(
    $db->execute('UPDATE profiles SET occupation = ? WHERE id = ?', ['Developer', $id]),
    'Update'
);

checkDb($db->execute('DELETE FROM profiles WHERE id = ?', [$id]), 'Delete');
```

ดู [ตัวอย่างที่รันได้: CRUD](../examples/08-crud.php) และ [official execute API](https://adodb.org/dokuwiki/doku.php?id=v5:reference:connection:execute)

## Architecture

| File | หน้าที่ |
|---|---|
| [Database.php](../app/Core/Database.php) | Connection factory / charset / config |
| [Profile.php](../app/Models/Profile.php) | OOP domain entity |
| [ProfileRepository.php](../app/Repositories/ProfileRepository.php) | Interface แยก domain จาก database |
| [AdoProfileRepository.php](../app/Repositories/AdoProfileRepository.php) | ADOdb queries and mapping |
| [ProfileService.php](../app/Services/ProfileService.php) | Application service |
| [ProfileController.php](../app/Controllers/ProfileController.php) | Controller |
| [SmartyFactory.php](../app/Core/SmartyFactory.php) | Template engine config, private compile/cache dirs, auto-escape |
| [SmartyView.php](../app/Views/SmartyView.php) | Assign data / render HTML |
| [layout.tpl](../app/Views/templates/layout.tpl), [profiles.tpl](../app/Views/templates/profiles.tpl) | Smarty template inheritance and presentation |
| [index.php](../public/index.php) | Front Controller / GET endpoints |

## Source code per lesson

| Lesson | Source | Status / scope |
|---|---|---|
| 01 | [01-database-abstraction.php](../examples/01-database-abstraction.php) | Executable CLI lab |
| 02 | [02-environment-composer.php](../examples/02-environment-composer.php) | Executable CLI lab |
| 03 | [03-connection-and-config.php](../examples/03-connection-and-config.php) | Executable CLI lab |
| 04 | [04-sql-and-schema.php](../examples/04-sql-and-schema.php) | Executable CLI lab |
| 05 | [05-query-and-recordset.php](../examples/05-query-and-recordset.php) | Executable CLI lab |
| 06 | [06-fetch-modes.php](../examples/06-fetch-modes.php) | Executable CLI lab |
| 07 | [07-binding-and-prepared.php](../examples/07-binding-and-prepared.php) | Executable CLI lab |
| 08 | [08-crud.php](../examples/08-crud.php) | Executable CLI lab |
| 09 | [09-search-pagination.php](../examples/09-search-pagination.php) | Executable CLI lab |
| 10 | [10-errors-and-debugging.php](../examples/10-errors-and-debugging.php) | Executable CLI lab |
| 11 | [11-oop-domain-model.php](../examples/11-oop-domain-model.php) | Executable CLI lab |
| 12 | [12-database-service-di.php](../examples/12-database-service-di.php) | Executable CLI lab |
| 13 | [13-mvc-controller-view.php](../examples/13-mvc-controller-view.php), [Smarty templates](../app/Views/templates/), [Single Page MVC](../public/profile.php) | Executable MVC/Smarty CLI lab + HTTP example |
| 14 | [14-validation-and-csrf.php](../examples/14-validation-and-csrf.php) | CLI simulation only — not an HTTP form |
| 15 | [15-repository-and-service.php](../examples/15-repository-and-service.php) | Executable CLI lab |
| 16 | [16-transactions.php](../examples/16-transactions.php) | Executable CLI lab |
| 17 | [17-concurrency-and-integrity.php](../examples/17-concurrency-and-integrity.php) | Optimistic version check — sequential test, not concurrent load |
| 18 | [18-data-dictionary.php](../examples/18-data-dictionary.php) | Reads schema metadata; requires schema.sql |
| 19 | [19-schema-migration.php](../examples/19-schema-migration.php) | Generates DDL for review, does not execute |
| 20 | [20-portable-sql.php](../examples/20-portable-sql.php) | MySQL-only lab; cross-driver portability not tested |
| 21 | [21-multiple-connections.php](../examples/21-multiple-connections.php) | Executable CLI lab |
| 22 | [22-result-caching.php](../examples/22-result-caching.php) | Executable CLI lab |
| 23 | [23-active-record.php](../examples/23-active-record.php) | Read-only Active Record; requires schema.sql |
| 24 | [24-stored-procedure.sql](../examples/24-stored-procedure.sql) | Optional manual MySQL lab — not CI tested |
| 25 | [25-application-security.php](../examples/25-application-security.php) | Security primitives only; full auth not implemented |
| 26 | [Unit Test](../tests/ProfileServiceTest.php), [Integration Test](../tests/RepositoryIntegrationTest.php), [Smarty View Test](../tests/SmartyViewTest.php) | PHPUnit |
| 27 | [phpstan.neon](../phpstan.neon) | Static analysis configuration |
| 28 | [CI workflow](../.github/workflows/ci.yml) | Lint, runtime labs, test, HTTP checks |
| 29 | [Front Controller](../public/index.php) | Read-only HTML and JSON endpoints; not full REST CRUD |
| 30 | [App](../app), [schema.sql](../database/schema.sql) | Capstone starter; full capstone still planned |

## Scope

24 numbered PHP labs (01–23, 25), optional SQL for lesson 24, and code/configuration for lessons 26–30. These are coding samples, not completed full lessons. Production authentication, full MVC form CRUD, deadlock/load testing, cross-database tests, stored procedure/driver extension coverage, deployment hardening and the full capstone remain future work. Read CI logs for actual test results.
