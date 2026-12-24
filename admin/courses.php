<?php
/** Admin — Course management: CRUD, teacher assignment, student enrollment. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('admin');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::check();
    $action = $_POST['_action'] ?? '';
    try {
        if ($action === 'save') {
            $id = (int)($_POST['id'] ?? 0);
            $v = new Validator($_POST);
            $v->required('code')->required('title')->int('credit_hours');
            if ($v->passes()) {
                $data = [trim($_POST['code']), trim($_POST['title']), (int)$_POST['credit_hours'],
                         trim($_POST['description'] ?? ''), $_POST['department_id'] ?: null, $_POST['semester_id'] ?: null];
                if ($id) {
                    DB::run('UPDATE courses SET code=?, title=?, credit_hours=?, description=?, department_id=?, semester_id=? WHERE id=?',
                        [...$data, $id]);
                    flash('success', 'Course updated.');
                } else {
                    DB::insert('INSERT INTO courses (code, title, credit_hours, description, department_id, semester_id) VALUES (?,?,?,?,?,?)', $data);
                    flash('success', 'Course created.');
                }
                Logger::log('course.save', 'Saved course ' . trim($_POST['code']));
            } else {
                flash('error', $v->firstError());
            }
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            $enrolled = DB::count('course_enrollments', 'course_id = ?', [$id]);
            if ($enrolled > 0) {
                DB::run("UPDATE courses SET status='archived' WHERE id = ?", [$id]);
                flash('info', 'Course has enrollments — archived instead of deleted.');
            } else {
                DB::run('DELETE FROM courses WHERE id = ?', [$id]);
                flash('success', 'Course deleted.');
            }
        } elseif ($action === 'assign_teacher') {
            DB::insert(
                'INSERT INTO teacher_courses (teacher_id, course_id, semester_id) VALUES (?,?,?)
                 ON DUPLICATE KEY UPDATE semester_id = VALUES(semester_id)',
                [(int)$_POST['teacher_id'], (int)$_POST['course_id'], (int)$_POST['semester_id'] ?: null]
            );
            Notifier::toUsers([(int)DB::one('SELECT user_id FROM teachers WHERE id=?', [(int)$_POST['teacher_id']])['user_id']],
                'New course assigned', 'A course has been assigned to you.', 'course');
            flash('success', 'Teacher assigned.');
        } elseif ($action === 'enroll') {
            $courseId = (int)$_POST['course_id'];
            $studentId = (int)$_POST['student_id'];
            DB::insert(
                "INSERT INTO course_enrollments (course_id, student_id, semester_id) VALUES (?,?, (SELECT semester_id FROM courses WHERE id=?))
                 ON DUPLICATE KEY UPDATE status='enrolled'",
                [$courseId, $studentId, $courseId]
            );
            Notifier::toUsers([(int)DB::one('SELECT user_id FROM students WHERE id=?', [$studentId])['user_id']],
                'Enrolled in new course', 'You were enrolled in a course. Check My Courses.', 'course');
            flash('success', 'Student enrolled.');
        } elseif ($action === 'drop') {
            DB::run("UPDATE course_enrollments SET status='dropped' WHERE id = ?", [(int)$_POST['enroll_id']]);
            flash('success', 'Enrollment dropped.');
        }
    } catch (Throwable $e) {
        flash('error', 'Operation failed: ' . $e->getMessage());
    }
    redirect(url('admin/courses.php' . (isset($_POST['course_id']) && ($action==='enroll'||$action==='assign_teacher'||$action==='drop') ? '?view=' . (int)$_POST['course_id'] : '')));
}

$q = trim((string)($_GET['q'] ?? ''));
$where = '1=1'; $params = [];
if ($q !== '') { $where .= ' AND (c.code LIKE ? OR c.title LIKE ?)'; $params = ["%$q%","%$q%"]; }
$total = DB::count("courses c", $where, $params);
[$limit, $offset, $page, $pages] = paginate($total);
$courses = DB::all(
    "SELECT c.*, d.name AS dept, s.name AS semester,
        (SELECT COUNT(*) FROM course_enrollments e WHERE e.course_id=c.id AND e.status='enrolled') AS enrolled,
        (SELECT GROUP_CONCAT(CONCAT(t2.name,' (',tc.course_id,')') SEPARATOR ', ') FROM teacher_courses tc JOIN teachers t ON t.id=tc.teacher_id JOIN users t2 ON t2.id=t.user_id WHERE tc.course_id=c.id) AS teachers
     FROM courses c LEFT JOIN departments d ON d.id=c.department_id LEFT JOIN semesters s ON s.id=c.semester_id
     WHERE $where ORDER BY c.code LIMIT $limit OFFSET $offset", $params);

$departments = DB::all('SELECT id, name FROM departments ORDER BY name');
$semesters = DB::all('SELECT id, name FROM semesters ORDER BY start_date DESC');
$teachers = DB::all('SELECT t.id, t.employee_no, u.name FROM teachers t JOIN users u ON u.id=t.user_id ORDER BY u.name');

$viewId = q_int('view');
$view = $viewId ? DB::one('SELECT * FROM courses WHERE id=?', [$viewId]) : null;
$enrollments = $view ? DB::all(
    "SELECT e.id AS enroll_id, e.status, s.student_no, u.name, sem.name AS semester
     FROM course_enrollments e JOIN students s ON s.id=e.student_id JOIN users u ON u.id=s.user_id
     LEFT JOIN semesters sem ON sem.id=e.semester_id WHERE e.course_id=? ORDER BY u.name", [$viewId]) : [];
$availableStudents = $view ? DB::all(
    "SELECT s.id, s.student_no, u.name FROM students s JOIN users u ON u.id=s.user_id
     WHERE u.status='active' AND s.id NOT IN (SELECT student_id FROM course_enrollments WHERE course_id=? AND status='enrolled')
     ORDER BY u.name LIMIT 200", [$viewId]) : [];

$edit = isset($_GET['edit']) ? DB::one('SELECT * FROM courses WHERE id=?', [q_int('edit')]) : null;

dash_header('Course Management', 'courses');
?>
<div class="toolbar">
    <form method="GET" class="flex" style="flex-wrap:wrap">
        <input class="input" type="search" name="q" value="<?= e($q) ?>" placeholder="Search code or title...">
        <button class="btn btn-ghost btn-sm" type="submit">Search</button>
    </form>
    <button class="btn btn-primary" data-modal-open="#courseModal"><?= $edit ? 'Edit Course' : '+ Add Course' ?></button>
</div>

<div class="glass-card">
    <div class="table-wrap"><table class="data-table">
        <thead><tr><th>Code</th><th>Title</th><th>Dept</th><th>Semester</th><th>Cr. Hrs</th><th>Enrolled</th><th>Teachers</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($courses as $c): ?>
        <tr>
            <td><strong><?= e($c['code']) ?></strong></td>
            <td><a href="?view=<?= $c['id'] ?>"><?= e($c['title']) ?></a><br><small class="muted"><?= e($c['status']) ?></small></td>
            <td class="muted"><?= e($c['dept'] ?? '—') ?></td>
            <td><?= e($c['semester'] ?? '—') ?></td>
            <td><?= (int)$c['credit_hours'] ?></td>
            <td><?= (int)$c['enrolled'] ?></td>
            <td class="muted"><?= e($c['teachers'] ?? '—') ?></td>
            <td class="flex" style="gap:6px">
                <a class="btn btn-ghost btn-sm" href="?edit=<?= $c['id'] ?>">Edit</a>
                <form method="POST" data-confirm="Delete/archive this course?"><?= CSRF::field() ?>
                    <input type="hidden" name="_action" value="delete"><input type="hidden" name="id" value="<?= $c['id'] ?>">
                    <button class="btn btn-danger btn-sm" type="submit">Delete</button></form>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$courses): ?><tr><td colspan="8"><div class="empty-state">No courses found.</div></td></tr><?php endif; ?>
        </tbody>
    </table></div>
    <?= pagination_links($page, $pages, ['q'=>$q]) ?>
</div>

<?php if ($view): ?>
<div class="grid grid-2 mt-3">
    <div class="glass-card">
        <div class="flex-between mb-2"><h3 class="section-title" style="margin:0">Enrolled Students — <?= e($view['code']) ?></h3>
            <a class="btn btn-ghost btn-sm" href="<?= url('admin/courses.php') ?>">Close</a></div>
        <form method="POST" class="toolbar" style="margin-bottom:12px">
            <?= CSRF::field() ?><input type="hidden" name="_action" value="enroll"><input type="hidden" name="course_id" value="<?= $viewId ?>">
            <select class="select" name="student_id" required><option value="">Enroll student…</option>
                <?php foreach ($availableStudents as $s): ?><option value="<?= $s['id'] ?>"><?= e($s['name'] . ' (' . $s['student_no'] . ')') ?></option><?php endforeach; ?></select>
            <button class="btn btn-primary btn-sm" type="submit">Enroll</button>
        </form>
        <div class="table-wrap"><table class="data-table">
            <thead><tr><th>ID</th><th>Name</th><th>Semester</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($enrollments as $en): ?>
            <tr><td><?= e($en['student_no']) ?></td><td><?= e($en['name']) ?></td><td><?= e($en['semester'] ?? '—') ?></td>
                <td><span class="pill <?= $en['status']==='enrolled'?'pill-green':'pill-grey' ?>"><?= e($en['status']) ?></span></td>
                <td><?php if ($en['status']==='enrolled'): ?>
                    <form method="POST" data-confirm="Drop this enrollment?"><?= CSRF::field() ?>
                        <input type="hidden" name="_action" value="drop"><input type="hidden" name="course_id" value="<?= $viewId ?>">
                        <input type="hidden" name="enroll_id" value="<?= $en['enroll_id'] ?>">
                        <button class="btn btn-danger btn-sm" type="submit">Drop</button></form>
                <?php endif; ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
    <div class="glass-card">
        <h3 class="section-title">Assign Teacher</h3>
        <form method="POST">
            <?= CSRF::field() ?><input type="hidden" name="_action" value="assign_teacher"><input type="hidden" name="course_id" value="<?= $viewId ?>">
            <div class="field"><label>Teacher</label><select class="select" name="teacher_id" required>
                <option value="">Select…</option><?php foreach ($teachers as $t): ?>
                <option value="<?= $t['id'] ?>"><?= e($t['name'] . ' (' . $t['employee_no'] . ')') ?></option><?php endforeach; ?></select></div>
            <div class="field"><label>Semester</label><select class="select" name="semester_id"><option value="0">Any</option>
                <?php foreach ($semesters as $s): ?><option value="<?= $s['id'] ?>"><?= e($s['name']) ?></option><?php endforeach; ?></select></div>
            <button class="btn btn-primary" type="submit">Assign</button>
        </form>
    </div>
</div>
<?php endif; ?>

<div class="modal-overlay <?= $edit ? 'open' : '' ?>" id="courseModal">
    <div class="modal glass-card">
        <div class="modal-head"><h3><?= $edit ? 'Edit Course' : 'Add Course' ?></h3>
            <a href="<?= url('admin/courses.php') ?>" class="icon-btn" data-modal-close>&times;</a></div>
        <form method="POST">
            <?= CSRF::field() ?><input type="hidden" name="_action" value="save">
            <input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
            <div class="form-grid">
                <div class="field"><label>Course Code</label><input class="input" name="code" required placeholder="CS-301" value="<?= e($edit['code'] ?? '') ?>"></div>
                <div class="field"><label>Credit Hours</label><input class="input" type="number" name="credit_hours" min="1" max="6" value="<?= (int)($edit['credit_hours'] ?? 3) ?>"></div>
            </div>
            <div class="field"><label>Title</label><input class="input" name="title" required value="<?= e($edit['title'] ?? '') ?>"></div>
            <div class="form-grid">
                <div class="field"><label>Department</label><select class="select" name="department_id">
                    <option value="">—</option><?php foreach ($departments as $d): ?>
                    <option value="<?= $d['id'] ?>" <?= ($edit['department_id'] ?? 0)==$d['id']?'selected':'' ?>><?= e($d['name']) ?></option><?php endforeach; ?></select></div>
                <div class="field"><label>Semester</label><select class="select" name="semester_id">
                    <option value="">—</option><?php foreach ($semesters as $s): ?>
                    <option value="<?= $s['id'] ?>" <?= ($edit['semester_id'] ?? 0)==$s['id']?'selected':'' ?>><?= e($s['name']) ?></option><?php endforeach; ?></select></div>
            </div>
            <div class="field"><label>Description</label><textarea class="textarea" name="description"><?= e($edit['description'] ?? '') ?></textarea></div>
            <button class="btn btn-primary" type="submit">Save</button>
        </form>
    </div>
</div>
<?php dash_footer(); ?>
