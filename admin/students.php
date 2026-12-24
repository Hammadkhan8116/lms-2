<?php
/** Admin — Student management: list, search, add, edit, deactivate. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('admin');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$action = $_POST['_action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::check();
    if ($action === 'save') {
        $id = (int)($_POST['id'] ?? 0);
        $v = new Validator($_POST);
        $v->required('name', 'Name')->max('name', 120)
          ->required('email', 'Email')->email('email')
          ->required('student_no', 'Student ID')->required('department_id')->int('department_id')
          ->int('semester_id')->int('program_id');
        $email = strtolower(trim($_POST['email']));
        $dup = DB::one('SELECT id FROM users WHERE email = ? AND id != ?', [$email, $id ? (int)DB::one('SELECT user_id FROM students WHERE id=?', [$id])['user_id'] : 0]);
        if ($dup) $v->errors['email'][] = 'Email is already in use.';
        $dupNo = DB::one('SELECT id FROM students WHERE student_no = ? AND id != ?', [trim($_POST['student_no']), $id]);
        if ($dupNo) $v->errors['student_no'][] = 'Student ID already exists.';

        if ($v->passes()) {
            try {
                DB::pdo()->beginTransaction();
                if ($id) {
                    $row = DB::one('SELECT user_id FROM students WHERE id = ?', [$id]);
                    DB::run('UPDATE users SET name=?, email=?, phone=? WHERE id=?',
                        [trim($_POST['name']), $email, trim($_POST['phone'] ?? ''), $row['user_id']]);
                    DB::run('UPDATE students SET student_no=?, department_id=?, program_id=?, semester_id=? WHERE id=?',
                        [trim($_POST['student_no']), $_POST['department_id'] ?: null, $_POST['program_id'] ?: null, $_POST['semester_id'] ?: null, $id]);
                    Logger::log('student.update', "Updated student #{$id}");
                    flash('success', 'Student updated.');
                } else {
                    $password = $_POST['password'] ?: 'Suit' . date('Y') . '!';
                    $userId = DB::insert(
                        'INSERT INTO users (role_id, name, email, password, phone) VALUES (3,?,?,?,?)',
                        [trim($_POST['name']), $email, password_hash($password, PASSWORD_DEFAULT), trim($_POST['phone'] ?? '')]
                    );
                    DB::insert(
                        'INSERT INTO students (user_id, student_no, department_id, program_id, semester_id, admission_date) VALUES (?,?,?,?,?,CURDATE())',
                        [$userId, trim($_POST['student_no']), $_POST['department_id'] ?: null, $_POST['program_id'] ?: null, $_POST['semester_id'] ?: null]
                    );
                    Logger::log('student.create', "Created student {$email}");
                    flash('success', "Student created. Initial password: {$password}");
                }
                DB::pdo()->commit();
            } catch (Throwable $e) {
                DB::pdo()->rollBack();
                flash('error', 'Operation failed: ' . $e->getMessage());
            }
        } else {
            flash('error', $v->firstError());
        }
    } elseif ($action === 'toggle') {
        $id = (int)$_POST['id'];
        $row = DB::one('SELECT s.user_id, u.status FROM students s JOIN users u ON u.id = s.user_id WHERE s.id = ?', [$id]);
        if ($row) {
            $new = $row['status'] === 'active' ? 'inactive' : 'active';
            DB::run('UPDATE users SET status = ? WHERE id = ?', [$new, $row['user_id']]);
            Logger::log('student.toggle', "Student #{$id} set to {$new}");
            flash('success', "Student account {$new}.");
        }
    }
    redirect(url('admin/students.php'));
}

// Filters & pagination
$q = trim((string)($_GET['q'] ?? ''));
$deptId = q_int('department_id');
$semId = q_int('semester_id');
$where = '1=1'; $params = [];
if ($q !== '') { $where .= ' AND (u.name LIKE ? OR u.email LIKE ? OR s.student_no LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; $params[] = "%$q%"; }
if ($deptId) { $where .= ' AND s.department_id = ?'; $params[] = $deptId; }
if ($semId) { $where .= ' AND s.semester_id = ?'; $params[] = $semId; }

$total = DB::count("students s JOIN users u ON u.id = s.user_id", $where, $params);
[$limit, $offset, $page, $pages] = paginate($total);
$students = DB::all(
    "SELECT s.*, u.name, u.email, u.status AS account_status, d.name AS dept, p.name AS program, sem.name AS semester
     FROM students s
     JOIN users u ON u.id = s.user_id
     LEFT JOIN departments d ON d.id = s.department_id
     LEFT JOIN programs p ON p.id = s.program_id
     LEFT JOIN semesters sem ON sem.id = s.semester_id
     WHERE $where ORDER BY s.student_no LIMIT $limit OFFSET $offset",
    $params
);
$departments = DB::all('SELECT id, name FROM departments ORDER BY name');
$semesters = DB::all('SELECT id, name FROM semesters ORDER BY start_date DESC');
$programs = DB::all('SELECT id, name FROM programs ORDER BY name');
$edit = isset($_GET['edit']) ? DB::one(
    'SELECT s.*, u.name, u.email, u.phone FROM students s JOIN users u ON u.id = s.user_id WHERE s.id = ?',
    [q_int('edit')]
) : null;

dash_header('Student Management', 'students');
?>
<div class="toolbar">
    <form method="GET" class="flex" style="flex-wrap:wrap">
        <input class="input" type="search" name="q" value="<?= e($q) ?>" placeholder="Search name, email, ID...">
        <select class="select" name="department_id"><option value="0">All Departments</option>
            <?php foreach ($departments as $d): ?><option value="<?= $d['id'] ?>" <?= $deptId===$d['id']?'selected':'' ?>><?= e($d['name']) ?></option><?php endforeach; ?></select>
        <select class="select" name="semester_id"><option value="0">All Semesters</option>
            <?php foreach ($semesters as $s): ?><option value="<?= $s['id'] ?>" <?= $semId===$s['id']?'selected':'' ?>><?= e($s['name']) ?></option><?php endforeach; ?></select>
        <button class="btn btn-ghost btn-sm" type="submit">Filter</button>
    </form>
    <button class="btn btn-primary" data-modal-open="#studentModal"><?= $edit ? 'Edit Student' : '+ Add Student' ?></button>
</div>

<div class="glass-card">
    <div class="table-wrap"><table class="data-table">
        <thead><tr><th>Student ID</th><th>Name</th><th>Email</th><th>Department</th><th>Program</th><th>Semester</th><th>Status</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($students as $s): ?>
            <tr>
                <td><strong><?= e($s['student_no']) ?></strong></td>
                <td><?= e($s['name']) ?></td>
                <td class="muted"><?= e($s['email']) ?></td>
                <td><?= e($s['dept'] ?? '—') ?></td>
                <td><?= e($s['program'] ?? '—') ?></td>
                <td><?= e($s['semester'] ?? '—') ?></td>
                <td><span class="pill <?= $s['account_status']==='active'?'pill-green':'pill-red' ?>"><?= e($s['account_status']) ?></span></td>
                <td class="flex" style="gap:6px">
                    <a class="btn btn-ghost btn-sm" href="?edit=<?= $s['id'] ?>">Edit</a>
                    <form method="POST" data-confirm="Toggle this student's account status?">
                        <?= CSRF::field() ?>
                        <input type="hidden" name="_action" value="toggle">
                        <input type="hidden" name="id" value="<?= $s['id'] ?>">
                        <button class="btn btn-sm <?= $s['account_status']==='active'?'btn-danger':'btn-success' ?>" type="submit">
                            <?= $s['account_status']==='active' ? 'Deactivate' : 'Activate' ?></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$students): ?><tr><td colspan="8"><div class="empty-state">No students found.</div></td></tr><?php endif; ?>
        </tbody>
    </table></div>
    <?= pagination_links($page, $pages, ['q'=>$q,'department_id'=>$deptId,'semester_id'=>$semId]) ?>
</div>

<div class="modal-overlay <?= $edit ? 'open' : '' ?>" id="studentModal">
    <div class="modal glass-card">
        <div class="modal-head"><h3><?= $edit ? 'Edit Student' : 'Add Student' ?></h3>
            <a href="<?= url('admin/students.php') ?>" class="icon-btn" data-modal-close>&times;</a></div>
        <form method="POST" action="">
            <?= CSRF::field() ?>
            <input type="hidden" name="_action" value="save">
            <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
            <div class="form-grid">
                <div class="field"><label>Full Name</label><input class="input" name="name" required maxlength="120" value="<?= e($edit['name'] ?? '') ?>"></div>
                <div class="field"><label>Email</label><input class="input" type="email" name="email" required value="<?= e($edit['email'] ?? '') ?>"></div>
                <div class="field"><label>Student ID</label><input class="input" name="student_no" required placeholder="SUIT-2025-0002" value="<?= e($edit['student_no'] ?? '') ?>"></div>
                <div class="field"><label>Phone</label><input class="input" name="phone" value="<?= e($edit['phone'] ?? '') ?>"></div>
                <div class="field"><label>Department</label><select class="select" name="department_id">
                    <option value="">—</option><?php foreach ($departments as $d): ?>
                    <option value="<?= $d['id'] ?>" <?= ($edit['department_id'] ?? 0)==$d['id']?'selected':'' ?>><?= e($d['name']) ?></option><?php endforeach; ?></select></div>
                <div class="field"><label>Program</label><select class="select" name="program_id">
                    <option value="">—</option><?php foreach ($programs as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= ($edit['program_id'] ?? 0)==$p['id']?'selected':'' ?>><?= e($p['name']) ?></option><?php endforeach; ?></select></div>
                <div class="field"><label>Semester</label><select class="select" name="semester_id">
                    <option value="">—</option><?php foreach ($semesters as $s): ?>
                    <option value="<?= $s['id'] ?>" <?= ($edit['semester_id'] ?? 0)==$s['id']?'selected':'' ?>><?= e($s['name']) ?></option><?php endforeach; ?></select></div>
                <?php if (!$edit): ?>
                <div class="field"><label>Initial Password <small class="muted">(blank = auto)</small></label><input class="input" type="text" name="password" placeholder="Leave blank to auto-generate"></div>
                <?php endif; ?>
            </div>
            <button class="btn btn-primary" type="submit"><?= $edit ? 'Save Changes' : 'Create Student' ?></button>
            <a class="btn btn-ghost" href="<?= url('admin/students.php') ?>">Cancel</a>
        </form>
    </div>
</div>
<?php dash_footer(); ?>
