# Coaching Center Management System

A multi-user coaching-center / tuition-center management platform built with **Laravel 13 + MySQL**.
Bilingual (English / বাংলা), themed in white + `#0F3040`, with GreenWeb SMS integration.

## Features

**Core**
- **Admissions** — student intake with auto-generated Student ID, optional auto-roll, and an auto-created admission-fee invoice.
- **Students** — profiles with guardian/parent name & phone, photo, performance chart, dues, printable **QR ID card**.
- **Roll Assignment** — bulk auto-numbering (by name / admission date) or manual per-class editing.
- **Classes / Subjects / Batches** — full academic setup, each with Bangla names.
- **Exams & Quizzes** — create quizzes (single-subject) or term/final exams (multi-subject); **enter marks per student** in a grid; grades & GPA auto-computed from a configurable grading scale.
- **Report Cards** — auto-generated merit list (ranked) and printable individual report cards.
- **Merit List** — fully ranked, printable result sheet per exam (ties share a position), with subject-wise marks, GPA, grade, pass/fail and class summary — sized for the notice board.
- **Class Routine** — weekly period × weekday grid with **automatic conflict detection**: the same teacher, room or batch can never be double-booked. Filter by class/teacher/room, plus a printable landscape wall chart.
- **Attendance** — daily grid with one-click "mark all present" and **auto-SMS to guardians of absentees**.
- **Fees** — per-student invoices, bulk monthly invoice generation, fee collection with printable money receipts.
- **Grades** — editable GPA-5 grading scale (Bangladesh default seeded).

**SMS (GreenWeb)**
- Quiz/exam **marks SMS** to parents, **fee reminders** (single & bulk), **payment confirmation**, **attendance alerts**, **admission welcome**, and **bulk SMS** by class/all/custom numbers.
- Every message is logged with status, segment count, and Unicode (Bangla = 70 chars/segment) awareness. Fully configurable message templates with `{placeholders}`.

**Admin**
- **Branding** — upload institute logo & name (English + Bangla), address, phone, theme color, currency symbol.
- **Users & Roles** — `admin` / `teacher` / `accountant` with route-level authorization.
- **Database Backup & Restore** — one-click `mysqldump` backups (download / restore / delete) plus restore-from-uploaded-`.sql`.
- **Parent Portal** — public, login-free result & dues lookup by Student ID (`/result`), including a **progress trend** chart (marks % across exams) and a 6-month attendance breakdown.

## Setup

```bash
composer install
cp .env.example .env          # then set DB + GREENWEB_SMS_TOKEN
php artisan key:generate
# create the database:  CREATE DATABASE coaching_center;
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Requires `mysqldump` / `mysql` on the PATH for the backup module.

### Demo accounts (from seeder)
| Role | Email | Password |
|------|-------|----------|
| Admin | admin@coaching.test | password |
| Teacher | teacher@coaching.test | password |
| Accountant | accountant@coaching.test | password |

## SMS configuration
Set `GREENWEB_SMS_TOKEN` in `.env` (or paste the token under **Settings → SMS Settings**, which overrides `.env`). Get the token from your GreenWeb panel at https://sms.greenweb.com.bd. Numbers are auto-normalized to the `8801XXXXXXXXX` format.

## Tech
Laravel 13 · MySQL · Blade + Bootstrap 5 · Chart.js · simple-qrcode · GreenWeb SMS API.
