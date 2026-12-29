# School Management System

A school office system built with Laravel and MySQL for the day-to-day work of a
private school: admissions, class registers, monthly fee collection and the
records a principal checks first thing in the morning. I built it as a portfolio
project around how a school in Pakistan actually runs — fee vouchers with a due
date, guardian phone numbers on every student record, and a morning register
marked class by class.

![School Management System dashboard](docs/screenshot.png)

## What it does

- **Dashboard** — total students and teachers, today's attendance, fee collected
  against the month's due amount, and the latest admissions.
- **Students** — admission form with automatic roll numbers per class, search by
  student or guardian name, and filtering by class.
- **Attendance** — open a class register for any date and mark present, absent
  or late. Saving again for the same date updates the same register instead of
  creating duplicates.
- **Fees** — receive a student's monthly fee, see how much of the month has been
  collected, and pull up the pending list for follow-up calls.
- **Teachers** — staff list with subject, phone and which class each teacher is
  class teacher of.

## Tech stack

- PHP 8.2, Laravel 11
- MySQL 8 (schema also provided as plain SQL)
- Blade templates, plain CSS
- Eloquent models and relationships, form validation, pagination

## Project structure

```
app/Http/Controllers/   Dashboard, Student, Teacher, Fee and Attendance controllers
app/Models/             Student, Teacher, SchoolClass, FeePayment, Attendance
database/migrations/    Table definitions for classes, students, teachers, fees, attendance
database/seeders/       Sample classes, teachers and admissions
database/schema.sql     Same schema as plain MySQL, if you prefer importing it directly
database/seed.sql       Sample rows to go with schema.sql
resources/views/        Blade views (layout, dashboard, students, teachers, fees, attendance)
routes/web.php          Web routes
preview/index.html      Standalone dashboard preview, no server needed
```

## Running it

Preview first — no setup needed:

```
open preview/index.html
```

The preview is a self-contained page with sample data. The class selector
updates the headline numbers, the search box filters recent admissions, and the
Class 8-A register can be marked and submitted.

Full Laravel setup:

```bash
composer install
cp .env.example .env   # set DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Then open http://127.0.0.1:8000.

If you would rather skip migrations, import `database/schema.sql` and
`database/seed.sql` into MySQL directly.

## Notes

- Fees are stored per payment rather than as a paid/unpaid flag, so part
  payments and late payments stay visible in a student's history.
- Attendance has a unique key on student + date, which keeps re-saving a
  register safe.
- Amounts are kept in whole rupees, matching how school fee vouchers are issued.

## Portfolio entry

**Name:** School Management System — Laravel & MySQL

**Description:** Portfolio project for running a school office: student
admissions with guardian records, daily class attendance registers, monthly fee
collection with a pending-fee list, teacher records, and a principal's
dashboard showing attendance and fee recovery at a glance. Built with Laravel,
Eloquent, Blade and MySQL, with migrations, seeders and a standalone dashboard
preview.

**Skills:** Laravel, PHP, MySQL, Eloquent ORM, Blade, RESTful Routing,
Database Design, HTML, CSS, JavaScript
