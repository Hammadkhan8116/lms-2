<?php
/** Admin — Examination & result management: create exams, schedules, publish results. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('admin');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::check();
    $action = $_POST['_action'] ?? '';
    try {
        if ($action === 'save_exam') {
            $id = (int)($_POST['id'] ?? 0);
            $v = new Validator($_POST);
            $v->required('name')->in('type', ['quiz','midterm','final','other'])->date('start_date')->date('end_date');
            if ($v->passes()) {
                $data = [$_POST['semester_id'] ?: null, trim($_POST['name']), $_POST['type'], $_POST['start_date'], $_POST['end_date']];
                if ($id) {
                    DB::run('UPDATE examinations SET semester_id=?, name=?, type=?, start_date=?, end_date=? WHERE id=?', [...$data, $id]);
                } else {
                    DB::insert('INSERT INTO examinations (semester_id, name, type, start_date, end_date) VALUES (?,?,?,?,?)', $data);
                }
                Logger::log('exam.save', 'Saved exam ' . trim($_POST['name']));
                flash('success', 'Examination saved.');
            } else { flash('error', $v->firstError()); }
        } elseif ($action === 'set_status') {
            DB::run('UPDATE examinations SET status = ? WHERE id = ?', [$_POST['status'], (int)$_POST['id']]);
            flash('success', 'Examination status updated.');
        } elseif ($action === 'add_schedule') {
            $v = new Validator($_POST);
            $v->required('examination_id')->int('examination_id')->required('course_id')->int('course_id')->date('exam_date');
            if ($v->passes()) {
                DB::insert('INSERT INTO exam_schedules (examination_id, course_id, exam_date, start_time, end_time, room) VALUES (?,?,?,?,?,?)',
                    [(int)$_POST['examination_id'], (int)$_POST['course_id'], $_POST['exam_date'], $_POST['start_time'] ?: '09:00:00', $_POST['end_time'] ?: '12:00:00', trim($_POST['room'] ?? '')]);
                flash('success', 'Schedule entry added.');
            }
        } elseif ($action === 'publish') {
            $examId = (int)$_POST['id'];
            DB::pdo()->beginTransaction();
            DB::run("UPDATE exam_results SET status='published' WHERE examination_id=?", [$examId]);
            DB::run('UPDATE examinations SET results_published = 1 WHERE id = ?', [$examId]);
            DB::pdo()->commit();
            Notifier::toRole('student', 'Results published',
                'Results for an examination have been published. Check your Results section.', 'result', url('student/results.php'));
            Logger::log('results.publish', "Published results for exam #{$examId}");
            flash('success', 'Results published. Students have been notified.');
        }
    } catch (Throwable $e) {
        if (DB::pdo()->inTransaction()) DB::pdo()->rollBack();
        flash('error', 'Operation failed: ' . $e->getMessage());
    }
    redirect(url('admin/examinations.php' . ($action === 'add_schedule' ? '?view=' . (int)$_POST['examination_id'] : '')));
}

$exams = DB::all('SELECT e.*, s.name AS semester,
    (SELECT COUNT(*) FROM exam_schedules es WHERE es.examination_id=e.id) AS schedules,
    (SELECT COUNT(*) FROM exam_results r WHERE r.examination_id=e.id) AS result_rows
    FROM examinations e LEFT JOIN semesters s ON s.id=e.semester_id ORDER BY e.start_date DESC');
$semesters = DB::all('SELECT id, name FROM semesters ORDER BY start_date DESC');
$courses = DB::all("SELECT id, code, title FROM courses WHERE status='active' ORDER BY code");
$viewId = q_int('view');
$schedules = $viewId ? DB::all(
    'SELECT es.*, c.code, c.title FROM exam_schedules es JOIN courses c ON c.id=es.course_id
     WHERE es.examination_id=? ORDER BY es.exam_date, es.start_time', [$viewId]) : [];

dash_header('Examination Management', 'examinations');
?>
<div class="page-actions">
    <button class="btn btn-primary" data-modal-open="#examModal">+ Create Examination</button>
</div>

<div class="glass-card">
    <div class="table-wrap"><table class="data-table">
        <thead><tr><th>Examination</th><th>Type</th><th>Semester</th><th>Dates</th><th>Schedules</th><th>Status</th><th>Results</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($exams as $ex): ?>
        <tr>
            <td><strong><?= e($ex['name']) ?></strong></td>
            <td><span class="pill pill-blue"><?= e($ex['type']) ?></span></td>
            <td class="muted"><?= e($ex['semester'] ?? '—') ?></td>
            <td class="muted"><?= fmt_date($ex['start_date']) ?> — <?= fmt_date($ex['end_date']) ?></td>
            <td><a href="?view=<?= $ex['id'] ?>"><?= (int)$ex['schedules'] ?></a></td>
            <td><span class="pill <?= $ex['status']==='completed'?'pill-green':($ex['status']==='cancelled'?'pill-red':'pill-amber') ?>"><?= e($ex['status']) ?></span></td>
            <td>
                <?php if ((int)$ex['result_rows'] > 0 && !$ex['results_published']): ?>
                <form method="POST" style="display:inline"><?= CSRF::field() ?>
                    <input type="hidden" name="_action" value="publish"><input type="hidden" name="id" value="<?= $ex['id'] ?>">
                    <button class="btn btn-success btn-sm" type="submit">Publish (<?= (int)$ex['result_rows'] ?>)</button></form>
                <?php elseif ($ex['results_published']): ?>
                    <span class="pill pill-green">published</span>
                <?php else: ?><span class="muted">—</span><?php endif; ?>
            </td>
            <td class="flex" style="gap:6px">
                <a class="btn btn-ghost btn-sm" href="?view=<?= $ex['id'] ?>">Schedule</a>
                <form method="POST"><?= CSRF::field() ?>
                    <input type="hidden" name="_action" value="set_status"><input type="hidden" name="id" value="<?= $ex['id'] ?>">
                    <select class="select" style="min-width:130px;padding:6px 30px 6px 10px" name="status" onchange="this.form.submit()">
                        <?php foreach (['scheduled','ongoing','completed','cancelled'] as $st): ?>
                        <option value="<?= $st ?>" <?= $ex['status']===$st?'selected':'' ?>><?= $st ?></option><?php endforeach; ?>
                    </select></form>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$exams): ?><tr><td colspan="8"><div class="empty-state">No examinations created.</div></td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div>

<?php if ($viewId): ?>
<div class="glass-card mt-3">
    <div class="flex-between mb-2"><h3 class="section-title" style="margin:0">Exam Schedule</h3>
        <a class="btn btn-ghost btn-sm" href="<?= url('admin/examinations.php') ?>">Close</a></div>
    <form method="POST" class="toolbar" style="margin-bottom:12px">
        <?= CSRF::field() ?><input type="hidden" name="_action" value="add_schedule"><input type="hidden" name="examination_id" value="<?= $viewId ?>">
        <select class="select" name="course_id" required><option value="">Course…</option>
            <?php foreach ($courses as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['code']) ?></option><?php endforeach; ?></select>
        <input class="input" type="date" name="exam_date" required>
        <input class="input" type="time" name="start_time" value="09:00">
        <input class="input" type="time" name="end_time" value="12:00">
        <input class="input" type="text" name="room" placeholder="Room" style="min-width:120px">
        <button class="btn btn-primary btn-sm" type="submit">Add</button>
    </form>
    <div class="table-wrap"><table class="data-table">
        <thead><tr><th>Course</th><th>Date</th><th>Time</th><th>Room</th></tr></thead>
        <tbody>
        <?php foreach ($schedules as $sc): ?>
        <tr><td><?= e($sc['code'] . ' — ' . $sc['title']) ?></td><td><?= fmt_date($sc['exam_date']) ?></td>
            <td><?= e(substr($sc['start_time'],0,5) . ' – ' . substr($sc['end_time'],0,5)) ?></td><td><?= e($sc['room'] ?? '—') ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$schedules): ?><tr><td colspan="4"><div class="empty-state">No schedule entries.</div></td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div>
<?php endif; ?>

<div class="modal-overlay" id="examModal">
    <div class="modal glass-card">
        <div class="modal-head"><h3>Create Examination</h3><button class="icon-btn" data-modal-close>&times;</button></div>
        <form method="POST">
            <?= CSRF::field() ?><input type="hidden" name="_action" value="save_exam">
            <div class="field"><label>Name</label><input class="input" name="name" required placeholder="Fall 2025 Final Term"></div>
            <div class="form-grid">
                <div class="field"><label>Type</label><select class="select" name="type">
                    <option value="quiz">Quiz</option><option value="midterm">Midterm</option>
                    <option value="final" selected>Final</option><option value="other">Other</option></select></div>
                <div class="field"><label>Semester</label><select class="select" name="semester_id">
                    <option value="">—</option><?php foreach ($semesters as $s): ?>
                    <option value="<?= $s['id'] ?>"><?= e($s['name']) ?></option><?php endforeach; ?></select></div>
                <div class="field"><label>Start Date</label><input class="input" type="date" name="start_date" required></div>
                <div class="field"><label>End Date</label><input class="input" type="date" name="end_date" required></div>
            </div>
            <button class="btn btn-primary" type="submit">Save</button>
        </form>
    </div>
</div>
<?php dash_footer(); ?>
