<?php
/**
 * SUIT LMS — web route map (reference for the flat-file structure).
 *
 * The application ships as a classic PHP app where each page is a real file
 * (ideal for XAMPP). This map documents the URL surface; the JSON API is
 * additionally routed through /api/index.php (see .htaccess).
 */

return [
    // Public
    'GET /'                     => 'index.php (landing)',
    'GET /login.php'            => 'login.php',
    'POST /login.php'           => 'login.php (authenticate)',
    'GET /logout.php'           => 'logout.php',
    'GET|POST /forgot-password.php' => 'forgot-password.php',
    'GET|POST /reset-password.php'  => 'reset-password.php',
    'GET /download.php'         => 'download.php?type=&id= (protected files)',
    'GET /help.php'             => 'help.php (support tickets)',
    'GET /dashboard.php'        => 'role-based redirect',

    // Admin
    'GET /admin/dashboard.php'  => 'admin/dashboard.php',
    'GET|POST /admin/students.php'     => 'student CRUD + search + activate/deactivate',
    'GET|POST /admin/teachers.php'     => 'teacher CRUD + course assignment',
    'GET|POST /admin/departments.php'  => 'departments & programs CRUD',
    'GET|POST /admin/courses.php'      => 'course CRUD + enrollment + teacher assign',
    'GET|POST /admin/semesters.php'    => 'sessions & semesters CRUD',
    'GET /admin/assignments.php'       => 'assignment monitoring + submissions',
    'GET /admin/attendance.php'        => 'attendance reports & percentages',
    'GET|POST /admin/examinations.php' => 'exams, schedules, publish results',
    'GET|POST /admin/results.php'      => 'results browser, unpublish',
    'GET|POST /admin/announcements.php'=> 'announcements CRUD + targeting',
    'GET /admin/reports.php'           => 'analytics charts',
    'GET|POST /admin/settings.php'     => 'settings, backups, activity logs',
    'GET /admin/notifications.php'     => 'notifications center',
    'GET|POST /admin/profile.php'      => 'profile & password',

    // Teacher
    'GET /teacher/dashboard.php'   => 'teacher dashboard',
    'GET /teacher/course.php?id='  => 'course workspace (students/materials/assignments/attendance/announcements/timetable)',
    'GET /teacher/assignments.php' => 'all assignments',
    'GET|POST /teacher/submissions.php?assignment_id=' => 'evaluate submissions',
    'GET|POST /teacher/attendance.php' => 'sessions + marking',
    'GET|POST /teacher/results.php'    => 'enter exam marks (draft)',
    'GET|POST /teacher/profile.php'    => 'profile & password',
    'GET /teacher/notifications.php'   => 'notifications center',

    // Student
    'GET /student/dashboard.php'   => 'student dashboard',
    'GET /student/course.php?id='  => 'course view (materials/assignments/announcements/schedule)',
    'GET /student/materials.php'   => 'all materials',
    'GET|POST /student/assignments.php' => 'view & submit assignments',
    'GET /student/attendance.php'  => 'attendance history & percentages',
    'GET /student/examinations.php'=> 'exam schedule',
    'GET /student/results.php'     => 'published results & GPA',
    'GET /student/timetable.php'   => 'weekly timetable',
    'GET|POST /student/notifications.php' => 'notifications & preferences',
    'GET|POST /student/profile.php'     => 'profile & password',
];
