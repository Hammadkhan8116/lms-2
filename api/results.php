<?php
/**
 * /api/results
 *  GET — student: own published results; teacher: draft+published for own courses; admin: all
 *  GET ?examination_id=N&course_id=N — filtered
 */
require_once __DIR__ . '/_bootstrap.php';

try {
    $role = Auth::role();
    $examId = (int)($_GET['examination_id'] ?? 0);
    $courseId = (int)($_GET['course_id'] ?? 0);
    $params = [];

    if ($role === 'student') {
        $st = Auth::profile();
        $where = "r.student_id = ? AND r.status = 'published'";
        $params[] = (int)$st['id'];
        if ($examId) { $where .= ' AND r.examination_id = ?'; $params[] = $examId; }
        if ($courseId) { $where .= ' AND r.course_id = ?'; $params[] = $courseId; }
        $rows = DB::all(
            "SELECT r.*, c.code, c.title, e.name AS examination FROM exam_results r
             JOIN courses c ON c.id=r.course_id JOIN examinations e ON e.id=r.examination_id
             WHERE $where ORDER BY e.start_date DESC, c.code", $params);
        Response::ok($rows);
    }

    if ($role === 'teacher') {
        $t = Auth::profile();
        $where = 'r.course_id IN (SELECT course_id FROM teacher_courses WHERE teacher_id = ?)';
        $params[] = (int)$t['id'];
        if ($examId) { $where .= ' AND r.examination_id = ?'; $params[] = $examId; }
        if ($courseId) { $where .= ' AND r.course_id = ?'; $params[] = $courseId; }
        $rows = DB::all(
            "SELECT r.*, c.code, st.student_no, u.name AS student FROM exam_results r
             JOIN courses c ON c.id=r.course_id
             JOIN students st ON st.id=r.student_id JOIN users u ON u.id=st.user_id
             WHERE $where ORDER BY u.name LIMIT 500", $params);
        Response::ok($rows);
    }

    // admin
    $where = '1=1';
    if ($examId) { $where .= ' AND r.examination_id = ?'; $params[] = $examId; }
    if ($courseId) { $where .= ' AND r.course_id = ?'; $params[] = $courseId; }
    Response::ok(DB::all(
        "SELECT r.*, c.code, st.student_no, u.name AS student, e.name AS examination FROM exam_results r
         JOIN courses c ON c.id=r.course_id JOIN examinations e ON e.id=r.examination_id
         JOIN students st ON st.id=r.student_id JOIN users u ON u.id=st.user_id
         WHERE $where ORDER BY r.examination_id, u.name LIMIT 500", $params));
} catch (Throwable $e) {
    Response::exception($e);
}
