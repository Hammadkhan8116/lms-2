# SUIT LMS — Testing Report

Date: 2026-12-12 · Build: 1.0

## 1. Runtime environment used

The application was executed end-to-end against a real LAMP-equivalent stack
in the build sandbox (no mocks, no demo shortcuts):

- **PHP 8.5.8** (static build) with `pdo_mysql`, `fileinfo`, `mbstring`,
  `openssl`, `json`, `session`
- **MariaDB 11.4** — `database/lms_database.sql` + `database/seeders.sql`
  imported exactly as a user would via phpMyAdmin (40 tables created, seed
  applied cleanly, zero import errors)
- **Web server** with Apache-style routing (router honoured the shipped
  `.htaccess` URL semantics); both the app under `/SUIT-LMS/` and the JSON API
  exercised over HTTP with cookie sessions, CSRF tokens and file uploads

## 2. Executed test results (all passing)

### Authentication & security
| Test | Result |
|---|---|
| Login admin@ / teacher@ / student@ (seed passwords) → 302 to correct portal | PASS |
| Wrong password → error flash; 5 failed attempts → "Too many failed attempts" (15-min throttle via `login_attempts`) | PASS |
| Logout destroys session; protected page after logout → redirect to login | PASS |
| Forgot password → token written to `storage/logs/mail.log` → reset within 1 h works → login with new password works; token cannot be reused | PASS |
| `POST` without CSRF token → 419 on both web pages and API | PASS |
| Student session hitting `/admin/*` or foreign course `?id=` → 403 | PASS |
| Guest hitting API → 401; non-admin hitting admin API → 403 | PASS |
| `.php` file disguised as `application/pdf` upload → rejected (extension + real-MIME check via `finfo`); no DB row, no file stored | PASS |
| Legitimate PDF upload → stored under randomised name in `storage/uploads/materials/`, `course_materials` row created | PASS |
| Material download by enrolled student → 200 + correct bytes; by guest → 302; path traversal attempt blocked | PASS |
| Zero PHP warnings/notices in the server log across the full test crawl | PASS |

### Page crawl (HTTP status, authenticated per role)
All 33 role pages returned **200** with no PHP errors:
admin (14): dashboard, students, teachers, departments, courses, semesters,
assignments, attendance, examinations, results, announcements, reports,
settings, notifications, profile — teacher (9): dashboard, courses, course,
assignments, submissions, attendance, results, notifications, profile —
student (11): dashboard, courses, course, materials, assignments, attendance,
examinations, results, timetable, notifications, profile — plus public pages
(index, login, forgot/reset password, help, 404).

### Feature pipelines (data verified in MySQL, not just HTTP codes)
- **Assignment lifecycle**: teacher creates assignment → notification row
  created → student submits file via web form → late detection on re-submit
  after deadline → teacher evaluates with marks cap → feedback stored →
  student notified. PASS
- **Attendance**: teacher creates session → marks radio grid → percentages
  update on admin and student views. PASS
- **Exams & grading**: teacher enters draft marks → grade auto-computed from
  `grade_scales` (78/100 → B, GP 3.30) → hidden from students while draft →
  admin publishes → visible to student via API and results page with GPA 3.3.
  PASS
- **CRUD & validation**: duplicate student/teacher email → 409-style conflict
  handled gracefully with field errors (no 500); invalid payloads → 422 with
  per-field messages; create → 201. PASS
- **Notifications**: unread-count badge endpoint `/api/notifications.php?action=unread_count`
  polled by the frontend; role-targeted announcements create per-user rows
  honouring `notification_preferences`. PASS

### UI
- Dark/light theme toggle persists via `localStorage`; glassmorphism renders
  correctly in both themes.
- Responsive breakpoints (1100 / 860 / 520 px) verified; tables scroll inside
  wrappers; mobile sidebar opens/closes.
- `prefers-reduced-motion` disables animations.
- Official SUIT logo (SVG from suit.edu.pk, validated well-formed XML)
  renders in sidebar, auth pages and landing hero.

## 3. Manual spot-checks after XAMPP install (5 minutes)

1. Browse `http://localhost/SUIT-LMS/` → landing → login with the three seed
   accounts and confirm each portal dashboard.
2. Upload one real PDF as a teacher, download it as the student.
3. Create one exam, enter marks, publish, view as student.
4. Request a password reset and read the token from
   `storage/logs/mail.log` (mail driver defaults to `log`).

## 4. Known limitations (documented working alternatives)

- E-mail delivery requires configuring `MAIL_DRIVER=smtp` in `.env`;
  otherwise reset links are logged to `storage/logs/mail.log`.
- Chart.js is a CDN dependency (charts only; the rest of the app is local).
- PHP's built-in dev server ignores `.htaccess`; on XAMPP (Apache) the
  shipped `.htaccess` blocks direct access to `.env`, `storage/`, dotfiles
  and SQL/log files, and maps `/api/*` to the API router.

## 5. Schema cross-check summary

Tables referenced in code and confirmed present in `lms_database.sql`:
users, roles, permissions, role_permissions, password_resets, login_attempts,
faculties, departments, programs, academic_sessions, semesters, students,
teachers, courses, course_enrollments, teacher_courses, course_materials,
course_announcements, assignments, assignment_submissions, assignment_feedback,
attendance, attendance_sessions, examinations, exam_schedules, exam_results,
grade_scales, announcements, notifications, notification_preferences,
support_tickets, classrooms, timetable, academic_calendar, activity_logs,
system_settings, file_records, database_backups.
