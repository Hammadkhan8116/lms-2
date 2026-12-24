<?php
/** Teacher — upload examination marks for assigned courses (draft until admin publishes). */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('teacher');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$teacher = Auth::profile();
$tid = (int)$teacher['id'];

$exams = DB::all("SELECT id, name, type FROM examinations WHERE status != 'cancelled' ORDER BY start_date DESC");
$examId = q_int('exam_id') ?: (int)($exams[0]['id'] ?? 0);
$courses = DB::all(
    'SELECT c.id, c.code, c.title FROM teacher_courses tc JOIN courses c ON c.id=tc.course_id
     WHERE tc.teacher_id = ? AND c.status != "archived" ORDER BY c.code', [$tid]);
$courseId = q_int('course_id') ?: (int)($courses[0]['id'] ?? 0);

// Authorization: course must be assigned to this teacher
$owns = $courseId && DB::count('teacher_courses', 'teacher_id = ? AND course_id = ?', [$tid, $courseId]) > 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::check();
    $examId = (int)$_POST['exam_id'];
    $courseId = (int)$_POST['course_id'];
    $owns = DB::count('teacher_courses', 'teacher_id = ? AND course_id = ?', [$tid, $courseId]) > 0;
    $exam = DB::one('SELECT * FROM examinations WHERE id = ?', [$examId]);
    if ($owns && $exam) {
        try {
            DB::pdo()->beginTransaction();
            foreach (($_POST['marks'] ?? []) as $studentId => $marks) {
                if ($marks === '' || !is_numeric($marks)) continue;
                $marks = (float)$marks;
                $total = (float)($_POST['total'][$studentId] ?? 100) ?: 100;
                if ($marks < 0 || $marks > $total) continue;
                $pct = $marks / $total * 100;
                $g = grade_for($pct);
                DB::insert(
                    "INSERT INTO exam_results (examination_id, course_id, student_id, marks_obtained, total_marks, grade, grade_point, status)
                     VALUES (?,?,?,?,?,?,?,'draft')
                     ON DUPLICATE KEY UPDATE marks_obtained=VALUES(marks_obtained), total_marks=VALUES(total_marks),
                        grade=VALUES(grade), grade_point=VALUES(grade_point), status='draft'",
                    [$examId, $courseId, (int)$studentId, $marks, $total, $g['grade'], $g['grade_point']]
                );
            }
            DB::pdo()->commit();
            Logger::log('results.enter', "Marks entered for exam #{$examId}, course #{$courseId}");
            flash('success', 'Marks saved as draft. The admin will publish results.');
        } catch (Throwable $e) {
            DB::pdo()->rollBack();
            flash('error', 'Failed to save marks: ' . $e->getMessage());
        }
    } else {
        flash('error', 'You are not assigned to that course.');
    }
    redirect(url('teacher/results.php?exam_id=' . $examId . '&course_id=' . $courseId));
}

$students = ($owns && $examId) ? DB::all(
    "SELECT st.id, st.student_no, u.name, r.marks_obtained, r.total_marks, r.grade, r.status
     FROM course_enrollments e JOIN students st ON st.id=e.student_id JOIN users u ON u.id=st.user_id
     LEFT JOIN exam_results r ON r.examination_id = ? AND r.course_id = ? AND r.student_id = st.id
     WHERE e.course_id = ? AND e.status='enrolled' ORDER BY u.name", [$examId, $courseId, $courseId]) : [];

$published = $examId ? (bool)(DB::one('SELECT results_published FROM examinations WHERE id=?', [$examId])['results_published'] ?? false) : false;

dash_header('Examination Marks', 'results');
?>
<div class="toolbar">
    <form method="GET" class="flex" style="flex-wrap:wrap">
        <select class="select" name="exam_id" onchange="this.form.submit()">
            <?php foreach ($exams as $ex): ?>
            <option value="<?= $ex['id'] ?>" <?= $examId===(int)$ex['id']?'selected':'' ?>><?= e($ex['name'] . ' (' . $ex['type'] . ')') ?></option>
            <?php endforeach; ?>
        </select>
        <select class="select" name="course_id" onchange="this.form.submit()">
            <?php foreach ($courses as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $courseId===(int)$c['id']?'selected':'' ?>><?= e($c['code']) ?></option>
            <?php endforeach; ?>
        </select>
    </form>
    <?php if ($published): ?><span class="pill pill-green">Results published — read only</span><?php endif; ?>
</div>

<?php if (!$owns): ?>
<div class="glass-card"><div class="empty-state">Select one of your assigned courses.</div></div>
<?php else: ?>
<div class="glass-card">
    <form method="POST">
        <?= CSRF::field() ?>
        <input type="hidden" name="exam_id" value="<?= $examId ?>">
        <input type="hidden" name="course_id" value="<?= $courseId ?>">
        <div class="table-wrap"><table class="data-table">
            <thead><tr><th>Student</th><th>Marks Obtained</th><th>Total Marks</th><th>Grade</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($students as $s): ?>
            <tr>
                <td><strong><?= e($s['name']) ?></strong><br><small class="muted"><?= e($s['student_no']) ?></small></td>
                <td><input class="input" style="max-width:110px;padding:8px 10px" type="number" step="0.5" min="0"
                           name="marks[<?= $s['id'] ?>]" value="<?= e($s['marks_obtained']) ?>"
                           <?= $published ? 'disabled' : '' ?>></td>
                <td><input class="input" style="max-width:100px;padding:8px 10px" type="number" min="1"
                           name="total[<?= $s['id'] ?>]" value="<?= e($s['total_marks'] ?? 100) ?>"
                           <?= $published ? 'disabled' : '' ?>></td>
                <td><?= $s['grade'] ? '<span class="pill ' . ($s['grade']==='F'?'pill-red':'pill-green') . '">' . e($s['grade']) . '</span>' : '—' ?></td>
                <td><?= $s['status'] ? '<span class="pill ' . ($s['status']==='published'?'pill-green':'pill-amber') . '">' . e($s['status']) . '</span>' : '—' ?></td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
        <?php if (!$published): ?>
        <button class="btn btn-primary mt-2" type="submit">Save Marks (draft)</button>
        <?php endif; ?>
    </form>
</div>
<?php endif; ?>
<?php dash_footer(); ?>
