<?php
/**
 * /api/students — admin only
 *  GET  list (?q= search), GET ?id=N detail, POST create, PUT update, DELETE deactivate
 */
require_once __DIR__ . '/_bootstrap.php';
api_csrf();
api_roles('admin');

try {
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'GET') {
        $id = (int)($_GET['id'] ?? 0);
        if ($id) {
            $row = DB::one(
                'SELECT s.*, u.name, u.email, u.phone, u.status FROM students s JOIN users u ON u.id=s.user_id WHERE s.id = ?', [$id]);
            $row ? Response::ok($row) : Response::error('Not found.', 404);
        }
        $q = trim((string)($_GET['q'] ?? ''));
        if ($q !== '') {
            $rows = DB::all(
                "SELECT s.id, s.student_no, u.name, u.email FROM students s JOIN users u ON u.id=s.user_id
                 WHERE u.name LIKE ? OR u.email LIKE ? OR s.student_no LIKE ? ORDER BY u.name LIMIT 50",
                ["%$q%", "%$q%", "%$q%"]);
        } else {
            $rows = DB::all('SELECT s.id, s.student_no, u.name, u.email FROM students s JOIN users u ON u.id=s.user_id ORDER BY u.name LIMIT 50');
        }
        Response::ok($rows);
    }

    if ($method === 'POST') {
        $body = api_body();
        $v = new Validator($body);
        $v->required('name')->required('email')->email('email')->required('student_no');
        if (!$v->passes()) Response::error('Validation failed.', 422, $v->errors());
        $email = strtolower(trim($body['email']));
        if (DB::one('SELECT id FROM users WHERE email = ?', [$email])) Response::error('Email already in use.', 409);
        if (DB::one('SELECT id FROM students WHERE student_no = ?', [trim($body['student_no'])])) Response::error('Student ID already exists.', 409);

        DB::pdo()->beginTransaction();
        try {
            $userId = DB::insert(
                'INSERT INTO users (role_id, name, email, password, phone) VALUES (3,?,?,?,?)',
                [trim($body['name']), $email, password_hash($body['password'] ?? 'Suit' . date('Y') . '!', PASSWORD_DEFAULT), trim($body['phone'] ?? '')]
            );
            $sid = DB::insert(
                'INSERT INTO students (user_id, student_no, department_id, program_id, semester_id) VALUES (?,?,?,?,?)',
                [$userId, trim($body['student_no']), $body['department_id'] ?? null, $body['program_id'] ?? null, $body['semester_id'] ?? null]
            );
            DB::pdo()->commit();
        } catch (Throwable $e) {
            DB::pdo()->rollBack();
            throw $e;
        }
        Logger::log('api.student.create', "Student #{$sid} via API");
        Response::ok(['id' => (int)$sid], 'Student created.', 201);
    }

    if ($method === 'PUT' || $method === 'PATCH') {
        $body = api_body();
        $id = (int)($body['id'] ?? 0);
        if (!$id) Response::error('Student id required.', 422);
        $row = DB::one('SELECT user_id FROM students WHERE id = ?', [$id]);
        if (!$row) Response::error('Not found.', 404);
        DB::run('UPDATE users SET name=?, phone=? WHERE id=?',
            [trim($body['name'] ?? ''), trim($body['phone'] ?? ''), $row['user_id']]);
        DB::run('UPDATE students SET student_no=?, department_id=?, program_id=?, semester_id=? WHERE id=?',
            [trim($body['student_no'] ?? ''), $body['department_id'] ?? null, $body['program_id'] ?? null, $body['semester_id'] ?? null, $id]);
        Logger::log('api.student.update', "Student #{$id} via API");
        Response::ok(['id' => $id], 'Student updated.');
    }

    if ($method === 'DELETE') {
        $id = (int)($_GET['id'] ?? api_body()['id'] ?? 0);
        $row = DB::one('SELECT user_id FROM students WHERE id = ?', [$id]);
        if (!$row) Response::error('Not found.', 404);
        DB::run("UPDATE users SET status='inactive' WHERE id = ?", [$row['user_id']]);
        Logger::log('api.student.deactivate', "Student #{$id} deactivated via API");
        Response::ok(['id' => $id], 'Student deactivated.');
    }

    Response::error('Method not allowed.', 405);
} catch (Throwable $e) {
    Response::exception($e);
}
