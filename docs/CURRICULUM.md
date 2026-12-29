# PHP OOP, MVC, ADOdb & Smarty — Professional Database Application Engineering 2027

> หลักสูตรเรียนรู้ด้วยตนเองภาษาไทย: จากการเชื่อมต่อฐานข้อมูลสู่การออกแบบ Web Application ที่ทดสอบและบำรุงรักษาได้

- Course design: v1.0.0-draft | 2026-12-29 (Asia/Bangkok)
- ผู้จัดทำหลักสูตร: Phumin Decoknoi (เสนอให้ใช้ชื่อนี้เมื่อเผยแพร่)
- Repository ที่เสนอ: `PHP-OOP-MVC-ADOdb-Professional`
- หลักสูตรเชื่อมโยง: [PHP Modern Learning](https://github.com/PhuminDecOKnoi/PHP-Modern-Learning-Ver.1)
- สถานะ: curriculum blueprint — เผยแพร่แผนหลักสูตรบน GitHub และเริ่มต้น [Coding Laboratory](CODING.md); บทเรียนเต็มและ capstone ยังอยู่ในแผนพัฒนา
- กลุ่มเป้าหมาย: ผู้รู้ PHP/SQL เบื้องต้นจนถึงนักพัฒนา Intermediate ที่ต้องการขยายสู่ Professional Database Application Engineering
- ระยะเวลาแนะนำ: 12 สัปดาห์ × 6 ชั่วโมง = 72 ชั่วโมง (30 บท × 2 ชั่วโมง + capstone เพิ่มเติม 12 ชั่วโมง)

## 1. แนวคิดและผลลัพธ์การเรียนรู้

เมื่อจบหลักสูตร ผู้เรียนควรสามารถ:

1. อธิบายความต่างของ ADOdb, PDO, MySQLi, database driver, Model, Repository และ Active Record
2. จัดการ Composer/PSR-4, configuration, secret management และการเชื่อมต่อที่ปลอดภัย
3. ใช้งาน Connection Object, Recordset Object, parameter binding, CRUD และ pagination อย่างถูกต้อง
4. ออกแบบ Model และ Repository แบบ Dependency Injection โดยไม่ให้ View/Controller เรียก SQL โดยตรง; ใช้ Smarty Template Engine แยก HTML ออกจาก PHP logic
5. จัดการ transaction, rollback, constraints, errors, concurrency และ schema migration
6. ใช้ metadata, portable SQL, caching, stored procedures และ multi-database connections โดยเข้าใจข้อจำกัดของ Driver
7. ทดสอบ unit/integration/HTTP, วิเคราะห์ static code, สร้าง GitHub Actions และเก็บหลักฐาน regression
8. สร้างระบบ MVC จัดการประวัติบุคคล/ทะเบียนบุคลากรด้วยข้อมูลสมมติ ปลอดภัย ทดสอบซ้ำได้ และพร้อมนำเสนอเป็น portfolio (ไม่ใช่การรับรอง production readiness)

## 2. Technology Baseline และ Version Policy

| องค์ประกอบ | ค่าเริ่มต้นที่เสนอ | หมายเหตุ |
|---|---|---|
| PHP | 8.5.x | ตรวจ support และแพตช์ล่าสุดก่อนจัดทำ release |
| ADOdb | 5.22.12 ในสาย 5.x | เว็บไซต์ทางการระบุ stable 5.22.12 ณ การตรวจรอบนี้; v6 เป็น development track |
| Smarty | 5.9.5 (สาย 5.x) | Template Engine สำหรับ View; ตรวจ stable, composer audit และ compatibility ก่อน release |
| MySQL | 8.4 LTS | เลือกเป็น lab server; ไม่ได้อ้างว่าเป็น MySQL เวอร์ชันล่าสุด |
| Database driver | MySQLi + mysqlnd | ต้องติดตั้ง PHP extension; ADOdb ไม่แทน native driver |
| Secondary engine | SQLite; PostgreSQL เป็น lab เสริม | ไม่ถือว่า portable จนกว่าจะทดสอบแต่ละ engine |
| Dependencies | Composer 2.x, PHPUnit, PHPStan | เลือกเวอร์ชันจาก compatibility matrix และ lockfile ในขั้นพัฒนา |
| Standards | PSR-4, PSR-12, strict types | สร้าง namespace สำหรับโค้ดของเรา; ADOdb v5 ใช้ global APIs |
| CI | GitHub Actions | ตรวจ lint, unit/integration tests, static analysis, dependency audit |
| Experimental | PHP 8.6 / ADOdb v6 | แยก branch/matrix แบบ non-blocking จนกว่าจะยืนยัน support |

คำสั่งติดตั้งเบื้องต้น (สำหรับโครงการฝึกที่มี composer.json หรือเริ่มต้นสร้าง package ใหม่):

```bash
composer require "adodb/adodb-php:^5.22.12" "smarty/smarty:^5.9.5"
```

หากต้องจำกัดเฉพาะสาย PHP 8.5 ใน lab ให้ใช้ constraint `~8.5.0` แทนการอ้างว่า `^8.5` จำกัดเฉพาะ 8.5; ติดตาม Composer.lock ของแอป และบันทึกผล version audit ใน docs/VERSION-AUDIT.md

## 3. Architecture ของโครงการฝึก

```mermaid
flowchart TD
  B[Browser] --> FC[public/index.php]
  FC --> R[Router and middleware]
  R --> C[Controller]
  C --> S[Application service]
  S --> M[Model / Domain entity]
  S --> I[Repository interface]
  I --> A[ADOdb repository adapter]
  A --> D[ADOdb connection]
  D --> X[MySQLi + mysqlnd]
  X --> DB[(MySQL)]
  C --> V[Smarty View adapter]
  V --> T[Smarty .tpl layout and page]
  T --> B
  C --> J[JSON response]
  J --> B
```

Model ไม่เท่ากับ ADOdb: Model เก็บข้อมูล/กฎของโดเมน; ADOdb เป็นชั้นเข้าถึงฐานข้อมูล ทางเลือกเริ่มต้นคือ Model เรียก ADOdb โดยตรงผ่าน Dependency Injection แล้วค่อยแยก Repository และ Service เมื่อความซับซ้อนสูงขึ้น

View ใช้ Smarty โดยรับข้อมูลที่ Controller ส่งให้เท่านั้น: `assign()`, `fetch()`, `.tpl`, `{extends}`, `{block}`, `{foreach}`, HTML auto-escaping; compile/cache อยู่ใน `var/smarty/` นอก `public/`. ดู [Smarty Integration Guide](SMARTY.md).

## 4. Curriculum — 30 บท

รหัสเอกสาร [A01]–[A24], [P01]–[P09] และ [S01]–[S04] อยู่ในส่วน Sources ท้ายไฟล์ แต่ละบทต้องมี learning outcomes, API card, annotated code, lab, expected output, negative test, checkpoint และลิงก์อ้างอิงตรงหัวข้อ ผู้เรียนควรเปิดเอกสารทางการคู่กับบทเรียนเสมอ

### Phase 1 — Foundations (01–05) | 10 ชั่วโมง

| บท / ชื่อไฟล์ | เนื้อหาและ API เป้าหมาย | Lab / เกณฑ์ผ่าน | Documentation |
|---|---|---|---|
| 01 `01-database-abstraction.md` | ภาพรวม Database Abstraction; ADOdb vs PDO vs MySQLi; MVC และ OOP mental model | วาด flow ของ query และอธิบายหน้าที่แต่ละ layer | A01, A02, P01 |
| 02 `02-environment-composer.md` | PHP CLI, Composer, extensions, autoload, dependency lock, version audit | ตรวจ PHP/extension แล้วโหลด library สำเร็จ; ไม่มี credentials ใน repo | A01, A03, A05, P02 |
| 03 `03-connection-and-config.md` | ADONewConnection(), connect(), isConnected(), close(), setConnectionParameter(); config UTF-8 | เชื่อม MySQL และทดสอบผิด password โดยไม่แสดงข้อมูลลับ | A02, A04, A06, A07 |
| 04 `04-sql-and-schema.md` | MySQL tables, PK/FK, constraints, NULL, seed, migration | สร้างฐานข้อมูลฝึก profiles และ departments ด้วย SQL ที่ทำซ้ำได้ | A02, P05 |
| 05 `05-query-and-recordset.md` | execute(), fetchRow(), EOF, fields, moveNext(), close(); Recordset | อ่านข้อมูลวนลูป, ปิด cursor, ทดสอบ query ไม่มีผล | A02, A04 |

### Phase 2 — Data Access & CRUD (06–10) | 10 ชั่วโมง

| บท / ชื่อไฟล์ | เนื้อหาและ API เป้าหมาย | Lab / เกณฑ์ผ่าน | Documentation |
|---|---|---|---|
| 06 `06-fetch-modes.md` | getAll(), getRow(), getOne(), getCol(), setFetchMode(), ADODB_FETCH_ASSOC, array key casing | แยก false, no rows, NULL; ตรวจ expected array | A04, A09 |
| 07 `07-binding-and-prepared.md` | execute($sql, $bindvars), param(), prepare(); positional/named placeholders ตาม Driver | ทดสอบค่าที่มี quote, Unicode และ payload ทดสอบ SQL injection บน DB ฝึก | A08, A07, A04 |
| 08 `08-crud.md` | INSERT, SELECT, UPDATE, DELETE; insert_ID(), affected_rows() | CRUD ครบ; แยก statement success กับ row affected; not-found test | A02, A04 |
| 09 `09-search-pagination.md` | selectLimit(), sorting allowlist, filters, count, keyset vs offset | search/pagination โดย bind values และจำกัด page size | A04, A08, P05 |
| 10 `10-errors-and-debugging.md` | errorMsg(), errorNo(), false vs exceptions, handling MySQLi driver errors, logging | แยก error ภายในและข้อความสาธารณะ; failure tests; debug off | A10, A04, A07 |

### Phase 3 — PHP OOP & MVC (11–15) | 10 ชั่วโมง

| บท / ชื่อไฟล์ | เนื้อหาและ API เป้าหมาย | Lab / เกณฑ์ผ่าน | Documentation |
|---|---|---|---|
| 11 `11-oop-domain-model.md` | class, object, constructor, visibility, type, readonly, interface และ domain entity | สร้าง Profile entity ที่ validate ข้อมูลและมี unit tests | P01 |
| 12 `12-database-service-di.md` | Database connection factory, dependency injection และ interface segregation | ส่ง connection เข้า repository; ทดสอบด้วย fake port ไม่ใช้ global singleton | A02, A04, P01, P03 |
| 13 `13-mvc-front-controller.md` | Front Controller, Router, Controller, Smarty View; assign(), fetch(), .tpl, inheritance, foreach, output escaping | GET list/detail; invalid ID และ 404; XSS escape test | P01, P03, P06, S01, S02, S03 |
| 14 `14-mvc-crud-forms.md` | POST/Redirect/GET, validation, CSRF, Smarty form template, error presentation | สร้าง/แก้ไข/ลบผ่าน form; ปฏิเสธ CSRF และ invalid input | A08, P06, S01, S04 |
| 15 `15-repository-and-service.md` | Repository interface, ADOdb adapter, application service, mapping, separation of concerns | ย้าย SQL ออกจาก Controller; unit tests ไม่ต้องพึ่ง DB | A04, P01, P03 |

### Phase 4 — Reliable Database Engineering (16–20) | 10 ชั่วโมง

| บท / ชื่อไฟล์ | เนื้อหาและ API เป้าหมาย | Lab / เกณฑ์ผ่าน | Documentation |
|---|---|---|---|
| 16 `16-transactions.md` | Granular: beginTrans(), commitTrans(), rollbackTrans(); smart: startTrans(), failTrans(), completeTrans(), hasFailedTrans() | สร้าง/แก้ไข profile + audit history แบบ atomic และบังคับ rollback เมื่อขั้นสอง fail | A11, A04 |
| 17 `17-concurrency-and-integrity.md` | InnoDB, isolation, locking, optimistic concurrency, deadlock retry limits | จำลองแก้ไขพร้อมกันสอง connection; ไม่สูญหายข้อมูล | A11, P05 |
| 18 `18-data-dictionary.md` | metaTables(), metaColumns(), metaType(), metaPrimaryKeys(); dictionary basics | สร้างรายงาน metadata แบบอ่านอย่างเดียวและตรวจ types | A12, A09, A13 |
| 19 `19-schema-migration.md` | NewDataDictionary(), createTableSQL(), executeSQLArray(); review DDL และ migrations | generate schema SQL แล้วตรวจ/รันใน disposable DB; ไม่รับประกัน DDL rollback | A13, A05, P05 |
| 20 `20-portable-sql-and-drivers.md` | param(), selectLimit(), driver differences, dialect-specific features, feature matrix | เปรียบเทียบ MySQL/SQLite โดยรัน test แยก; PostgreSQL optional | A14, A06, A15, A08 |

### Phase 5 — Advanced ADOdb & Application Security (21–25) | 10 ชั่วโมง

| บท / ชื่อไฟล์ | เนื้อหาและ API เป้าหมาย | Lab / เกณฑ์ผ่าน | Documentation |
|---|---|---|---|
| 21 `21-multiple-connections.md` | หลาย Connection Object, switching context, transaction scope, no implicit distributed atomicity | อ่านจากสอง DB ฝึก, แสดง partial failure; no cross-DB atomicity claim | A16, A11, A06 |
| 22 `22-result-caching-performance.md` | cacheExecute(), cacheGetAll(), TTL, cache invalidation, selectivity, EXPLAIN | benchmark ก่อน/หลังด้วยข้อมูลสมมติ, invalidation test; ไม่เก็บข้อมูลละเอียดอ่อนใน cache ร่วม | A17, A04, A18, P05 |
| 23 `23-active-record.md` | ADOdb Active Record; Entity vs Active Record vs Repository | เปรียบเทียบการอ่านและเขียน record; ระบุ trade-offs; load optional includes | A19, A05 |
| 24 `24-stored-procedures-and-driver-extension.md` | Stored procedures, IN/OUT parameters, driver capabilities, extension concepts; migration/legacy functions | ทำ procedure MySQL แบบ bound input; extension exercise เป็น optional sandbox ไม่แก้ vendor | A20, A15, A21, A22, A23 |
| 25 `25-application-security.md` | password_hash/password_verify, authentication, authorization (role/owner checks), secure sessions, CSRF, XSS, least privilege, secret rotation | negative tests: unauthorized, bad CSRF, unsafe HTML, SQL injection, data access isolation | A08, A10, A24, P01, P06 |

### Phase 6 — Professional Quality & Capstone (26–30) | 10 ชั่วโมง + capstone 12 ชั่วโมง

| บท / ชื่อไฟล์ | เนื้อหาและ API เป้าหมาย | Lab / เกณฑ์ผ่าน | Documentation |
|---|---|---|---|
| 26 `26-phpunit-testing.md` | unit, integration, fixture, test database isolation, HTTP smoke | regression: CRUD, not found, SQL error, transaction rollback, authorization | P07, A04, A11 |
| 27 `27-phpstan-and-code-quality.md` | PHPStan level 6 เป้าหมายเริ่มต้น, typed repository, array shapes, code style | วิเคราะห์ app ของเรา; no unexplained ignore/baseline; lint ผ่าน | P08, P04, P01 |
| 28 `28-ci-and-release-engineering.md` | Composer validate/audit, lockfile, lint, PHPUnit, PHPStan, GitHub Actions, changelog | clean install จาก checkout ใหม่; MySQL service health; CI gate ไม่ skip required jobs | P02, P07, P08, P09 |
| 29 `29-capstone-api-and-deployment.md` | JSON REST endpoints, HTTP status, pagination, secure defaults, web root, deployment config, backup/restore | API smoke + validation + authorization; run app ใน local/staging; ไม่ใช้ PHP dev server production | P01, P06, P05, P09 |
| 30 `30-capstone-review.md` | รวม MVC + ADOdb + MySQL; risk review, performance evidence, documentation, release readiness | ส่ง working repo, README, ERD, threat model, tests, CI run links และ demo แบบไม่เปิดเผยข้อมูลจริง | A01, A04, A11, P06–P09 |

หมายเหตุ: รายชื่อ API เป็นเป้าหมาย syllabus ไม่ใช่การรับประกันว่าใช้ได้กับทุก Driver หรือทุก version ต้องเปิด Reference Manual และตรวจสอบ return values ก่อนเขียน executable example; ชื่อ method ของ PHP ไม่แยกตัวพิมพ์เล็ก-ใหญ่ แต่ในบทเรียนควรใช้รูปแบบตามเอกสารอย่างสม่ำเสมอ

## 5. วิธีเรียนด้วยตนเอง

- 20 นาที: อ่านสรุปแนวคิดและ official documentation
- 30 นาที: พิมพ์ code เองพร้อมอ่าน Comment ภาษาไทย
- 40 นาที: รัน lab / เปลี่ยนข้อมูล / ดู output และ log
- 20 นาที: ทำ challenge และ negative case
- 10 นาที: checkpoint คำถามทบทวน และ commit

หลังผ่าน 5 บทให้ทำ mini-project และ review ด้วยการอธิบาย flow โดยไม่เปิดเฉลย ไม่ควรเพียง copy code ให้รันได้

| สัปดาห์ | บทเรียน / ผลงาน |
|---|---|
| 1 | 01–03: environment & connection |
| 2 | 04–06: schema, query, fetch |
| 3 | 07–09: parameter binding, CRUD, paging |
| 4 | 10–12: errors, OOP, DI |
| 5 | 13–15: MVC / Smarty templates / forms / repository |
| 6 | 16–18: transactions, concurrency, metadata |
| 7 | 19–21: DDL, portability, multiple databases |
| 8 | 22–24: caching, Active Record, advanced driver/procedure |
| 9 | 25–27: security, tests, static analysis |
| 10 | 28–30: CI, API, project review |
| 11 | Capstone implementation and integration (6 h) |
| 12 | Capstone hardening, test and documentation (6 h) |

## 6. Standard Lesson Template

ทุกบทใช้โครงสร้างเดียวกัน เพื่อให้เรียนและค้นหาเป็น reference ได้:

1. Lesson title / version date / prerequisites / estimated time
2. Objectives: สิ่งที่ผู้เรียนต้องทำได้อย่างวัดผลได้
3. Concepts: หลักการและบทบาทใน MVC/OOP
4. API reference cards: ชื่อ, ประเภท (built-in / third-party function / method / class / constant), syntax, parameters, return, error, side effects, version/driver restrictions
5. Architecture / execution flow
6. Comment-in-line code (ไทย) ที่แยกหน้าที่ชัดเจน
7. Run command / expected result / SQL fixture
8. Security & common mistakes (รวม deprecated / changed API)
9. Exercises: basic / practical / advanced + แยก hints/solutions
10. Test cases: success / boundary / failure
11. Recap & checkpoint เกณฑ์ผ่าน
12. Official references: link ตรง API, วันที่ตรวจ, verified-on runtime/driver

### ตัวอย่าง API Card (Lesson 06)

- **ชื่อ:** `getRow()`
- **ประเภท:** ADOdb Connection Object method; ไม่ใช่ PHP built-in
- **หน้าที่:** รับ SQL แล้วคืนข้อมูลแถวแรก
- **Syntax (เชิงสาธิต):** `$connection->getRow($sql, $bindvars)`
- **Parameters:** SQL / array ของ parameter ตาม placeholder ของ driver
- **Return:** array ของแถวแรก; array ว่างเมื่อไม่พบข้อมูล; false หากประมวลผลล้มเหลวภายใต้โหมดคืนค่า (exception handler อาจโยน exception)
- **Security:** bind ค่าที่รับจากผู้ใช้; อย่าใช้ value binding แทน allowlist สำหรับชื่อคอลัมน์/ทิศทาง sort
- **Version/Driver:** ตรวจ fetch mode และ key case
- **Official reference:** https://adodb.org/dokuwiki/doku.php?id=v5:reference:connection:getrow

```php
<?php
declare(strict_types=1);

// ตัวอย่างภายใน repository เมื่อมี ADOConnection ที่เชื่อมต่อแล้ว
// คืน null เมื่อไม่พบข้อมูล ไม่กลบ database error เป็น 404
function findProfile(ADOConnection $db, int $id): ?array
{
    $sql = 'SELECT id, name FROM profiles WHERE id = ?';
    // Parameter binding สำหรับ MySQLi driver
    $row = $db->getRow($sql, [$id]);
    if ($row === false) {
        throw new RuntimeException('Profile query failed.');
    }
    return $row === [] ? null : $row;
}
```

Snippet นี้เป็นตัวอย่าง design ที่ต้องนำไปรันพร้อม autoload, schema และ connection fixture ไม่ใช่ standalone executable file และยังไม่ได้ทดสอบ runtime ในขั้นออกแบบหลักสูตร

## 7. Capstone — Professional Profile & Personnel Registry

ใช้ข้อมูลบุคคลสมมติเท่านั้น ไม่เผยแพร่ข้อมูลจริง รหัสผ่าน หรือข้อมูลภายในองค์กร

- Entities: profiles, departments, users, roles (หรือ role mapping), audit_logs
- Features: profile CRUD, department search/filter/pagination, authentication, role/owner authorization, validation, JSON API, audit events
- Transaction: การแก้ไขข้อมูลสำคัญและ audit entry เป็น transaction เดียวกันสำหรับ InnoDB
- Architecture: Front Controller → Router → Controller → Service → Repository → ADOdb → Database; Controller → Smarty View Adapter → `.tpl` → Browser
- Deliverables: ERD, schema migrations, sample data, env example, tests, CI evidence, README, threat model, migration guide, changelog
- Deployment: local/staging guide; web root public/, error display off, credentials outside repository, TLS and least privilege; backup/restore exercise
- Scope exclusions: ไม่ถือว่าเป็น HRIS production; ไม่เก็บข้อมูลอ่อนไหวจริง; ไม่อ้างรับรอง security หรือกำลังรองรับโหลดจนมีหลักฐาน

## 8. Repository Structure (proposed)

```text
PHP-OOP-MVC-ADOdb-Professional/
├── README.md
├── LICENSE
├── THIRD_PARTY_NOTICES.md
├── CHANGELOG.md
├── SECURITY.md
├── CONTRIBUTING.md
├── composer.json
├── composer.lock
├── phpunit.xml
├── phpstan.neon
├── .env.example
├── .gitignore
├── .github/
│   └── workflows/ci.yml
├── docs/
│   ├── CURRICULUM.md
│   ├── SMARTY.md
│   ├── VERSION-AUDIT.md
│   ├── REFERENCE.md
│   ├── ARCHITECTURE.md
│   ├── MIGRATION-PDO-TO-ADODB.md
│   ├── THREAT-MODEL.md
│   └── TROUBLESHOOTING.md
├── lessons/
│   ├── phase-01-foundations/
│   ├── phase-02-data-access/
│   ├── phase-03-oop-mvc/
│   ├── phase-04-database-engineering/
│   ├── phase-05-advanced-security/
│   └── phase-06-quality-capstone/
├── examples/
│   └── [01–30 runnable labs during implementation]
├── app/
│   ├── Core/
│   ├── Models/
│   ├── Repositories/
│   ├── Services/
│   ├── Controllers/
│   ├── Middleware/
│   └── Views/ (SmartyView.php + templates/*.tpl)
├── var/smarty/ (generated, ignored; never public)
├── config/
├── database/
│   ├── migrations/
│   └── seeds/
├── public/
│   └── index.php
├── tests/
│   ├── Unit/
│   ├── Integration/
│   └── Http/
└── exercises/
    ├── tasks/
    └── solutions/
```

README.md บน main เป็นหน้าแรก มี course overview, prerequisites, version badge ที่ตรวจสอบได้, quick start, curriculum table (ลิงก์เฉพาะไฟล์ที่มีจริง), learning path, capstone demo, test commands, CI status, official references และ license

## 9. Quality gates and release plan

| Gate | Acceptance criteria |
|---|---|
| Documentation review | ทุกบทตรวจ official source, version, driver, API return; ลิงก์ภายในผ่านและไม่มีหัวข้ออ้างว่ารันได้โดยไม่มีไฟล์ |
| Reproducibility | composer validate --strict และ composer install จาก lockfile; schema+seed บน disposable DB |
| Lint | php -l ผ่านทุกไฟล์ PHP ที่โครงการสร้าง |
| Testing | PHPUnit unit/integration/HTTP ผ่าน; negative tests สำหรับ injection, CSRF, authorization, rollback, no row/error |
| Static analysis | PHPStan level 6 สำหรับ app code ตามขอบเขตที่กำหนด; บันทึก exclusions อย่างมีเหตุผล |
| Dependencies | composer audit ไม่มี advisory ที่ค้างโดยไม่ถูก triage; เวอร์ชัน compatible |
| CI | required matrix PHP 8.5 + MySQL; SQLite compatibility job เมื่อมี driver; PHP/ADOdb รุ่นทดลองแยก non-blocking |
| Publication | branch แยก, PR review, merge main เมื่อ required checks ผ่าน, release tag หลังตรวจ tag/history; ไม่เปลี่ยน visibility โดยไม่ได้รับอนุญาต |

เกณฑ์ประเมินตนเอง 100 คะแนน: ความเข้าใจ API/Documentation 20, MVC/OOP/Architecture 20, database correctness 20, security 15, test/CI 15, documentation/demo 10. เสนอผ่าน 80 คะแนนและต้องผ่าน security/test gates ที่เกี่ยวข้องด้วย คะแนนเป็น rubric ของหลักสูตร ไม่ใช่ใบรับรองวิชาชีพ

Release roadmap (เสนอ): v0.1.0 หลักสูตรและโครงสร้าง, v0.2.0 บท 01–10, v0.3.0 บท 11–20, v0.4.0 บท 21–30, v1.0.0 เมื่อ labs, capstone และ CI validated; ไม่สร้าง tags ที่ชน version history

License proposal: MIT สำหรับโค้ดและเนื้อหาต้นฉบับของผู้จัดทำเมื่อได้รับอนุญาตเผยแพร่ โดยไม่เปลี่ยนสิทธิของ dependencies; อ้างอิงเอกสาร ADOdb ด้วยลิงก์และเรียบเรียงสอนใหม่ ไม่คัดลอกคู่มือเป็น MIT; ตรวจ CC BY-SA 4.0 ตามที่หน้า Wiki ระบุและเก็บ third-party notices

## 10. Official Documentation Sources / Traceability

ตรวจสอบ index และ links ณ 2026-12-29; ก่อนเขียนทุกบทให้ตรวจ API leaf page และ production release ใหม่อีกครั้ง

| ID | Official source |
|---|---|
| A01 | [ADOdb official site: installation, stable release](https://adodb.org/dokuwiki/doku.php?id=index) |
| A02 | [Database Abstraction tutorial](https://adodb.org/dokuwiki/doku.php?id=v5:userguide:learn_abstraction:introduction) |
| A03 | [PHP compatibility status](https://adodb.org/dokuwiki/doku.php?id=v5:php_compatibility_status) |
| A04 | [Reference Manual: connection and recordset APIs](https://adodb.org/dokuwiki/doku.php?id=v5:reference:reference_index) |
| A05 | [Include File Guide](https://adodb.org/dokuwiki/doku.php?id=project:include_file_guide) |
| A06 | [Connection Matrix](https://adodb.org/dokuwiki/doku.php?id=v5:database:connection_matrix) |
| A07 | [MySQL driver](https://adodb.org/dokuwiki/doku.php?id=v5:database:mysql) |
| A08 | [Using Bind Variables](https://adodb.org/dokuwiki/doku.php?id=v5:userguide:learn_bind:bind_vars) |
| A09 | [Fields and field objects](https://adodb.org/dokuwiki/doku.php?id=v5:userguide:learn_fields:introduction) |
| A10 | [Error Handling](https://adodb.org/dokuwiki/doku.php?id=v5:userguide:error_handling) |
| A11 | [Transactions](https://adodb.org/dokuwiki/doku.php?id=v5:userguide:transactions) |
| A12 | [Data Dictionary tutorial](https://adodb.org/dokuwiki/doku.php?id=v5:userguide:learn_dictionary:introduction) |
| A13 | [Data Dictionary reference](https://adodb.org/dokuwiki/doku.php?id=v5:dictionary:dictionary_index) |
| A14 | [Portable SQL](https://adodb.org/dokuwiki/doku.php?id=v5:userguide:portable_sql) |
| A15 | [Feature Comparison Matrix](https://adodb.org/dokuwiki/doku.php?id=v5:database:feature_comparison) |
| A16 | [Multi Database Connections](https://adodb.org/dokuwiki/doku.php?id=v5:userguide:learn_multidatabase:connections) |
| A17 | [Caching Result Sets](https://adodb.org/dokuwiki/doku.php?id=v5:userguide:learn_caching:introduction) |
| A18 | [Performance Monitoring](https://adodb.org/dokuwiki/doku.php?id=v5:performance:performance_index) |
| A19 | [Active Record](https://adodb.org/dokuwiki/doku.php?id=v5:activerecord:activerecord_index) |
| A20 | [Stored Procedure Example](https://adodb.org/dokuwiki/doku.php?id=v5:userguide:stored_procedure) |
| A21 | [Creating and Extending Drivers](https://adodb.org/dokuwiki/doku.php?id=v5:userguide:learn_extensions:new_driver) |
| A22 | [Migrating from MySQL to ADOdb](https://adodb.org/dokuwiki/doku.php?id=v5:userguide:mysql_tutorial) |
| A23 | [Deprecated Functionality](https://adodb.org/dokuwiki/doku.php?id=v5:userguide:deprecated) |
| A24 | [Session Management Library](https://adodb.org/dokuwiki/doku.php?id=v5:session:session_index) |
| P01 | [PHP Manual: Classes and Objects](https://www.php.net/manual/en/language.oop5.php) and [PHP Manual](https://www.php.net/manual/en/) |
| P02 | [Composer documentation](https://getcomposer.org/doc/) |
| P03 | [PSR-4](https://www.php-fig.org/psr/psr-4/) |
| P04 | [PSR-12](https://www.php-fig.org/psr/psr-12/) |
| P05 | [MySQL 8.4 Reference](https://dev.mysql.com/doc/refman/8.4/en/) |
| P06 | [OWASP Cheat Sheet Series](https://cheatsheetseries.owasp.org/) |
| P07 | [PHPUnit documentation](https://docs.phpunit.de/) |
| P08 | [PHPStan getting started](https://phpstan.org/user-guide/getting-started) |
| P09 | [GitHub Actions documentation](https://docs.github.com/en/actions) |
| S01 | [Smarty 5 official manual](https://smarty-php.github.io/smarty/stable/) |
| S02 | [Configuring Smarty](https://smarty-php.github.io/smarty/stable/api/configuring/) |
| S03 | [Template inheritance](https://smarty-php.github.io/smarty/5.x/api/inheritance/) |
| S04 | [HTML auto-escaping](https://smarty-php.github.io/smarty/stable/programmers/api-variables/variable-escape-html/) |

Main official index: [ADOdb User Guide](https://adodb.org/dokuwiki/doku.php?id=v5:userguide:userguide_index). หัวข้อ Date/Time library ที่เว็บไซต์ทางการติดป้าย deprecated ไม่ใช้เป็น baseline ใหม่ แนะนำ PHP DateTimeImmutable แทน; optional Session, AXMLS, extended driver และ performance components ต้องทดสอบ/เลือกการ include ตามเอกสาร

---

**สถานะ:** เผยแพร่แผนหลักสูตรและ Coding Starter ใน repository นี้แล้ว — ยังไม่ได้เขียนครบทุก lesson หรือสร้าง release จริง; ผลทดสอบดูจาก GitHub Actions
