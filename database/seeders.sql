-- =============================================================
-- SUIT LMS - Seed data (import AFTER lms_database.sql)
-- Passwords are bcrypt hashes (PHP password_hash / password_verify).
--   admin@suit.edu.pk    / Admin@123
--   teacher@suit.edu.pk  / Teacher@123   (demo teacher, SUIT-EMP-0001)
--   student@suit.edu.pk  / Student@123   (demo student, SUIT-2024-0001)
-- CHANGE THESE PASSWORDS IMMEDIATELY AFTER FIRST LOGIN.
-- =============================================================

USE `suit_lms`;

-- Roles ----------------------------------------------------------------
INSERT INTO `roles` (`id`, `name`, `slug`, `description`) VALUES
(1, 'Administrator', 'admin',     'Full access to every module and setting'),
(2, 'Teacher',       'teacher',   'Manage assigned courses, assignments, attendance and results'),
(3, 'Student',       'student',   'Access own courses, materials, assignments, attendance and results');

-- Permissions -----------------------------------------------------------
INSERT INTO `permissions` (`id`, `name`, `slug`) VALUES
(1,  'Manage Users',        'users.manage'),
(2,  'Manage Departments',  'departments.manage'),
(3,  'Manage Courses',      'courses.manage'),
(4,  'Manage Semesters',    'semesters.manage'),
(5,  'Manage Assignments',  'assignments.manage'),
(6,  'Evaluate Assignments','assignments.evaluate'),
(7,  'Manage Attendance',   'attendance.manage'),
(8,  'Manage Examinations', 'examinations.manage'),
(9,  'Publish Results',     'results.publish'),
(10, 'Manage Announcements','announcements.manage'),
(11, 'View Reports',        'reports.view'),
(12, 'Manage Settings',     'settings.manage'),
(13, 'Submit Assignments',  'assignments.submit'),
(14, 'View Own Records',    'records.view');

INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(1,1),(1,2),(1,3),(1,4),(1,5),(1,6),(1,7),(1,8),(1,9),(1,10),(1,11),(1,12),
(2,5),(2,6),(2,7),(2,9),(2,10),(2,14),
(3,13),(3,14);

-- Users -----------------------------------------------------------------
INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `password`, `phone`, `status`) VALUES
(1, 1, 'System Administrator', 'admin@suit.edu.pk',
   '$2y$10$IC0rRTeDTsbm9Iuq6RrfC.f8JH4YnJCNHDoc2ZfKa9r3OsZSUYkBu',
   '091-5230931', 'active'),
(2, 2, 'Dr. Ahmad Khalil', 'teacher@suit.edu.pk',
   '$2y$10$a/8vhbAhu/OY1ZEMFPT1behkMOk9.KVyB2Zlnf8eV0xiWhp2y85iK',
   '0300-0000001', 'active'),
(3, 3, 'Ali Raza Khan', 'student@suit.edu.pk',
   '$2y$10$0OkUpUaQtLYco8tu4Qex2OO0DGtDHbKW1Sx/zRoCreRyiPvvbYC9O',
   '0301-0000001', 'active');

-- Faculties ---------------------------------------------------------------
INSERT INTO `faculties` (`id`, `name`, `code`) VALUES
(1, 'Faculty of Engineering & Technology', 'FET'),
(2, 'Faculty of Sciences, Computer Science & IT', 'FCSIT'),
(3, 'Faculty of Management Sciences', 'FMS'),
(4, 'Faculty of Arts, Social Sciences & Education', 'FASSE');

-- Departments ---------------------------------------------------------------
INSERT INTO `departments` (`id`, `faculty_id`, `name`, `code`) VALUES
(1, 2, 'Department of Computer Science & IT', 'CSIT'),
(2, 2, 'Department of Mathematics', 'MATH'),
(3, 1, 'Department of Electrical Engineering', 'EE'),
(4, 3, 'Department of Business Administration', 'MBA'),
(5, 4, 'Department of English', 'ENG');

-- Programs (referenced by students) ------------------------------------------
INSERT INTO `programs` (`id`, `department_id`, `name`, `code`, `degree_level`, `duration_semesters`, `total_credit_hours`) VALUES
(1, 1, 'BS Computer Science', 'BS-CS',  'Undergraduate', 8, 136),
(2, 1, 'BS Software Engineering', 'BS-SE', 'Undergraduate', 8, 136),
(3, 1, 'BS Artificial Intelligence', 'BS-AI', 'Undergraduate', 8, 136),
(4, 3, 'BSc Electrical Engineering', 'BS-EE', 'Undergraduate', 8, 136),
(5, 4, 'BBA (Hons)', 'BBA', 'Undergraduate', 8, 138);

-- Academic sessions & semesters --------------------------------------------
INSERT INTO `academic_sessions` (`id`, `name`, `start_date`, `end_date`, `is_active`) VALUES
(1, '2023-2025', '2023-09-01', '2025-08-31', 0),
(2, '2025-2027', '2025-09-01', '2027-08-31', 1);

