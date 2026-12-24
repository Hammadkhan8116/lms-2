<?php
/** Teacher — single course workspace: students, materials, assignments, attendance, announcements. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('teacher');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$teacher = Auth::profile();
$tid = (int)$teacher['id'];
$courseId = q_int('id');

// Authorization: teacher must be assigned to this course.
$course = DB::one(
    'SELECT c.*, s.name AS semester FROM courses c LEFT JOIN semesters s ON s.id=c.semester_id
     WHERE c.id = ? AND c.id IN (SELECT course_id FROM teacher_courses WHERE teacher_id = ?)',
    [$courseId, $tid]);
if (!$course) { http_response_code(403); exit('You are not assigned to this course.'); }

$tab = $_GET['tab'] ?? 'students';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::check();
    $action = $_POST['_action'] ?? '';
    try {
        if ($action === 'upload_material') {
            $v = new Validator($_POST);
            $v->required('title');
            if ($v->passes()) {
                $file = FileUploader::store('file', 'materials');
                DB::insert(
                    'INSERT INTO course_materials (course_id, teacher_id, title, description, file_path, file_name, file_type, file_size, uploaded_by)
                     VALUES (?,?,?,?,?,?,?,?,?)',
                    [$courseId, $tid, trim($_POST['title']), trim($_POST['description'] ?? ''), $file['path'], $file['name'], $file['type'], $file['size'], Auth::id()]
                );
                Notifier::toCourseStudents($courseId, 'New material: ' . trim($_POST['title']),
                    'A new file was uploaded to ' . $course['code'] . '.', 'material', url('student/course.php?id=' . $courseId));
                Logger::log('material.upload', "Uploaded material to course #{$courseId}");
                flash('success', 'Material uploaded and students notified.');
            }
        } elseif ($action === 'delete_material') {
            $m = DB::one('SELECT file_path FROM course_materials WHERE id = ? AND course_id = ?', [(int)$_POST['id'], $courseId]);
            if ($m) { FileUploader::delete($m['file_path']); DB::run('DELETE FROM course_materials WHERE id = ?', [(int)$_POST['id']]); flash('success', 'Material deleted.'); }
        } elseif ($action === 'create_assignment') {
            $v = new Validator($_POST);
            $v->required('title')->required('due_date')->numeric('max_marks');
            if ($v->passes()) {
                $attach = null;
                if (!empty($_FILES['file']['name'])) {
                    $f = FileUploader::store('file', 'documents');
                    $attach = $f['path'];
                }
                DB::insert(
                    'INSERT INTO assignments (course_id, teacher_id, title, instructions, max_marks, due_date, attachment_path) VALUES (?,?,?,?,?,?,?)',
                    [$courseId, $tid, trim($_POST['title']), trim($_POST['instructions'] ?? ''), (float)$_POST['max_marks'], $_POST['due_date'], $attach]
                );
                Notifier::toCourseStudents($courseId, 'New assignment: ' . trim($_POST['title']),
                    'Due ' . fmt_datetime($_POST['due_date']), 'assignment', url('student/assignments.php'));
                flash('success', 'Assignment created and students notified.');
            } else { flash('error', $v->firstError()); }
        } elseif ($action === 'announce') {
            $v = new Validator($_POST);
            $v->required('title')->required('body');
            if ($v->passes()) {
                DB::insert('INSERT INTO course_announcements (course_id, teacher_id, title, body) VALUES (?,?,?,?)',
                    [$courseId, $tid, trim($_POST['title']), trim($_POST['body'])]);
                Notifier::toCourseStudents($courseId, trim($_POST['title']), 'Course announcement in ' . $course['code'] . '.', 'announcement');
                flash('success', 'Announcement posted.');
            }
        }
    } catch (Throwable $e) {
        flash('error', 'Operation failed: ' . $e->getMessage());
    }
    redirect(url('teacher/course.php?id=' . $courseId . '&tab=' . $tab));
}

$students = DB::all(
    "SELECT st.id, st.student_no, u.name, u.email, sem.name AS semester, e.enrolled_at
     FROM course_enrollments e JOIN students st ON st.id=e.student_id JOIN users u ON u.id=st.user_id
     LEFT JOIN semesters sem ON sem.id = e.semester_id
     WHERE e.course_id = ? AND e.status = 'enrolled' ORDER BY u.name", [$courseId]);
$materials = DB::all('SELECT * FROM course_materials WHERE course_id = ? ORDER BY created_at DESC', [$courseId]);
$assignments = DB::all(
    "SELECT a.*, (SELECT COUNT(*) FROM assignment_submissions s WHERE s.assignment_id=a.id) AS subs,
        (SELECT COUNT(*) FROM assignment_submissions s WHERE s.assignment_id=a.id AND s.status='evaluated') AS evaluated
     FROM assignments a WHERE a.course_id = ? ORDER BY a.due_date DESC", [$courseId]);
$announcements = DB::all('SELECT * FROM course_announcements WHERE course_id = ? ORDER BY created_at DESC', [$courseId]);
$timetable = DB::all(
    'SELECT t.*, cl.name AS room_name, cl.code AS room_code FROM timetable t
     LEFT JOIN classrooms cl ON cl.id=t.classroom_id
     WHERE t.course_id = ? ORDER BY t.day_of_week, t.start_time', [$courseId]);
$days = [1=>'Monday',2=>'Tuesday',3=>'Wednesday',4=>'Thursday',5=>'Friday',6=>'Saturday',7=>'Sunday'];

dash_header($course['code'] . ' — ' . $course['title'], 'courses');
?>
<p class="muted mb-2"><a href="<?= url('teacher/dashboard.php') ?>">← Dashboard</a> · <?= e($course['semester'] ?? '') ?> · <?= (int)$course['credit_hours'] ?> credit hours</p>

<div class="toolbar">
    <div class="flex" style="flex-wrap:wrap">
        <?php foreach (['students'=>'Students','materials'=>'Materials','assignments'=>'Assignments','announcements'=>'Announcements','timetable'=>'Timetable'] as $slug=>$label): ?>
        <a class="btn btn-sm <?= $tab===$slug?'btn-primary':'btn-ghost' ?>" href="?id=<?= $courseId ?>&tab=<?= $slug ?>"><?= $label ?></a>
        <?php endforeach; ?>
    </div>
</div>

<?php if ($tab === 'students'): ?>
<div class="glass-card">
    <h3 class="section-title">Enrolled Students (<?= count($students) ?>)</h3>
    <div class="table-wrap"><table class="data-table">
        <thead><tr><th>Student ID</th><th>Name</th><th>Email</th><th>Semester</th><th>Enrolled</th></tr></thead>
        <tbody>
        <?php foreach ($students as $s): ?>
        <tr><td><strong><?= e($s['student_no']) ?></strong></td><td><?= e($s['name']) ?></td>
            <td class="muted"><?= e($s['email']) ?></td><td><?= e($s['semester'] ?? '—') ?></td>
            <td class="muted"><?= fmt_date($s['enrolled_at']) ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$students): ?><tr><td colspan="5"><div class="empty-state">No students enrolled.</div></td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div>

<?php elseif ($tab === 'materials'): ?>
<div class="grid grid-2">
    <div class="glass-card">
        <h3 class="section-title">Upload Material</h3>
        <form method="POST" enctype="multipart/form-data">
            <?= CSRF::field() ?><input type="hidden" name="_action" value="upload_material">
            <div class="field"><label>Title</label><input class="input" name="title" required></div>
            <div class="field"><label>Description</label><textarea class="textarea" name="description"></textarea></div>
            <div class="field">
                <label>File (PDF / PPT / DOCX / ZIP — max <?= (int)(MAX_UPLOAD_BYTES/1048576) ?> MB)</label>
                <div class="dropzone"><input type="file" name="file" hidden required>
                    <p><strong>Choose or drop a file</strong><br><small class="muted">Lecture notes, slides, handouts…</small></p>
                </div>
            </div>
            <button class="btn btn-primary" type="submit">Upload &amp; Notify Students</button>
        </form>
    </div>
    <div class="glass-card">
        <h3 class="section-title">Course Materials</h3>
        <?php foreach ($materials as $m): ?>
        <div class="list-item">
            <div class="li-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg></div>
            <div class="li-body">
                <strong><?= e($m['title']) ?></strong>
                <small><?= e($m['file_name']) ?> · <?= format_bytes((int)$m['file_size']) ?> · <?= time_ago($m['created_at']) ?></small>
            </div>
            <a class="btn btn-ghost btn-sm" href="<?= url('download.php?type=material&id=' . $m['id']) ?>">Download</a>
            <form method="POST" data-confirm="Delete this material?"><?= CSRF::field() ?>
                <input type="hidden" name="_action" value="delete_material"><input type="hidden" name="id" value="<?= $m['id'] ?>">
                <input type="hidden" name="tab" value="materials">
                <button class="btn btn-danger btn-sm" type="submit">Delete</button></form>
        </div>
        <?php endforeach; ?>
        <?php if (!$materials): ?><div class="empty-state">No materials uploaded.</div><?php endif; ?>
    </div>
</div>

<?php elseif ($tab === 'assignments'): ?>
<div class="grid grid-2">
    <div class="glass-card">
        <h3 class="section-title">Create Assignment</h3>
        <form method="POST" enctype="multipart/form-data">
            <?= CSRF::field() ?><input type="hidden" name="_action" value="create_assignment">
            <div class="field"><label>Title</label><input class="input" name="title" required></div>
            <div class="field"><label>Instructions</label><textarea class="textarea" name="instructions"></textarea></div>
            <div class="form-grid">
                <div class="field"><label>Max Marks</label><input class="input" type="number" name="max_marks" value="10" min="1" step="0.5"></div>
                <div class="field"><label>Due Date</label><input class="input" type="datetime-local" name="due_date" required></div>
            </div>
            <div class="field"><label>Attachment (optional)</label>
                <div class="dropzone"><input type="file" name="file" hidden>
                    <p><strong>Choose or drop a file</strong></p></div></div>
            <button class="btn btn-primary" type="submit">Create &amp; Notify Students</button>
        </form>
    </div>
    <div class="glass-card">
        <h3 class="section-title">Assignments</h3>
        <?php foreach ($assignments as $a): ?>
        <div class="list-item">
            <div class="li-body">
                <strong><?= e($a['title']) ?></strong>
                <small>Due <?= fmt_datetime($a['due_date']) ?> · max <?= e($a['max_marks']) ?> marks</small>
            </div>
            <span class="pill pill-blue"><?= (int)$a['subs'] ?> submitted</span>
            <span class="pill <?= $a['evaluated'] >= $a['subs'] && $a['subs'] > 0 ? 'pill-green' : 'pill-amber' ?>"><?= (int)$a['evaluated'] ?>/<?= (int)$a['subs'] ?> evaluated</span>
            <a class="btn btn-ghost btn-sm" href="<?= url('teacher/submissions.php?assignment_id=' . $a['id']) ?>">Evaluate</a>
        </div>
        <?php endforeach; ?>
        <?php if (!$assignments): ?><div class="empty-state">No assignments created.</div><?php endif; ?>
    </div>
</div>

<?php elseif ($tab === 'announcements'): ?>
<div class="grid grid-2">
    <div class="glass-card">
        <h3 class="section-title">Post Course Announcement</h3>
        <form method="POST">
            <?= CSRF::field() ?><input type="hidden" name="_action" value="announce">
            <div class="field"><label>Title</label><input class="input" name="title" required></div>
            <div class="field"><label>Message</label><textarea class="textarea" name="body" required></textarea></div>
            <button class="btn btn-primary" type="submit">Post &amp; Notify</button>
        </form>
    </div>
    <div class="glass-card">
        <h3 class="section-title">Course Announcements</h3>
        <?php foreach ($announcements as $a): ?>
        <div class="list-item">
            <div class="li-body"><strong><?= e($a['title']) ?></strong>
                <small><?= e(mb_strimwidth($a['body'], 0, 120, '…')) ?> · <?= time_ago($a['created_at']) ?></small></div>
        </div>
        <?php endforeach; ?>
        <?php if (!$announcements): ?><div class="empty-state">No announcements.</div><?php endif; ?>
    </div>
</div>

<?php else: ?>
<div class="glass-card">
    <h3 class="section-title">Class Timetable</h3>
    <div class="table-wrap"><table class="data-table">
        <thead><tr><th>Day</th><th>Time</th><th>Room</th></tr></thead>
        <tbody>
        <?php foreach ($timetable as $t): ?>
        <tr><td><?= e($days[$t['day_of_week']] ?? $t['day_of_week']) ?></td>
            <td><?= e(substr($t['start_time'],0,5) . ' – ' . substr($t['end_time'],0,5)) ?></td>
            <td><?= e(($t['room_name'] ?? '') . ($t['room_code'] ? ' (' . $t['room_code'] . ')' : '')) ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$timetable): ?><tr><td colspan="3"><div class="empty-state">No timetable entries for this course.</div></td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div>
<?php endif; ?>
<?php dash_footer(); ?>
