<?php
/** /api/teachers — admin: GET list / GET ?id= / POST create / PUT update / DELETE deactivate */
require_once __DIR__ . '/_bootstrap.php';
api_csrf();
api_roles('admin');

try {
    $method = $_SERVER['REQUEST_METHOD'];
    if ($method === 'GET') {
        Response::ok(DB::all(
            'SELECT t.id, t.employee_no, t.designation, u.name, u.email FROM teachers t
             JOIN users u ON u.id=t.user_id ORDER BY u.name'));
    }
    if ($method === 'POST') {
        $body = api_body();
        $v = new Validator($body);
        $v->required('name')->required('email')->email('email')->required('employee_no');
        if (!$v->passes()) Response::error('Validation failed.', 422, $v->errors());
        $email = strtolower(trim($body['email']));
        if (DB::one('SELECT id FROM users WHERE email = ?', [$email])) Response::error('Email already in use.', 409);
        DB::pdo()->beginTransaction();
        try {
            $userId = DB::insert(
                'INSERT INTO users (role_id, name, email, password, phone) VALUES (2,?,?,?,?)',
                [trim($body['name']), $email, password_hash($body['password'] ?? 'Suit' . date('Y') . '!', PASSWORD_DEFAULT), trim($body['phone'] ?? '')]
            );
            $id = DB::insert(
                'INSERT INTO teachers (user_id, employee_no, department_id, designation, qualification) VALUES (?,?,?,?,?)',
                [$userId, trim($body['employee_no']), $body['department_id'] ?? null, trim($body['designation'] ?? ''), trim($body['qualification'] ?? '')]
            );
            DB::pdo()->commit();
        } catch (Throwable $e) { DB::pdo()->rollBack(); throw $e; }
        Logger::log('api.teacher.create', "Teacher #{$id} via API");
        Response::ok(['id' => (int)$id], 'Teacher created.', 201);
    }
    if ($method === 'PUT' || $method === 'PATCH') {
        $body = api_body();
        $id = (int)($body['id'] ?? 0);
        $row = DB::one('SELECT user_id FROM teachers WHERE id = ?', [$id]);
        if (!$row) Response::error('Not found.', 404);
        DB::run('UPDATE users SET name=?, phone=? WHERE id=?', [trim($body['name'] ?? ''), trim($body['phone'] ?? ''), $row['user_id']]);
        DB::run('UPDATE teachers SET designation=?, qualification=? WHERE id=?',
            [trim($body['designation'] ?? ''), trim($body['qualification'] ?? ''), $id]);
        Response::ok(['id' => $id], 'Teacher updated.');
    }
    if ($method === 'DELETE') {
        $id = (int)($_GET['id'] ?? api_body()['id'] ?? 0);
        $row = DB::one('SELECT user_id FROM teachers WHERE id = ?', [$id]);
        if (!$row) Response::error('Not found.', 404);
        DB::run("UPDATE users SET status='inactive' WHERE id = ?", [$row['user_id']]);
        Response::ok(['id' => $id], 'Teacher deactivated.');
    }
    Response::error('Method not allowed.', 405);
} catch (Throwable $e) {
    Response::exception($e);
}