INSERT INTO `semesters` (`id`, `academic_session_id`, `name`, `semester_number`, `start_date`, `end_date`, `is_active`) VALUES
(1, 1, 'Fall 2023', 1, '2023-09-01', '2024-01-31', 0),
(2, 1, 'Spring 2024', 2, '2024-02-01', '2024-06-30', 0),
(3, 2, 'Fall 2025', 3, '2025-09-01', '2026-01-31', 1),
(4, 2, 'Spring 2026', 4, '2026-02-01', '2026-06-30', 0);

-- Teachers ------------------------------------------------------------------
INSERT INTO `teachers` (`id`, `user_id`, `employee_no`, `department_id`, `designation`, `qualification`, `joining_date`) VALUES
(1, 2, 'SUIT-EMP-0001', 1, 'Assistant Professor', 'PhD Computer Science', '2018-09-01');

-- Students (after programs & semesters exist) --------------------------------
INSERT INTO `students` (`id`, `user_id`, `student_no`, `department_id`, `program_id`, `semester_id`, `admission_date`) VALUES
(1, 3, 'SUIT-2024-0001', 1, 1, 3, '2024-09-01');

-- Courses ---------------------------------------------------------------------
INSERT INTO `courses` (`id`, `department_id`, `semester_id`, `code`, `title`, `credit_hours`, `description`) VALUES
(1, 1, 3, 'CS-301', 'Data Structures & Algorithms', 3, 'Stacks, queues, trees, graphs, hashing and algorithm analysis.'),
(2, 1, 3, 'CS-305', 'Database Systems', 3, 'Relational model, SQL, normalization, transactions and indexing.'),
(3, 1, 3, 'CS-309', 'Operating Systems', 3, 'Processes, threads, memory management, file systems and scheduling.'),
(4, 2, 3, 'MTH-301', 'Linear Algebra', 3, 'Matrices, vector spaces, eigenvalues and applications.');

-- Teacher course assignment -----------------------------------------------------
INSERT INTO `teacher_courses` (`teacher_id`, `course_id`, `semester_id`, `is_primary`) VALUES
(1, 1, 3, 1), (1, 2, 3, 1);

-- Course enrollment ---------------------------------------------------------------
INSERT INTO `course_enrollments` (`course_id`, `student_id`, `semester_id`) VALUES
(1, 1, 3), (2, 1, 3);

-- Grade scales ----------------------------------------------------------------
INSERT INTO `grade_scales` (`grade`, `min_marks`, `max_marks`, `grade_point`) VALUES
('A',  85.00, 100.00, 4.00),
('B+', 80.00, 84.99,  3.70),
('B',  75.00, 79.99,  3.30),
('C+', 70.00, 74.99,  3.00),
('C',  60.00, 69.99,  2.50),
('D',  50.00, 59.99,  2.00),
('F',  0.00,  49.99,  0.00);

-- Classrooms --------------------------------------------------------------------
INSERT INTO `classrooms` (`name`, `code`, `building`, `floor`, `capacity`) VALUES
('Lecture Hall A', 'LH-A', 'Main Block', 'Ground', 120),
('Computer Lab 1', 'CL-1', 'CS Block', 'First', 40),
('Computer Lab 2', 'CL-2', 'CS Block', 'First', 40),
('Room 204', 'R-204', 'Main Block', 'Second', 60);

-- Timetable (Fall 2025, CS-301 & CS-305) ------------------------------------------
INSERT INTO `timetable` (`course_id`, `classroom_id`, `teacher_id`, `semester_id`, `day_of_week`, `start_time`, `end_time`) VALUES
(1, 2, 1, 3, 1, '09:00:00', '10:30:00'),
(1, 2, 1, 3, 3, '09:00:00', '10:30:00'),
(2, 3, 1, 3, 2, '11:00:00', '12:30:00'),
(2, 3, 1, 3, 4, '11:00:00', '12:30:00');

-- Academic calendar ------------------------------------------------------------
INSERT INTO `academic_calendar` (`title`, `event_type`, `start_date`, `end_date`, `description`) VALUES
('Fall 2025 Classes Begin', 'academic', '2025-09-01', '2025-09-01', 'First day of classes for Fall 2025'),
('Midterm Examinations', 'examination', '2025-11-10', '2025-11-15', 'Midterm exam week'),
('Final Examinations', 'examination', '2026-01-19', '2026-01-28', 'Final exam week'),
('Semester Break', 'holiday', '2026-01-29', '2026-02-08', 'Winter break');

-- System settings ---------------------------------------------------------------
INSERT INTO `system_settings` (`setting_key`, `setting_value`, `description`) VALUES
('app_name', 'SUIT LMS', 'Application display name'),
('university_name', 'Sarhad University of Science & Information Technology', 'University full name'),
('university_campus', 'Mardan Campus', 'Campus label'),
('tagline', 'Learn. Connect. Achieve.', 'Application tagline'),
('academic_year', '2025-2027', 'Current academic session'),
('max_upload_mb', '10', 'Maximum upload size in megabytes'),
('allow_registration', '0', 'Whether public self-registration is enabled');

-- Welcome announcement -----------------------------------------------------------
INSERT INTO `announcements` (`user_id`, `title`, `body`, `target_role`) VALUES
(1, 'Welcome to SUIT LMS',
 'The Sarhad University Learning Management System is now live. Students can view courses, download materials, submit assignments and track attendance. Teachers can manage courses, assignments and results from their portals.',
 'all');
