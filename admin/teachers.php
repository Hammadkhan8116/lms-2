<?php
/** Admin — Teacher management: CRUD + course assignment. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('admin');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$action = $_POST['_action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::check();
    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $v = new Validator($_POST);
        $v->required('name')->required('email')->email('email')->required('employee_no');
        $email = strtolower(trim($_POST['email']));
        $userId = $id ? (int)(DB::one('SELECT user_id FROM teachers WHERE id=?', [$id])['user_id'] ?? 0) : 0;
        if (DB::one('SELECT id FROM users WHERE email=? AND id != ?', [$email, $userId])) {
            $v->errors['email'][] = 'Email already in use.';
        }
        if (DB::one('SELECT id FROM teachers WHERE employee_no=? AND id != ?', [trim($_POST['employee_no']), $id])) {
            $v->errors['employee_no'][] = 'Employee number already exists.';
        }
        if ($v->passes()) {
            try {
                DB::pdo()->beginTransaction();
                if ($id) {
                    DB::run('UPDATE users SET name=?, email=?, phone=? WHERE id=?',
                        [trim($_POST['name']), $email, trim($_POST['phone'] ?? ''), $userId]);
                    DB::run('UPDATE teachers SET employee_no=?, department_id=?, designation=?, qualification=? WHERE id=?',
                        [trim($_POST['employee_no']), $_POST['department_id'] ?: null, trim($_POST['designation'] ?? ''), trim($_POST['qualification'] ?? ''), $id]);
                    Logger::log('teacher.update', "Updated teacher #{$id}");
                    flash('success', 'Teacher updated.');
                } else {
                    $password = $_POST['password'] ?: 'Suit' . date('Y') . '!';
                    $newUser = DB::insert(
                        'INSERT INTO users (role_id, name, email, password, phone) VALUES (2,?,?,?,?)',
                        [trim($_POST['name']), $email, password_hash($password, PASSWORD_DEFAULT), trim($_POST['phone'] ?? '')]
                    );
                    DB::insert(
                        'INSERT INTO teachers (user_id, employee_no, department_id, designation, qualification, joining_date) VALUES (?,?,?,?,?,CURDATE())',
                        [$newUser, trim($_POST['employee_no']), $_POST['department_id'] ?: null, trim($_POST['designation'] ?? ''), trim($_POST['qualification'] ?? '')]
                    );
                    Logger::log('teacher.create', "Created teacher {$email}");
                    flash('success', "Teacher created. Initial password: {$password}");
                }
                DB::pdo()->commit();
            } catch (Throwable $e) {
                DB::pdo()->rollBack();
                flash('error', 'Operation failed: ' . $e->getMessage());
            }
        } else {
            flash('error', $v->firstError());
        }
    } elseif ($action === 'assign_course') {
        $teacherId = (int)$_POST['teacher_id'];
        $courseId = (int)$_POST['course_id'];
        $semesterId = (int)$_POST['semester_id'];
        if ($teacherId && $courseId) {
            try {
                DB::insert(
                    'INSERT INTO teacher_courses (teacher_id, course_id, semester_id) VALUES (?,?,?)
                     ON DUPLICATE KEY UPDATE semester_id = VALUES(semester_id)',
                    [$teacherId, $courseId, $semesterId ?: null]
                );
                Logger::log('teacher.assign', "Assigned course #{$courseId} to teacher #{$teacherId}");
                flash('success', 'Course assigned.');
            } catch (Throwable $e) {
                flash('error', 'Assignment failed.');
            }
        }
    } elseif ($action === 'unassign') {
        DB::run('DELETE FROM teacher_courses WHERE id = ?', [(int)$_POST['tc_id']]);
        Logger::log('teacher.unassign', 'Removed course assignment #' . (int)$_POST['tc_id']);
        flash('success', 'Course assignment removed.');
    } elseif ($action === 'toggle') {
        $row = DB::one('SELECT t.user_id, u.status FROM teachers t JOIN users u ON u.id=t.user_id WHERE t.id=?', [(int)$_POST['id']]);
        if ($row) {
            $new = $row['status'] === 'active' ? 'inactive' : 'active';
            DB::run('UPDATE users SET status=? WHERE id=?', [$new, $row['user_id']]);
            flash('success', "Teacher account {$new}.");
        }
    }
    redirect(url('admin/teachers.php'));
}

$q = trim((string)($_GET['q'] ?? ''));
$where = '1=1'; $params = [];
if ($q !== '') { $where .= ' AND (u.name LIKE ? OR u.email LIKE ? OR t.employee_no LIKE ?)'; $params = ["%$q%","%$q%","%$q%"]; }
$total = DB::count("teachers t JOIN users u ON u.id=t.user_id", $where, $params);
[$limit, $offset, $page, $pages] = paginate($total);
$teachers = DB::all(
    "SELECT t.*, u.name, u.email, u.status AS account_status, d.name AS dept,
        (SELECT COUNT(*) FROM teacher_courses tc WHERE tc.teacher_id = t.id) AS course_count
     FROM teachers t JOIN users u ON u.id=t.user_id LEFT JOIN departments d ON d.id=t.department_id
     WHERE $where ORDER BY t.employee_no LIMIT $limit OFFSET $offset", $params);

$departments = DB::all('SELECT id, name FROM departments ORDER BY name');
$courses = DB::all("SELECT id, code, title FROM courses WHERE status='active' ORDER BY code");
$semesters = DB::all('SELECT id, name FROM semesters ORDER BY start_date DESC');

$viewId = q_int('view');
$viewCourses = $viewId ? DB::all(
    'SELECT tc.id AS tc_id, c.code, c.title, s.name AS semester FROM teacher_courses tc
     JOIN courses c ON c.id = tc.course_id LEFT JOIN semesters s ON s.id = tc.semester_id
     WHERE tc.teacher_id = ?', [$viewId]) : [];

$edit = isset($_GET['edit']) ? DB::one(
    'SELECT t.*, u.name, u.email, u.phone FROM teachers t JOIN users u ON u.id=t.user_id WHERE t.id=?', [q_int('edit')]) : null;

dash_header('Teacher Management', 'teachers');
?>
<div class="toolbar">
    <form method="GET" class="flex" style="flex-wrap:wrap">
        <input class="input" type="search" name="q" value="<?= e($q) ?>" placeholder="Search name, email, employee no...">
        <button class="btn btn-ghost btn-sm" type="submit">Search</button>
    </form>
    <button class="btn btn-primary" data-modal-open="#teacherModal"><?= $edit ? 'Edit Teacher' : '+ Add Teacher' ?></button>
</div>

<div class="glass-card">
    <div class="table-wrap"><table class="data-table">
        <thead><tr><th>Emp. No</th><th>Name</th><th>Department</th><th>Designation</th><th>Courses</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($teachers as $t): ?>
            <tr>
                <td><strong><?= e($t['employee_no']) ?></strong></td>
                <td><?= e($t['name']) ?><br><small class="muted"><?= e($t['email']) ?></small></td>
                <td><?= e($t['dept'] ?? '—') ?></td>
                <td><?= e($t['designation'] ?? '—') ?></td>
                <td><a href="?view=<?= $t['id'] ?>"><?= (int)$t['course_count'] ?> course(s)</a></td>
                <td><span class="pill <?= $t['account_status']==='active'?'pill-green':'pill-red' ?>"><?= e($t['account_status']) ?></span></td>
                <td class="flex" style="gap:6px">
                    <a class="btn btn-ghost btn-sm" href="?edit=<?= $t['id'] ?>">Edit</a>
                    <form method="POST" data-confirm="Toggle this teacher's account?">
                        <?= CSRF::field() ?><input type="hidden" name="_action" value="toggle">
                        <input type="hidden" name="id" value="<?= $t['id'] ?>">
                        <button class="btn btn-sm <?= $t['account_status']==='active'?'btn-danger':'btn-success' ?>" type="submit">
                            <?= $t['account_status']==='active' ? 'Deactivate' : 'Activate' ?></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$teachers): ?><tr><td colspan="7"><div class="empty-state">No teachers found.</div></td></tr><?php endif; ?>
        </tbody>
    </table></div>
    <?= pagination_links($page, $pages, ['q'=>$q]) ?>
</div>

<?php if ($viewId): ?>
<div class="glass-card mt-3">
    <div class="flex-between mb-2"><h3 class="section-title" style="margin:0">Assigned Courses</h3>
        <a class="btn btn-ghost btn-sm" href="<?= url('admin/teachers.php') ?>">Close</a></div>
    <form method="POST" class="toolbar" style="margin-bottom:14px">
        <?= CSRF::field() ?><input type="hidden" name="_action" value="assign_course">
        <input type="hidden" name="teacher_id" value="<?= $viewId ?>">
        <select class="select" name="course_id" required><option value="">Select course…</option>
            <?php foreach ($courses as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['code'] . ' — ' . $c['title']) ?></option><?php endforeach; ?></select>
        <select class="select" name="semester_id"><option value="0">Any semester</option>
            <?php foreach ($semesters as $s): ?><option value="<?= $s['id'] ?>"><?= e($s['name']) ?></option><?php endforeach; ?></select>
        <button class="btn btn-primary btn-sm" type="submit">Assign</button>
    </form>
    <div class="table-wrap"><table class="data-table">
        <thead><tr><th>Code</th><th>Course</th><th>Semester</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($viewCourses as $vc): ?>
        <tr><td><?= e($vc['code']) ?></td><td><?= e($vc['title']) ?></td><td><?= e($vc['semester'] ?? '—') ?></td>
            <td><form method="POST" data-confirm="Remove this assignment?"><?= CSRF::field() ?>
                <input type="hidden" name="_action" value="unassign"><input type="hidden" name="tc_id" value="<?= $vc['tc_id'] ?>">
                <button class="btn btn-danger btn-sm" type="submit">Remove</button></form></td></tr>
        <?php endforeach; ?>
        <?php if (!$viewCourses): ?><tr><td colspan="4"><div class="empty-state">No courses assigned.</div></td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div>
<?php endif; ?>

<div class="modal-overlay <?= $edit ? 'open' : '' ?>" id="teacherModal">
    <div class="modal glass-card">
        <div class="modal-head"><h3><?= $edit ? 'Edit Teacher' : 'Add Teacher' ?></h3>
            <a href="<?= url('admin/teachers.php') ?>" class="icon-btn" data-modal-close>&times;</a></div>
        <form method="POST" action="">
            <?= CSRF::field() ?>
            <input type="hidden" name="_action" value="save">
            <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
            <div class="form-grid">
                <div class="field"><label>Full Name</label><input class="input" name="name" required value="<?= e($edit['name'] ?? '') ?>"></div>
                <div class="field"><label>Email</label><input class="input" type="email" name="email" required value="<?= e($edit['email'] ?? '') ?>"></div>
                <div class="field"><label>Employee No</label><input class="input" name="employee_no" required placeholder="SUIT-EMP-0002" value="<?= e($edit['employee_no'] ?? '') ?>"></div>
                <div class="field"><label>Phone</label><input class="input" name="phone" value="<?= e($edit['phone'] ?? '') ?>"></div>
                <div class="field"><label>Department</label><select class="select" name="department_id">
                    <option value="">—</option><?php foreach ($departments as $d): ?>
                    <option value="<?= $d['id'] ?>" <?= ($edit['department_id'] ?? 0)==$d['id']?'selected':'' ?>><?= e($d['name']) ?></option><?php endforeach; ?></select></div>
                <div class="field"><label>Designation</label><input class="input" name="designation" placeholder="Assistant Professor" value="<?= e($edit['designation'] ?? '') ?>"></div>
                <div class="field"><label>Qualification</label><input class="input" name="qualification" placeholder="PhD Computer Science" value="<?= e($edit['qualification'] ?? '') ?>"></div>
                <?php if (!$edit): ?>
                <div class="field"><label>Initial Password <small class="muted">(blank = auto)</small></label><input class="input" name="password"></div>
                <?php endif; ?>
            </div>
            <button class="btn btn-primary" type="submit"><?= $edit ? 'Save Changes' : 'Create Teacher' ?></button>
            <a class="btn btn-ghost" href="<?= url('admin/teachers.php') ?>">Cancel</a>
        </form>
    </div>
</div>
<?php dash_footer(); ?>
