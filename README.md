# PHP OOP, MVC, ADOdb & Smarty — Professional Database Application Engineering

**Professional Edition 2027 | หลักสูตรเรียนรู้ด้วยตนเองภาษาไทย**

![PHP baseline](https://img.shields.io/badge/PHP-8.5.x-777BB4?logo=php&logoColor=white)
![ADOdb baseline](https://img.shields.io/badge/ADOdb-5.22.12-5C469C)
![Smarty baseline](https://img.shields.io/badge/Smarty-5.9.5-F2C72B)
![Course plan](https://img.shields.io/badge/Curriculum-30_lessons-168A68)
![License](https://img.shields.io/badge/License-MIT-blue)
![Status](https://img.shields.io/badge/Status-Coding_starter-yellow)

หลักสูตรการพัฒนา Web Application และ Database Engineering แบบ Object-Oriented Programming (OOP), Model–View–Controller (MVC), ADOdb, Smarty Template Engine และ MySQL ตั้งแต่พื้นฐานการเชื่อมต่อฐานข้อมูล จนถึงการออกแบบ Repository, Transactions, Application Security, Automated Testing และ CI/CD

> **สถานะโครงการ (29 ธันวาคม 2026):** เผยแพร่แผนหลักสูตร 30 บทและชุด Coding Starter (24 PHP labs, optional SQL, MVC read-only app with Smarty, Single Page Profile, PHPUnit/PHPStan และ CI) แล้ว บทเรียนเต็มและ capstone ยังอยู่ในแผนการพัฒนา ให้ตรวจสอบผล CI จาก Actions

## เริ่มเรียน

- [แผนหลักสูตรฉบับเต็ม — Curriculum](docs/CURRICULUM.md): Learning Outcomes, 30 บท, lab, official documentation mapping, assessment, quality gates และ release roadmap
- [PHP Modern Learning](https://github.com/PhuminDecOKnoi/PHP-Modern-Learning-Ver.1): พื้นฐาน PHP ก่อนเข้าสู่หลักสูตรเฉพาะทาง
- [ADOdb Official User Guide](https://adodb.org/dokuwiki/doku.php?id=v5:userguide:userguide_index)
- [Smarty 5 Official Documentation](https://smarty-php.github.io/smarty/stable/) · [Smarty 3 Manual (legacy)](https://www.smarty.net/docs/en/)
- [ADOdb Reference Manual](https://adodb.org/dokuwiki/doku.php?id=v5:reference:reference_index)

## Coding — Source Code บน GitHub

- [Coding Laboratory: คำอธิบายและลิงก์โค้ดตามบท](docs/CODING.md)
- [PHP executable examples](examples/) — 24 lab scripts พร้อม Comment ภาษาไทย
- [Application MVC](app/) — Model, Repository, Service, Controller และ Smarty View
- [Smarty templates](app/Views/templates/) — `.tpl`, template inheritance และ HTML auto-escaping
- [Smarty Integration Guide](docs/SMARTY.md) — API, ตัวอย่าง Coding และ security
- [Front Controller](public/index.php) — read-only HTML/JSON
- [My Profile — Single Page MVC](public/profile.php) — PHP OOP + ADOdb + Smarty ในไฟล์เดียว พร้อม Comment ภาษาไทย · [คู่มือและวิธีรัน](docs/SINGLE-PAGE-PROFILE.md)
- [SQL schema](database/schema.sql) · [PHPUnit tests](tests/) · [CI workflow](.github/workflows/ci.yml)

เริ่มต้นด้วย `composer install` และตั้งค่า DB ฝึกตาม [Coding Lab Instructions](docs/CODING.md) (ห้ามใช้ production data)

## Course at a glance

| รายการ | รายละเอียด |
|---|---|
| ระยะเวลา | 72 ชั่วโมง / 12 สัปดาห์ (แนะนำ) |
| โครงสร้าง | 30 บท / 6 phases |
| กลุ่มเป้าหมาย | Beginner ที่มี PHP/SQL เบื้องต้น ถึง Intermediate ที่ต้องการพัฒนาสู่ Professional |
| Database | MySQL 8.4 LTS (lab baseline), MySQLi + mysqlnd, SQLite lab เสริม |
| Architecture | OOP, MVC, Dependency Injection, Repository, Service Layer |
| View Engine | Smarty 5.9.5+ (5.x), HTML template inheritance, auto-escape |
| Quality tools | Composer, PHPUnit, PHPStan, GitHub Actions |

## Learning Path — 30 Lessons

| Phase | บท | หัวข้อ |
|---|---|---|
| 1 — Foundations | 01 | Introduction to ADOdb & Database Abstraction |
| | 02 | Environment, Composer & Installation |
| | 03 | Database Connection & Configuration |
| | 04 | SQL & Schema Design |
| | 05 | Queries & Recordset Objects |
| 2 — Data Access | 06 | Data Fetching & Fetch Modes |
| | 07 | Prepared Statements & Parameter Binding |
| | 08 | CRUD Operations |
| | 09 | Search & Pagination |
| | 10 | Error Handling & Exceptions |
| 3 — OOP / MVC | 11 | PHP OOP & Domain Model |
| | 12 | Database Service & Dependency Injection |
| | 13 | MVC, Router, Front Controller & Smarty Templates |
| | 14 | MVC CRUD Forms, Smarty & Validation |
| | 15 | Repository & Service Layer |
| 4 — Database Engineering | 16 | Transactions |
| | 17 | Concurrency & Data Integrity |
| | 18 | Data Dictionary & Metadata |
| | 19 | Schema Migration |
| | 20 | Portable SQL & Drivers |
| 5 — Advanced / Security | 21 | Multiple Database Connections |
| | 22 | Result Caching & Performance |
| | 23 | Active Record |
| | 24 | Stored Procedures & Driver Extension |
| | 25 | Application Security |
| 6 — Professional Quality | 26 | PHPUnit & Integration Testing |
| | 27 | PHPStan & Code Quality |
| | 28 | CI & Release Engineering |
| | 29 | REST API & Deployment |
| | 30 | Capstone Review |

รายละเอียด API เป้าหมาย แบบฝึกหัด เกณฑ์ผ่าน และแหล่งอ้างอิงรายบทอยู่ใน [Curriculum](docs/CURRICULUM.md)

## Target Architecture

```mermaid
flowchart TD
  B[Browser] --> R[Front Controller / Router]
  R --> C[Controller]
  C --> S[Application Service]
  S --> I[Repository Interface]
  I --> A[ADOdb Repository Adapter]
  A --> D[ADOdb Connection]
  D --> M[(MySQL via MySQLi)]
  C --> V[Smarty View Adapter]
  V --> T[Smarty .tpl layout and page]
  T --> B
  C --> J[JSON response]
  J --> B
```

## Capstone — Professional Profile & Personnel Registry

โครงการฝึกด้วยข้อมูลสมมติ: profile CRUD, search & pagination, authentication/authorization, transactions, audit logs, REST API, integration tests และ reproducible setup.

## Quality and release roadmap

- [x] เผยแพร่แผนหลักสูตรและ Official Documentation Mapping
- [x] เพิ่ม Coding Starter 24 PHP labs, optional SQL และ source/configuration สำหรับ 26–30
- [ ] จัดทำบทเรียนเต็มและ executable coverage ทุกหัวข้อ
- [x] สร้าง Schema, MVC read-only starter และ test fixtures
- [ ] สร้าง full MVC capstone
- [x] กำหนด Smarty เป็น View Engine พร้อม automated rendering/XSS tests และ CI workflow
- [ ] Release v1.0.0 หลังผ่าน quality gates

## Baseline & compatibility

เว็บไซต์ทางการ ADOdb ระบุ 5.22.12 เป็น stable release ในรอบการจัดทำแผน และรองรับ PHP 8.5; โปรดตรวจ [Compatibility Status](https://adodb.org/dokuwiki/doku.php?id=v5:php_compatibility_status) และ [official releases](https://github.com/ADOdb/ADOdb/releases) ก่อนติดตั้งจริง. PHP 8.6 / ADOdb v6 เป็นหัวข้อทดลองจนกว่าจะยืนยัน compatibility.

Smarty 5.9.5 เป็น stable baseline ที่ตรวจจาก [official release](https://github.com/smarty-php/smarty/releases/tag/v5.9.5) (29 ธันวาคม 2026); `^5.9.5` อนุญาต bug/security fixes ภายใน major 5. ตรวจ CI และ `composer audit` ก่อน deploy. ไม่เก็บ generated templates หรือ cache ใน Git.

## Author & License

**Phumin Decoknoi (ภูมินทร์ ดีโคกน้อย)** · [GitHub](https://github.com/PhuminDecOKnoi)

โค้ดและเนื้อหาต้นฉบับของโครงการเผยแพร่ภายใต้ [MIT License](LICENSE). เอกสารอ้างอิงภายนอกและ dependencies ยังคงอยู่ภายใต้สิทธิ์ของเจ้าของเดิม; ดู [Third-party Notices](THIRD_PARTY_NOTICES.md).

