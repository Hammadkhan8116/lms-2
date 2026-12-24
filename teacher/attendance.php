<?php
/** Teacher — mark attendance for a class session, view history. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('teacher');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$teacher = Auth::profile();
$tid = (int)$teacher['id'];

$courses = DB::all(
    'SELECT c.id, c.code, c.title FROM teacher_courses tc JOIN courses c ON c.id=tc.course_id
     WHERE tc.teacher_id = ? AND c.status != "archived" ORDER BY c.code', [$tid]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::check();
    $action = $_POST['_action'] ?? '';
    try {
        if ($action === 'create_session') {
            $courseId = (int)$_POST['course_id'];
            $owned = DB::count('teacher_courses', 'teacher_id = ? AND course_id = ?', [$tid, $courseId]);
            if ($owned && strtotime($_POST['session_date'])) {
                DB::insert('INSERT INTO attendance_sessions (course_id, teacher_id, session_date, topic) VALUES (?,?,?,?)',
                    [$courseId, $tid, $_POST['session_date'], trim($_POST['topic'] ?? '')]);
                Logger::log('attendance.session', "Created attendance session for course #{$courseId}");
                flash('success', 'Attendance session created. Mark students below.');
            }
        } elseif ($action === 'mark') {
            $sessionId = (int)$_POST['session_id'];
            $sess = DB::one('SELECT * FROM attendance_sessions WHERE id = ? AND teacher_id = ?', [$sessionId, $tid]);
            if ($sess) {
                DB::pdo()->beginTransaction();
                foreach (($_POST['status'] ?? []) as $studentId => $status) {
                    if (!in_array($status, ['present','absent','leave','late'], true)) continue;
                    DB::insert(
                        'INSERT INTO attendance (session_id, student_id, status, remarks) VALUES (?,?,?,?)
                         ON DUPLICATE KEY UPDATE status = VALUES(status), remarks = VALUES(remarks)',
                        [$sessionId, (int)$studentId, $status, trim($_POST['remarks'][$studentId] ?? '')]
                    );
                }
                DB::pdo()->commit();
                Logger::log('attendance.mark', "Marked session #{$sessionId}");
                flash('success', 'Attendance saved.');
            }
        }
    } catch (Throwable $e) {
        if (DB::pdo()->inTransaction()) DB::pdo()->rollBack();
        flash('error', 'Operation failed: ' . $e->getMessage());
    }
    redirect(url('teacher/attendance.php' . (isset($sessionId) ? '?session=' . (int)$sessionId : '')));
}

$sessionId = q_int('session');
$session = $sessionId ? DB::one(
    'SELECT ase.*, c.code, c.title FROM attendance_sessions ase JOIN courses c ON c.id=ase.course_id
     WHERE ase.id = ? AND ase.teacher_id = ?', [$sessionId, $tid]) : null;
$sessionStudents = $session ? DB::all(
    "SELECT st.id, st.student_no, u.name, a.status, a.remarks
     FROM course_enrollments e JOIN students st ON st.id=e.student_id JOIN users u ON u.id=st.user_id
     LEFT JOIN attendance a ON a.session_id = ? AND a.student_id = st.id
     WHERE e.course_id = ? AND e.status='enrolled' ORDER BY u.name", [$sessionId, $session['course_id']]) : [];

$mySessions = DB::all(
    'SELECT ase.*, c.code, c.title,
        (SELECT COUNT(*) FROM attendance a WHERE a.session_id=ase.id AND a.status="present") AS present,
        (SELECT COUNT(*) FROM attendance a WHERE a.session_id=ase.id) AS marked
     FROM attendance_sessions ase JOIN courses c ON c.id=ase.course_id
     WHERE ase.teacher_id = ? ORDER BY ase.session_date DESC, ase.id DESC LIMIT 30', [$tid]);

dash_header('Attendance', 'attendance');
?>
<div class="grid grid-2">
    <div class="glass-card">
        <h3 class="section-title">New Attendance Session</h3>
        <form method="POST">
            <?= CSRF::field() ?><input type="hidden" name="_action" value="create_session">
            <div class="field"><label>Course</label><select class="select" name="course_id" required>
                <?php foreach ($courses as $c): ?><option value="<?= $c['id'] ?>"><?= e($c['code'] . ' — ' . $c['title']) ?></option><?php endforeach; ?></select></div>
            <div class="form-grid">
                <div class="field"><label>Date</label><input class="input" type="date" name="session_date" value="<?= date('Y-m-d') ?>" required></div>
                <div class="field"><label>Topic</label><input class="input" name="topic" placeholder="Lecture topic (optional)"></div>
            </div>
            <button class="btn btn-primary" type="submit">Create Session</button>
        </form>
        <small class="muted">Only your assigned courses are listed.</small>
    </div>

    <div class="glass-card">
        <h3 class="section-title">My Sessions</h3>
        <?php foreach ($mySessions as $s): ?>
        <div class="list-item">
            <div class="li-body">
                <strong><?= e($s['code']) ?> — <?= fmt_date($s['session_date']) ?></strong>
                <small><?= e($s['topic'] ?? '') ?> · <?= (int)$s['marked'] ?> marked · <?= (int)$s['present'] ?> present</small>
            </div>
            <a class="btn btn-ghost btn-sm" href="?session=<?= $s['id'] ?>"><?= $s['marked'] > 0 ? 'Edit' : 'Mark' ?></a>
        </div>
        <?php endforeach; ?>
        <?php if (!$mySessions): ?><div class="empty-state">No sessions created yet.</div><?php endif; ?>
    </div>
</div>

<?php if ($session): ?>
<div class="glass-card mt-3">
    <h3 class="section-title">Mark Attendance — <?= e($session['code']) ?> · <?= fmt_date($session['session_date']) ?></h3>
    <form method="POST">
        <?= CSRF::field() ?><input type="hidden" name="_action" value="mark">
        <input type="hidden" name="session_id" value="<?= $sessionId ?>">
        <div class="table-wrap"><table class="data-table">
            <thead><tr><th>Student</th><th>Present</th><th>Absent</th><th>Late</th><th>Leave</th><th>Remarks</th></tr></thead>
            <tbody>
            <?php foreach ($sessionStudents as $st): $cur = $st['status'] ?? 'present'; ?>
            <tr>
                <td><strong><?= e($st['name']) ?></strong><br><small class="muted"><?= e($st['student_no']) ?></small></td>
                <?php foreach (['present','absent','late','leave'] as $opt): ?>
                <td style="text-align:center"><input type="radio" name="status[<?= $st['id'] ?>]" value="<?= $opt ?>" <?= $cur===$opt?'checked':'' ?>></td>
                <?php endforeach; ?>
                <td><input class="input" style="padding:6px 10px" name="remarks[<?= $st['id'] ?>]" value="<?= e($st['remarks'] ?? '') ?>"></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <button class="btn btn-primary mt-2" type="submit">Save Attendance</button>
    </form>
</div>
<?php endif; ?>
<?php dash_footer(); ?>
