<?php
/**
 * /api/courses
 *  GET    — role-scoped course list
 *  POST   — create course (admin)
 *  GET    ?id=N — course detail
 *  PUT    — update course (admin)
 *  DELETE — archive/delete course (admin)
 */
require_once __DIR__ . '/_bootstrap.php';
api_csrf();

try {
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'GET') {
        $role = Auth::role();
        if ($role === 'admin') {
            $rows = DB::all(
                'SELECT c.*, d.name AS department, s.name AS semester,
                    (SELECT COUNT(*) FROM course_enrollments e WHERE e.course_id=c.id AND e.status="enrolled") AS enrolled_count
                 FROM courses c LEFT JOIN departments d ON d.id=c.department_id
                 LEFT JOIN semesters s ON s.id=c.semester_id ORDER BY c.code');
        } elseif ($role === 'teacher') {
            $t = Auth::profile();
            $rows = DB::all(
                'SELECT c.*, s.name AS semester FROM teacher_courses tc
                 JOIN courses c ON c.id=tc.course_id LEFT JOIN semesters s ON s.id=tc.semester_id
                 WHERE tc.teacher_id = ? ORDER BY c.code', [(int)$t['id']]);
        } else {
            $st = Auth::profile();
            $rows = DB::all(
                "SELECT c.*, s.name AS semester FROM course_enrollments e
                 JOIN courses c ON c.id=e.course_id LEFT JOIN semesters s ON s.id=e.semester_id
                 WHERE e.student_id = ? AND e.status='enrolled' ORDER BY c.code", [(int)$st['id']]);
        }
        Response::ok($rows);
    }

    if ($method === 'POST') {
        api_roles('admin');
        $body = api_body();
        $v = new Validator($body);
        $v->required('code')->required('title')->int('credit_hours', 1, 6);
        if (!$v->passes()) Response::error('Validation failed.', 422, $v->errors());
        $id = DB::insert(
            'INSERT INTO courses (code, title, credit_hours, description, department_id, semester_id) VALUES (?,?,?,?,?,?)',
            [trim($body['code']), trim($body['title']), (int)($body['credit_hours'] ?? 3),
             trim($body['description'] ?? ''), $body['department_id'] ?? null, $body['semester_id'] ?? null]
        );
        Logger::log('api.course.create', "Course #{$id} via API");
        Response::ok(['id' => (int)$id], 'Course created.', 201);
    }

    if ($method === 'PUT' || $method === 'PATCH') {
        api_roles('admin');
        $body = api_body();
        $id = (int)($body['id'] ?? $_GET['id'] ?? 0);
        if (!$id) Response::error('Course id required.', 422);
        $v = new Validator($body);
        $v->required('code')->required('title');
        if (!$v->passes()) Response::error('Validation failed.', 422, $v->errors());
        DB::run('UPDATE courses SET code=?, title=?, credit_hours=?, description=?, department_id=?, semester_id=? WHERE id=?',
            [trim($body['code']), trim($body['title']), (int)($body['credit_hours'] ?? 3),
             trim($body['description'] ?? ''), $body['department_id'] ?? null, $body['semester_id'] ?? null, $id]);
        Logger::log('api.course.update', "Course #{$id} via API");
        Response::ok(['id' => $id], 'Course updated.');
    }

    if ($method === 'DELETE') {
        api_roles('admin');
        $id = (int)($_GET['id'] ?? api_body()['id'] ?? 0);
        if (!$id) Response::error('Course id required.', 422);
        if (DB::count('course_enrollments', 'course_id = ?', [$id]) > 0) {
            DB::run("UPDATE courses SET status='archived' WHERE id = ?", [$id]);
            Response::ok(['id' => $id], 'Course archived (has enrollments).');
        }
        DB::run('DELETE FROM courses WHERE id = ?', [$id]);
        Logger::log('api.course.delete', "Course #{$id} via API");
        Response::ok(['id' => $id], 'Course deleted.');
    }

    Response::error('Method not allowed.', 405);
} catch (Throwable $e) {
    Response::exception($e);
}
