<?php
/** /api/materials — GET list (role-scoped). Upload is handled by the course UI. */
require_once __DIR__ . '/_bootstrap.php';

try {
    $role = Auth::role();
    if ($role === 'student') {
        $st = Auth::profile();
        Response::ok(DB::all(
            "SELECT m.id, m.title, m.file_name, m.file_size, m.created_at, c.code FROM course_materials m
             JOIN courses c ON c.id=m.course_id
             JOIN course_enrollments e ON e.course_id=m.course_id AND e.student_id=? AND e.status='enrolled'
             ORDER BY m.created_at DESC LIMIT 100", [(int)$st['id']]));
    }
    if ($role === 'teacher') {
        $t = Auth::profile();
        Response::ok(DB::all(
            "SELECT m.id, m.title, m.file_name, m.file_size, m.created_at, c.code FROM course_materials m
             JOIN courses c ON c.id=m.course_id
             WHERE m.course_id IN (SELECT course_id FROM teacher_courses WHERE teacher_id=?)
             ORDER BY m.created_at DESC LIMIT 100", [(int)$t['id']]));
    }
    Response::ok(DB::all(
        'SELECT m.id, m.title, m.file_name, m.file_size, m.created_at, c.code
         FROM course_materials m JOIN courses c ON c.id=m.course_id ORDER BY m.created_at DESC LIMIT 100'));
} catch (Throwable $e) {
    Response::exception($e);
}
