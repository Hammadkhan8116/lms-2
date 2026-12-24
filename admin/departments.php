<?php
/** Admin — Department & program management. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('admin');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::check();
    $action = $_POST['_action'] ?? '';
    try {
        if ($action === 'save_department') {
            $id = (int)($_POST['id'] ?? 0);
            $v = new Validator($_POST);
            $v->required('name')->required('code')->max('code', 20);
            if (!DB::one('SELECT id FROM departments WHERE code=? AND id!=?', [trim($_POST['code']), $id])) {
                if ($id) {
                    DB::run('UPDATE departments SET name=?, code=?, faculty_id=? WHERE id=?',
                        [trim($_POST['name']), trim($_POST['code']), $_POST['faculty_id'] ?: null, $id]);
                    flash('success', 'Department updated.');
                } else {
                    DB::insert('INSERT INTO departments (faculty_id, name, code) VALUES (?,?,?)',
                        [$_POST['faculty_id'] ?: null, trim($_POST['name']), trim($_POST['code'])]);
                    flash('success', 'Department created.');
                }
                Logger::log('department.save', 'Saved department ' . trim($_POST['code']));
            } else {
                flash('error', 'Department code already exists.');
            }
        } elseif ($action === 'delete_department') {
            $id = (int)$_POST['id'];
            $deps = DB::count('programs', 'department_id = ?', [$id]);
            if ($deps > 0) {
                flash('error', "Cannot delete: {$deps} program(s) belong to this department.");
            } else {
                DB::run('DELETE FROM departments WHERE id = ?', [$id]);
                Logger::log('department.delete', "Deleted department #{$id}");
                flash('success', 'Department deleted.');
            }
        } elseif ($action === 'save_program') {
            $id = (int)($_POST['id'] ?? 0);
            $v = new Validator($_POST);
            $v->required('name')->required('code')->required('department_id')->int('department_id')
              ->int('duration_semesters')->int('total_credit_hours');
            if ($v->passes()) {
                if ($id) {
                    DB::run('UPDATE programs SET name=?, code=?, degree_level=?, duration_semesters=?, total_credit_hours=? WHERE id=?',
                        [trim($_POST['name']), trim($_POST['code']), trim($_POST['degree_level'] ?? 'Undergraduate'), (int)$_POST['duration_semesters'], (int)$_POST['total_credit_hours'], $id]);
                } else {
                    DB::insert('INSERT INTO programs (department_id, name, code, degree_level, duration_semesters, total_credit_hours) VALUES (?,?,?,?,?,?)',
                        [(int)$_POST['department_id'], trim($_POST['name']), trim($_POST['code']), trim($_POST['degree_level'] ?? 'Undergraduate'), (int)$_POST['duration_semesters'], (int)$_POST['total_credit_hours']]);
                }
                Logger::log('program.save', 'Saved program ' . trim($_POST['code']));
                flash('success', 'Program saved.');
            } else {
                flash('error', $v->firstError());
            }
        } elseif ($action === 'delete_program') {
            DB::run('DELETE FROM programs WHERE id = ?', [(int)$_POST['id']]);
            flash('success', 'Program deleted.');
        }
    } catch (Throwable $e) {
        flash('error', 'Operation failed: ' . $e->getMessage());
    }
    redirect(url('admin/departments.php'));
}

$faculties = DB::all('SELECT * FROM faculties ORDER BY name');
$departments = DB::all(
    'SELECT d.*, f.name AS faculty,
        (SELECT COUNT(*) FROM programs p WHERE p.department_id = d.id) AS programs,
        (SELECT COUNT(*) FROM students s WHERE s.department_id = d.id) AS students
     FROM departments d LEFT JOIN faculties f ON f.id = d.faculty_id ORDER BY d.name');
$programs = DB::all(
    'SELECT p.*, d.name AS dept, (SELECT COUNT(*) FROM students s WHERE s.program_id = p.id) AS students
     FROM programs p JOIN departments d ON d.id = p.department_id ORDER BY p.department_id, p.code');

dash_header('Department Management', 'departments');
?>
<div class="grid grid-2">
    <div class="glass-card">
        <div class="flex-between mb-2"><h3 class="section-title" style="margin:0">Departments</h3>
            <button class="btn btn-primary btn-sm" data-modal-open="#deptModal">+ Add</button></div>
        <div class="table-wrap"><table class="data-table">
            <thead><tr><th>Code</th><th>Name</th><th>Faculty</th><th>Programs</th><th>Students</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($departments as $d): ?>
            <tr>
                <td><strong><?= e($d['code']) ?></strong></td><td><?= e($d['name']) ?></td>
                <td class="muted"><?= e($d['faculty'] ?? '—') ?></td>
                <td><?= (int)$d['programs'] ?></td><td><?= (int)$d['students'] ?></td>
                <td class="flex" style="gap:6px">
                    <a class="btn btn-ghost btn-sm" href="?edit_dept=<?= $d['id'] ?>">Edit</a>
                    <form method="POST" data-confirm="Delete this department?"><?= CSRF::field() ?>
                        <input type="hidden" name="_action" value="delete_department"><input type="hidden" name="id" value="<?= $d['id'] ?>">
                        <button class="btn btn-danger btn-sm" type="submit">Delete</button></form>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>

    <div class="glass-card">
        <div class="flex-between mb-2"><h3 class="section-title" style="margin:0">Programs</h3>
            <button class="btn btn-primary btn-sm" data-modal-open="#programModal">+ Add</button></div>
        <div class="table-wrap"><table class="data-table">
            <thead><tr><th>Code</th><th>Program</th><th>Department</th><th>Semesters</th><th>Credits</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($programs as $p): ?>
            <tr>
                <td><strong><?= e($p['code']) ?></strong></td><td><?= e($p['name']) ?></td>
                <td class="muted"><?= e($p['dept']) ?></td>
                <td><?= (int)$p['duration_semesters'] ?></td><td><?= (int)$p['total_credit_hours'] ?></td>
                <td><form method="POST" data-confirm="Delete this program?"><?= CSRF::field() ?>
                    <input type="hidden" name="_action" value="delete_program"><input type="hidden" name="id" value="<?= $p['id'] ?>">
                    <button class="btn btn-danger btn-sm" type="submit">Delete</button></form></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>

<?php $editDept = isset($_GET['edit_dept']) ? DB::one('SELECT * FROM departments WHERE id=?', [q_int('edit_dept')]) : null; ?>
<div class="modal-overlay <?= $editDept ? 'open' : '' ?>" id="deptModal">
    <div class="modal glass-card">
        <div class="modal-head"><h3><?= $editDept ? 'Edit Department' : 'Add Department' ?></h3>
            <a href="<?= url('admin/departments.php') ?>" class="icon-btn" data-modal-close>&times;</a></div>
        <form method="POST">
            <?= CSRF::field() ?><input type="hidden" name="_action" value="save_department">
            <input type="hidden" name="id" value="<?= (int)($editDept['id'] ?? 0) ?>">
            <div class="field"><label>Name</label><input class="input" name="name" required value="<?= e($editDept['name'] ?? '') ?>"></div>
            <div class="field"><label>Code</label><input class="input" name="code" required maxlength="20" value="<?= e($editDept['code'] ?? '') ?>"></div>
            <div class="field"><label>Faculty</label><select class="select" name="faculty_id">
                <option value="">—</option><?php foreach ($faculties as $f): ?>
                <option value="<?= $f['id'] ?>" <?= ($editDept['faculty_id'] ?? 0)==$f['id']?'selected':'' ?>><?= e($f['name']) ?></option><?php endforeach; ?></select></div>
            <button class="btn btn-primary" type="submit">Save</button>
        </form>
    </div>
</div>

<div class="modal-overlay" id="programModal">
    <div class="modal glass-card">
        <div class="modal-head"><h3>Add Program</h3><button class="icon-btn" data-modal-close>&times;</button></div>
        <form method="POST">
            <?= CSRF::field() ?><input type="hidden" name="_action" value="save_program">
            <div class="field"><label>Program Name</label><input class="input" name="name" required></div>
            <div class="form-grid">
                <div class="field"><label>Code</label><input class="input" name="code" required maxlength="30"></div>
                <div class="field"><label>Department</label><select class="select" name="department_id" required>
                    <?php foreach ($departments as $d): ?><option value="<?= $d['id'] ?>"><?= e($d['name']) ?></option><?php endforeach; ?></select></div>
                <div class="field"><label>Degree Level</label><input class="input" name="degree_level" value="Undergraduate"></div>
                <div class="field"><label>Duration (semesters)</label><input class="input" type="number" name="duration_semesters" value="8" min="1" max="16"></div>
                <div class="field"><label>Total Credit Hours</label><input class="input" type="number" name="total_credit_hours" value="136" min="1"></div>
            </div>
            <button class="btn btn-primary" type="submit">Save</button>
        </form>
    </div>
</div>
<?php dash_footer(); ?>
