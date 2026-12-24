# SUIT LMS — Sarhad University Learning Management System

**Learn. Connect. Achieve.**

A complete, database-driven, full-stack Learning Management System for
**Sarhad University of Science & Information Technology (SUIT), Mardan Campus**,
built with HTML5, CSS3 (advanced glassmorphism), JavaScript, **PHP 8+**, **MySQL**,
PDO prepared statements and the Fetch API.

---

## 1. Features

### Three role-based portals
| Portal | Highlights |
|---|---|
| **Admin** | Live statistics dashboard with charts, student/teacher/department/program/course/semester CRUD, enrollments, course & teacher assignment, assignment monitoring, attendance reports, examination & result publishing, announcements with targeting, analytics reports, system settings, DB backups, activity logs |
| **Teacher** | Dashboard, course workspaces (students, materials upload, assignments, announcements, timetable), submission evaluation with marks & feedback, attendance sessions with one-screen marking, exam marks entry (draft), notifications |
| **Student** | Dashboard with attendance %, enrolled courses, study material downloads, assignment submission (with re-submit and late detection), marks & feedback, attendance history subject-wise, exam schedules, published results with GPA, weekly timetable, notifications with preferences |

### Platform
- Secure authentication: `password_hash()` / `password_verify()`, login throttling (5 fails / 15 min), secure sessions (HttpOnly, SameSite, fingerprinting, periodic ID regeneration), forgot/reset password flow
- Role-based authorization on every page and API endpoint; teachers only see their courses, students only their own records
- CSRF tokens on every form and mutating API call; output escaping everywhere (XSS safe); PDO prepared statements (SQL-injection safe)
- Secure file uploads (extension + real-MIME validation, size limit, random stored names), authorization-checked downloads
- JSON API (`/api/...`) with consistent `{success, message, data}` responses and proper HTTP codes
- Notifications engine with per-user preferences; activity logging; database backup tool
- Full glassmorphism design system: light + dark mode, animated gradient background, floating academic symbols, 3D card tilt, scroll reveals, animated counters/progress bars, toasts, modals, skeletons, fully responsive (mobile sidebar included), reduced-motion support

---

## 2. Requirements

- XAMPP with **PHP 8.0+** and **MySQL/MariaDB** (or any Apache + PHP + MySQL stack)
- Chart.js is loaded from CDN for dashboard charts (internet needed for charts only; everything else works offline)

## 3. Installation (XAMPP on Windows)

1. Install [XAMPP](https://www.apachefriends.org) and start **Apache** and **MySQL**.
2. Copy the `SUIT-LMS` folder into `C:\xampp\htdocs\`.
3. Open **phpMyAdmin** → http://localhost/phpmyadmin
4. Import `database/lms_database.sql` (creates the `suit_lms` database and all tables), then import `database/seeders.sql`.
5. Copy `.env.example` to `.env` and set your DB credentials (XAMPP defaults are already filled: user `root`, empty password).
6. Visit **http://localhost/SUIT-LMS/**

### Seed accounts (change passwords after first login!)

| Role | Email | Password |
|---|---|---|
| Administrator | admin@suit.edu.pk | Admin@123 |
| Teacher (demo) | teacher@suit.edu.pk | Teacher@123 |
| Student (demo) | student@suit.edu.pk | Student@123 |

## 4. First steps as admin

1. Sign in as `admin@suit.edu.pk`, change your password via **Profile**.
2. Create departments/programs, academic sessions & semesters (mark one active).
3. Add teachers and students (auto-generated initial passwords are shown once).
4. Create courses, assign teachers, enroll students.
5. Teachers then manage materials, assignments, attendance and marks from their portal.

## 5. JSON API quick reference

All endpoints require a logged-in session. Mutations require the CSRF token
(header `X-CSRF-TOKEN` or field `_csrf`). See `routes/api.php` for the full map.

```bash
# Login (get session cookie)
curl -c jar.txt -X POST http://localhost/SUIT-LMS/login.php \
  -d "_csrf=TOKEN&email=admin@suit.edu.pk&password=Admin@123"

# List courses (role-scoped)
curl -b jar.txt http://localhost/SUIT-LMS/api/courses

# Create a course (admin)
curl -b jar.txt -X POST http://localhost/SUIT-LMS/api/courses \
  -H "X-CSRF-TOKEN: TOKEN" -H "Content-Type: application/json" \
  -d '{"code":"CS-310","title":"Computer Networks","credit_hours":3}'

# Submit an assignment (student, multipart)
curl -b jar.txt -X POST "http://localhost/SUIT-LMS/api/assignments/1/submit" \
  -H "X-CSRF-TOKEN: TOKEN" -F "file=@homework.pdf"
```

## 6. Security checklist

- [x] `password_hash()` / `password_verify()` (bcrypt)
- [x] PDO prepared statements everywhere
- [x] CSRF tokens (forms + API)
- [x] Output escaping (`e()` helper) on all rendered data
- [x] HttpOnly + SameSite session cookies, session regeneration, fingerprinting
- [x] Login throttling + `login_attempts` audit table
- [x] Role-based access control on pages **and** API endpoints
- [x] File type/MIME/size validation + random storage names + protected downloads
- [x] Secrets in `.env` (blocked by `.htaccess`), never in code
- [x] Security headers (`nosniff`, `SAMEORIGIN`, Referrer-Policy)
- [x] Error logging to `storage/logs` with `display_errors` off in production

## 7. Notes & limitations

- **Mail:** default `MAIL_DRIVER=log` writes e-mails to `storage/logs/mail.log`
  so password-reset works on any machine without an SMTP server. Set
  `MAIL_DRIVER=smtp` and configure a host for real delivery.
- **Logo:** the official SUIT logo is bundled from the university website
  (`suit.edu.pk`). Replace the files in `public/assets/images/` if the
  university updates its branding.
- **Charts** use Chart.js from a CDN; pages remain fully functional without it.
- Backups land in `storage/backups/` — keep that folder out of the web root
  when deploying to a public host (the shipped `.htaccess` already denies web access).

## 8. Project structure

See the `routes/` folder for the full page/API map. Key directories:

```
SUIT-LMS/
├── index.php, login.php, logout.php, dashboard.php   # entry points
├── forgot-password.php, reset-password.php, help.php, download.php
├── config/            # app, database (PDO), session, mail
├── app/Core/          # Auth, CSRF, Validator, FileUploader, Response, Logger, Mailer, Notifier
├── app/Helpers/       # global helper functions
├── admin/ teacher/ student/   # role portals (real pages)
├── api/               # JSON endpoints + pretty router
├── resources/views/   # layouts (dashboard shell, public shell, components)
├── public/assets/     # css, js, official SUIT logo, illustrations
├── database/          # lms_database.sql, seeders.sql, migrations/
├── storage/           # uploads (assignments/materials/profiles/documents), logs, backups
└── routes/ tests/     # route maps, test notes
```

---
© Sarhad University of Science & Information Technology — SUIT LMS.
