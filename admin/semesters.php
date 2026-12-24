<?php
/** Admin — Semester & academic session management. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('admin');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::check();
    $action = $_POST['_action'] ?? '';
    try {
        if ($action === 'save_session') {
            $id = (int)($_POST['id'] ?? 0);
            $v = new Validator($_POST);
            $v->required('name')->date('start_date')->date('end_date');
            if ($v->passes()) {
                if (!empty($_POST['is_active'])) {
                    DB::run('UPDATE academic_sessions SET is_active = 0');
                }
                if ($id) {
                    DB::run('UPDATE academic_sessions SET name=?, start_date=?, end_date=?, is_active=? WHERE id=?',
                        [trim($_POST['name']), $_POST['start_date'], $_POST['end_date'], !empty($_POST['is_active']) ? 1 : 0, $id]);
                } else {
                    DB::insert('INSERT INTO academic_sessions (name, start_date, end_date, is_active) VALUES (?,?,?,?)',
                        [trim($_POST['name']), $_POST['start_date'], $_POST['end_date'], !empty($_POST['is_active']) ? 1 : 0]);
                }
                flash('success', 'Academic session saved.');
            } else {
                flash('error', $v->firstError());
            }
        } elseif ($action === 'save_semester') {
            $id = (int)($_POST['id'] ?? 0);
            $v = new Validator($_POST);
            $v->required('name')->required('academic_session_id')->int('academic_session_id')
              ->int('semester_number')->date('start_date')->date('end_date');
            if ($v->passes()) {
                if (!empty($_POST['is_active'])) {
                    DB::run('UPDATE semesters SET is_active = 0');
                }
                $data = [(int)$_POST['academic_session_id'], trim($_POST['name']), (int)$_POST['semester_number'],
                         $_POST['start_date'], $_POST['end_date'], !empty($_POST['is_active']) ? 1 : 0];
                if ($id) {
                    DB::run('UPDATE semesters SET academic_session_id=?, name=?, semester_number=?, start_date=?, end_date=?, is_active=? WHERE id=?', [...$data, $id]);
                } else {
                    DB::insert('INSERT INTO semesters (academic_session_id, name, semester_number, start_date, end_date, is_active) VALUES (?,?,?,?,?,?)', $data);
                }
                flash('success', 'Semester saved.');
            } else {
                flash('error', $v->firstError());
            }
        } elseif ($action === 'delete_semester') {
            DB::run('DELETE FROM semesters WHERE id = ?', [(int)$_POST['id']]);
            flash('success', 'Semester deleted.');
        }
    } catch (Throwable $e) {
        flash('error', 'Operation failed: ' . $e->getMessage());
    }
    redirect(url('admin/semesters.php'));
}

$sessions = DB::all('SELECT * FROM academic_sessions ORDER BY start_date DESC');
$semesters = DB::all(
    'SELECT sem.*, s.name AS session,
        (SELECT COUNT(*) FROM students st WHERE st.semester_id = sem.id) AS students
     FROM semesters sem JOIN academic_sessions s ON s.id = sem.academic_session_id
     ORDER BY sem.start_date DESC');

dash_header('Semester Management', 'semesters');
?>
<div class="grid grid-2">
    <div class="glass-card">
        <div class="flex-between mb-2"><h3 class="section-title" style="margin:0">Academic Sessions</h3>
            <button class="btn btn-primary btn-sm" data-modal-open="#sessionModal">+ Add</button></div>
        <div class="table-wrap"><table class="data-table">
            <thead><tr><th>Name</th><th>Duration</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($sessions as $s): ?>
            <tr><td><strong><?= e($s['name']) ?></strong></td>
                <td class="muted"><?= fmt_date($s['start_date']) ?> — <?= fmt_date($s['end_date']) ?></td>
                <td><?= $s['is_active'] ? '<span class="pill pill-green">active</span>' : '<span class="pill pill-grey">inactive</span>' ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>

    <div class="glass-card">
        <div class="flex-between mb-2"><h3 class="section-title" style="margin:0">Semesters</h3>
            <button class="btn btn-primary btn-sm" data-modal-open="#semesterModal">+ Add</button></div>
        <div class="table-wrap"><table class="data-table">
            <thead><tr><th>Name</th><th>Session</th><th>Duration</th><th>Students</th><th>Status</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($semesters as $sem): ?>
            <tr>
                <td><strong><?= e($sem['name']) ?></strong></td>
                <td class="muted"><?= e($sem['session']) ?></td>
                <td class="muted"><?= fmt_date($sem['start_date']) ?> — <?= fmt_date($sem['end_date']) ?></td>
                <td><?= (int)$sem['students'] ?></td>
                <td><?= $sem['is_active'] ? '<span class="pill pill-green">active</span>' : '<span class="pill pill-grey">inactive</span>' ?></td>
                <td><form method="POST" data-confirm="Delete this semester?"><?= CSRF::field() ?>
                    <input type="hidden" name="_action" value="delete_semester"><input type="hidden" name="id" value="<?= $sem['id'] ?>">
                    <button class="btn btn-danger btn-sm" type="submit">Delete</button></form></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>

<div class="modal-overlay" id="sessionModal">
    <div class="modal glass-card">
        <div class="modal-head"><h3>Add Academic Session</h3><button class="icon-btn" data-modal-close>&times;</button></div>
        <form method="POST">
            <?= CSRF::field() ?><input type="hidden" name="_action" value="save_session">
            <div class="field"><label>Session Name</label><input class="input" name="name" required placeholder="2027-2029"></div>
            <div class="form-grid">
                <div class="field"><label>Start Date</label><input class="input" type="date" name="start_date" required></div>
                <div class="field"><label>End Date</label><input class="input" type="date" name="end_date" required></div>
            </div>
            <label class="flex" style="gap:8px"><input type="checkbox" name="is_active" value="1"> Set as active session</label>
            <button class="btn btn-primary mt-2" type="submit">Save</button>
        </form>
    </div>
</div>

<div class="modal-overlay" id="semesterModal">
    <div class="modal glass-card">
        <div class="modal-head"><h3>Add Semester</h3><button class="icon-btn" data-modal-close>&times;</button></div>
        <form method="POST">
            <?= CSRF::field() ?><input type="hidden" name="_action" value="save_semester">
            <div class="field"><label>Session</label><select class="select" name="academic_session_id" required>
                <?php foreach ($sessions as $s): ?><option value="<?= $s['id'] ?>"><?= e($s['name']) ?></option><?php endforeach; ?></select></div>
            <div class="form-grid">
                <div class="field"><label>Name</label><input class="input" name="name" required placeholder="Fall 2026"></div>
                <div class="field"><label>Semester Number</label><input class="input" type="number" name="semester_number" min="1" max="12" value="1"></div>
                <div class="field"><label>Start Date</label><input class="input" type="date" name="start_date" required></div>
                <div class="field"><label>End Date</label><input class="input" type="date" name="end_date" required></div>
            </div>
            <label class="flex" style="gap:8px"><input type="checkbox" name="is_active" value="1"> Set as active semester</label>
            <button class="btn btn-primary mt-2" type="submit">Save</button>
        </form>
    </div>
</div>
<?php dash_footer(); ?>
