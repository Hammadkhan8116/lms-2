<?php
/**
 * /api/attendance
 *  GET ?course_id=&date= — records (teacher owner / admin), student sees own
 *  POST — mark attendance (teacher, own course) {session_id, marks:{student_id:status}}
 */
require_once __DIR__ . '/_bootstrap.php';
api_csrf();

try {
    $method = $_SERVER['REQUEST_METHOD'];
    $role = Auth::role();

    if ($method === 'GET') {
        if ($role === 'student') {
            $st = Auth::profile();
            $rows = DB::all(
                'SELECT ase.session_date, a.status, c.code FROM attendance a
                 JOIN attendance_sessions ase ON ase.id=a.session_id JOIN courses c ON c.id=ase.course_id
                 WHERE a.student_id = ? ORDER BY ase.session_date DESC LIMIT 90', [(int)$st['id']]);
            Response::ok($rows);
        }
        api_roles('admin', 'teacher');
        $sessionId = (int)($_GET['session_id'] ?? 0);
        if ($sessionId) {
            $sess = DB::one('SELECT * FROM attendance_sessions WHERE id = ?', [$sessionId]);
            if (!$sess) Response::error('Session not found.', 404);
            if ($role === 'teacher' && (int)$sess['teacher_id'] !== (int)Auth::profile()['id']) Response::error('Forbidden.', 403);
            Response::ok(DB::all(
                'SELECT a.*, st.student_no, u.name FROM attendance a
                 JOIN students st ON st.id=a.student_id JOIN users u ON u.id=st.user_id
                 WHERE a.session_id = ? ORDER BY u.name', [$sessionId]));
        }
        Response::ok(DB::all(
            'SELECT ase.*, c.code FROM attendance_sessions ase JOIN courses c ON c.id=ase.course_id
             WHERE (? = "admin" OR ase.teacher_id = ?) ORDER BY ase.session_date DESC LIMIT 60',
            [$role, (int)Auth::profile()['id']]));
    }

    if ($method === 'POST') {
        api_roles('teacher');
        $body = api_body();
        $t = Auth::profile();
        $sessionId = (int)($body['session_id'] ?? 0);
        $sess = DB::one('SELECT * FROM attendance_sessions WHERE id = ? AND teacher_id = ?', [$sessionId, (int)$t['id']]);
        if (!$sess) Response::error('Session not found.', 404);
        $marks = $body['marks'] ?? [];
        if (!is_array($marks)) Response::error('marks must be an object of student_id => status.', 422);
        DB::pdo()->beginTransaction();
        try {
            foreach ($marks as $studentId => $status) {
                if (!in_array($status, ['present', 'absent', 'leave', 'late'], true)) continue;
                DB::insert(
                    'INSERT INTO attendance (session_id, student_id, status) VALUES (?,?,?)
                     ON DUPLICATE KEY UPDATE status = VALUES(status)',
                    [$sessionId, (int)$studentId, $status]
                );
            }
            DB::pdo()->commit();
        } catch (Throwable $e) {
            DB::pdo()->rollBack();
            throw $e;
        }
        Logger::log('api.attendance.mark', "Session #{$sessionId} via API");
        Response::ok(['session_id' => $sessionId], 'Attendance saved.');
    }

    Response::error('Method not allowed.', 405);
} catch (Throwable $e) {
    Response::exception($e);
}
