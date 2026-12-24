<?php
/** Teacher — view & evaluate assignment submissions. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('teacher');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$teacher = Auth::profile();
$tid = (int)$teacher['id'];
$assignmentId = q_int('assignment_id');

$assignment = DB::one(
    'SELECT a.*, c.code, c.title AS course FROM assignments a JOIN courses c ON c.id=a.course_id
     WHERE a.id = ? AND a.teacher_id = ?', [$assignmentId, $tid]);
if (!$assignment) { http_response_code(404); exit('Assignment not found or not yours.'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::check();
    $subId = (int)$_POST['submission_id'];
    $marks = (float)$_POST['marks'];
    $feedback = trim($_POST['feedback'] ?? '');
    $ok = DB::one('SELECT s.id FROM assignment_submissions s WHERE s.id = ? AND s.assignment_id = ?', [$subId, $assignmentId]);
    if ($ok && $marks >= 0 && $marks <= (float)$assignment['max_marks']) {
        DB::pdo()->beginTransaction();
        DB::run("UPDATE assignment_submissions SET marks = ?, feedback = ?, status = 'evaluated', evaluated_at = NOW() WHERE id = ?",
            [$marks, $feedback, $subId]);
        if ($feedback !== '') {
            DB::insert('INSERT INTO assignment_feedback (submission_id, teacher_id, comments) VALUES (?,?,?)', [$subId, $tid, $feedback]);
        }
        DB::pdo()->commit();
        $owner = DB::one('SELECT st.user_id FROM assignment_submissions s JOIN students st ON st.id=s.student_id WHERE s.id = ?', [$subId]);
        Notifier::toUsers([(int)$owner['user_id']], 'Assignment evaluated: ' . $assignment['title'],
            "Marks: {$marks}/{$assignment['max_marks']}" . ($feedback ? ' — ' . mb_strimwidth($feedback, 0, 80, '…') : ''), 'assignment');
        Logger::log('assignment.evaluate', "Evaluated submission #{$subId}");
        flash('success', 'Submission evaluated and student notified.');
    } else {
        flash('error', 'Invalid marks (must be between 0 and ' . $assignment['max_marks'] . ').');
    }
    redirect(url('teacher/submissions.php?assignment_id=' . $assignmentId));
}

// All enrolled students with their submission status (missing = not submitted)
$rows = DB::all(
    "SELECT st.id AS student_id, st.student_no, u.name, s.id AS sub_id, s.file_name, s.file_path,
            s.submitted_at, s.status, s.marks, s.feedback
     FROM course_enrollments e
     JOIN students st ON st.id = e.student_id
     JOIN users u ON u.id = st.user_id
     LEFT JOIN assignment_submissions s ON s.assignment_id = ? AND s.student_id = st.id
     WHERE e.course_id = ? AND e.status = 'enrolled'
     ORDER BY (s.id IS NULL), u.name", [$assignmentId, $assignment['course_id']]);

dash_header('Submissions — ' . $assignment['title'], 'assignments');
?>
<p class="muted mb-2"><a href="<?= url('teacher/assignments.php') ?>">← Assignments</a> · <?= e($assignment['code'] . ' — ' . $assignment['course']) ?> ·
Due <?= fmt_datetime($assignment['due_date']) ?> · Max <?= e($assignment['max_marks']) ?> marks</p>

<div class="glass-card">
    <div class="table-wrap"><table class="data-table">
        <thead><tr><th>Student</th><th>File</th><th>Submitted</th><th>Status</th><th>Marks</th><th>Evaluate</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): ?>
        <tr>
            <td><strong><?= e($r['name']) ?></strong><br><small class="muted"><?= e($r['student_no']) ?></small></td>
            <td><?= $r['file_name'] ? '<a href="' . e(url('download.php?type=submission&id=' . $r['sub_id'])) . '">' . e($r['file_name']) . '</a>' : '<span class="muted">—</span>' ?></td>
            <td class="muted"><?= $r['submitted_at'] ? fmt_datetime($r['submitted_at']) : '—' ?></td>
            <td><?php if (!$r['sub_id']): ?><span class="pill pill-red">missing</span>
                <?php else: ?><span class="pill <?= $r['status']==='evaluated'?'pill-green':($r['status']==='late'?'pill-amber':'pill-blue') ?>"><?= e($r['status']) ?></span><?php endif; ?></td>
            <td><?= $r['marks'] !== null ? e($r['marks']) : '—' ?></td>
            <td>
                <?php if ($r['sub_id']): ?>
                <button class="btn btn-ghost btn-sm" data-modal-open="#eval<?= $r['sub_id'] ?>"><?= $r['status']==='evaluated'?'Re-evaluate':'Evaluate' ?></button>
                <?php endif; ?>
            </td>
        </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
</div>

<?php foreach ($rows as $r): if (!$r['sub_id']) continue; ?>
<div class="modal-overlay" id="eval<?= $r['sub_id'] ?>">
    <div class="modal glass-card">
        <div class="modal-head"><h3>Evaluate — <?= e($r['name']) ?></h3><button class="icon-btn" data-modal-close>&times;</button></div>
        <p class="muted mb-2">File: <a href="<?= url('download.php?type=submission&id=' . $r['sub_id']) ?>"><?= e($r['file_name']) ?></a>
            · submitted <?= fmt_datetime($r['submitted_at']) ?><?= $r['feedback'] ? ' · previous feedback: ' . e($r['feedback']) : '' ?></p>
        <form method="POST">
            <?= CSRF::field() ?>
            <input type="hidden" name="submission_id" value="<?= $r['sub_id'] ?>">
            <div class="field"><label>Marks (out of <?= e($assignment['max_marks']) ?>)</label>
                <input class="input" type="number" name="marks" min="0" max="<?= e($assignment['max_marks']) ?>" step="0.5"
                       value="<?= e($r['marks']) ?>" required></div>
            <div class="field"><label>Feedback</label><textarea class="textarea" name="feedback"><?= e($r['feedback']) ?></textarea></div>
            <button class="btn btn-primary" type="submit">Save Evaluation</button>
        </form>
    </div>
</div>
<?php endforeach; ?>
<?php dash_footer(); ?>
