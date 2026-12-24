<?php
/**
 * /api/assignments
 *  GET  ?course_id= — role-scoped list
 *  POST — create (teacher, own course)
 *  POST ?action=submit&id=N — submit (student, enrolled)
 *  GET  ?id=N&submissions=1 — submissions (teacher owner / admin)
 */
require_once __DIR__ . '/_bootstrap.php';
api_csrf();

try {
    $method = $_SERVER['REQUEST_METHOD'];
    $role = Auth::role();

    if ($method === 'GET') {
        $id = (int)($_GET['id'] ?? 0);
        if ($id && !empty($_GET['submissions'])) {
            api_roles('admin', 'teacher');
            if ($role === 'teacher') {
                $own = DB::count('assignments', 'id = ? AND teacher_id = ?', [$id, (int)Auth::profile()['id']]);
                if (!$own) Response::error('Forbidden.', 403);
            }
            Response::ok(DB::all(
                'SELECT s.*, st.student_no, u.name AS student FROM assignment_submissions s
                 JOIN students st ON st.id=s.student_id JOIN users u ON u.id=st.user_id
                 WHERE s.assignment_id = ? ORDER BY s.submitted_at DESC', [$id]));
        }
        if ($id) {
            $row = DB::one('SELECT a.*, c.code FROM assignments a JOIN courses c ON c.id=a.course_id WHERE a.id = ?', [$id]);
            $row ? Response::ok($row) : Response::error('Not found.', 404);
        }
        $courseId = (int)($_GET['course_id'] ?? 0);
        $params = []; $where = '1=1';
        if ($role === 'teacher') { $where .= ' AND a.teacher_id = ?'; $params[] = (int)Auth::profile()['id']; }
        if ($role === 'student') {
            $st = Auth::profile();
            $where .= ' AND a.course_id IN (SELECT course_id FROM course_enrollments WHERE student_id = ? AND status="enrolled")';
            $params[] = (int)$st['id'];
        }
        if ($courseId) { $where .= ' AND a.course_id = ?'; $params[] = $courseId; }
        Response::ok(DB::all("SELECT a.*, c.code, c.title AS course FROM assignments a JOIN courses c ON c.id=a.course_id WHERE $where ORDER BY a.due_date DESC LIMIT 100", $params));
    }

    if ($method === 'POST') {
        if (($_GET['action'] ?? '') === 'submit') {
            api_roles('student');
            $id = (int)($_GET['id'] ?? 0);
            $st = Auth::profile();
            $assignment = DB::one(
                "SELECT a.* FROM assignments a JOIN course_enrollments e ON e.course_id=a.course_id
                 WHERE a.id = ? AND e.student_id = ? AND e.status='enrolled'", [$id, (int)$st['id']]);
            if (!$assignment) Response::error('Assignment not found or not enrolled.', 404);
            if (empty($_FILES['file'])) Response::error('File is required (multipart/form-data, field "file").', 422);
            $file = FileUploader::store('file', 'assignments');
            $late = strtotime($assignment['due_date']) < time();
            DB::insert(
                "INSERT INTO assignment_submissions (assignment_id, student_id, file_path, file_name, status) VALUES (?,?,?,?,?)
                 ON DUPLICATE KEY UPDATE file_path=VALUES(file_path), file_name=VALUES(file_name),
                    submitted_at=CURRENT_TIMESTAMP, marks=NULL, feedback=NULL, evaluated_at=NULL,
                    status=IF(?,'late','submitted')",
                [$id, (int)$st['id'], $file['path'], $file['name'], $late ? 'late' : 'submitted', $late ? 1 : 0]
            );
            Logger::log('api.assignment.submit', "Submission for assignment #{$id}");
            Response::ok(null, $late ? 'Submitted (late).' : 'Submitted.');
        }

        // create
        api_roles('teacher');
        $body = api_body();
        $t = Auth::profile();
        $v = new Validator($body);
        $v->required('title')->required('due_date')->numeric('max_marks')->required('course_id')->int('course_id');
        if (!$v->passes()) Response::error('Validation failed.', 422, $v->errors());
        if (!DB::count('teacher_courses', 'teacher_id = ? AND course_id = ?', [(int)$t['id'], (int)$body['course_id']])) {
            Response::error('You are not assigned to this course.', 403);
        }
        $id = DB::insert(
            'INSERT INTO assignments (course_id, teacher_id, title, instructions, max_marks, due_date) VALUES (?,?,?,?,?,?)',
            [(int)$body['course_id'], (int)$t['id'], trim($body['title']), trim($body['instructions'] ?? ''), (float)($body['max_marks'] ?? 10), $body['due_date']]
        );
        Notifier::toCourseStudents((int)$body['course_id'], 'New assignment: ' . trim($body['title']), 'Due ' . fmt_datetime($body['due_date']), 'assignment');
        Logger::log('api.assignment.create', "Assignment #{$id} via API");
        Response::ok(['id' => (int)$id], 'Assignment created.', 201);
    }

    Response::error('Method not allowed.', 405);
} catch (Throwable $e) {
    Response::exception($e);
}
