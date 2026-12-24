<?php
/** Protected file download — authorizes against the owning module. */
require_once __DIR__ . '/config/config.php';
Auth::requireLogin();

$type = (string)($_GET['type'] ?? '');
$id   = (int)($_GET['id'] ?? 0);
$uid  = Auth::id();
$role = Auth::role();
$record = null;

switch ($type) {
    case 'material':
        $record = DB::one('SELECT * FROM course_materials WHERE id = ?', [$id]);
        if ($record) {
            $allowed = $role === 'admin'
                || ($role === 'teacher' && DB::count('teacher_courses', 'teacher_id = (SELECT id FROM teachers WHERE user_id = ?) AND course_id = ?', [$uid, $record['course_id']]) > 0)
                || ($role === 'student' && DB::count('course_enrollments', 'student_id = (SELECT id FROM students WHERE user_id = ?) AND course_id = ? AND status = ?', [$uid, $record['course_id'], 'enrolled']) > 0);
            if (!$allowed) { http_response_code(403); exit('Forbidden'); }
        }
        break;
    case 'assignment':
        $record = DB::one('SELECT * FROM assignments WHERE id = ?', [$id]);
        if ($record) {
            $allowed = $role === 'admin'
                || ($role === 'teacher' && DB::count('teacher_courses', 'teacher_id = (SELECT id FROM teachers WHERE user_id = ?) AND course_id = ?', [$uid, $record['course_id']]) > 0)
                || ($role === 'student' && DB::count('course_enrollments', 'student_id = (SELECT id FROM students WHERE user_id = ?) AND course_id = ? AND status = ?', [$uid, $record['course_id'], 'enrolled']) > 0);
            if (!$allowed) { http_response_code(403); exit('Forbidden'); }
            $record['file_path'] = $record['attachment_path'];
        }
        break;
    case 'submission':
        $record = DB::one('SELECT s.*, a.course_id FROM assignment_submissions s JOIN assignments a ON a.id = s.assignment_id WHERE s.id = ?', [$id]);
        if ($record) {
            $allowed = $role === 'admin'
                || ($role === 'teacher' && DB::count('teacher_courses', 'teacher_id = (SELECT id FROM teachers WHERE user_id = ?) AND course_id = ?', [$uid, $record['course_id']]) > 0)
                || ($role === 'student' && DB::count('students', 'id = ? AND user_id = ?', [$record['student_id'], $uid]) > 0);
            if (!$allowed) { http_response_code(403); exit('Forbidden'); }
        }
        break;
    default:
        http_response_code(404);
        exit('Unknown file type.');
}

if (!$record || empty($record['file_path'] ?? null)) {
    http_response_code(404);
    exit('File not found.');
}

Logger::log('file.download', "Downloaded {$type}#{$id}");
FileUploader::download($record['file_path']);
