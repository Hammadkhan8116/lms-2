<?php
/** Student — view assignments and submit files. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('student');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$profile = Auth::profile();
$sid = (int)$profile['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::check();
    $assignmentId = (int)$_POST['assignment_id'];
    $assignment = DB::one(
        "SELECT a.* FROM assignments a
         JOIN course_enrollments e ON e.course_id=a.course_id AND e.student_id=? AND e.status='enrolled'
         WHERE a.id = ?", [$sid, $assignmentId]);
    if (!$assignment) {
        flash('error', 'Assignment not found or you are not enrolled.');
    } else {
        try {
            $file = FileUploader::store('file', 'assignments');
            $late = strtotime($assignment['due_date']) < time() ? 'late' : 'submitted';
            DB::insert(
                "INSERT INTO assignment_submissions (assignment_id, student_id, file_path, file_name, status)
                 VALUES (?,?,?,?,?)
                 ON DUPLICATE KEY UPDATE file_path=VALUES(file_path), file_name=VALUES(file_name),
                    submitted_at=CURRENT_TIMESTAMP, marks=NULL, feedback=NULL, evaluated_at=NULL,
                    status=IF(VALUES(status)='late','late','submitted')",
                [$assignmentId, $sid, $file['path'], $file['name'], $late]
            );
            Logger::log('assignment.submit', "Student {$sid} submitted assignment #{$assignmentId} ({$late})");
            flash('success', $late === 'late' ? 'Submitted (marked as late).' : 'Assignment submitted.');
        } catch (Throwable $e) {
            flash('error', $e->getMessage());
        }
    }
    redirect(url('student/assignments.php'));
}

$assignments = DB::all(
    "SELECT a.*, c.code, c.title AS course,
        s.id AS sub_id, s.file_name, s.submitted_at, s.status AS sub_status, s.marks, s.feedback
     FROM course_enrollments e
     JOIN assignments a ON a.course_id = e.course_id
     JOIN courses c ON c.id = a.course_id
     LEFT JOIN assignment_submissions s ON s.assignment_id = a.id AND s.student_id = e.student_id
     WHERE e.student_id = ? AND e.status='enrolled'
     ORDER BY (s.id IS NOT NULL), a.due_date DESC", [$sid]);

dash_header('Assignments', 'assignments');
?>
<?php foreach ($assignments as $a):
    $isLate = strtotime($a['due_date']) < time();
    $open = !$a['sub_id'] || true; // re-submission allowed
?>
<div class="glass-card mb-2" id="submit-<?= $a['id'] ?>">
    <div class="flex-between" style="align-items:flex-start">
        <div>
            <strong><?= e($a['title']) ?></strong> <span class="pill pill-blue"><?= e($a['code']) ?></span>
            <?php if ($isLate): ?><span class="pill pill-red">deadline passed</span><?php endif; ?>
            <p class="muted mt-2" style="max-width:640px"><?= nl2br(e($a['instructions'] ?? '')) ?></p>
            <small class="muted">Due <?= fmt_datetime($a['due_date']) ?> · Max marks: <?= e($a['max_marks']) ?>
                <?php if ($a['attachment_path']): ?> · <a href="<?= url('download.php?type=assignment&id=' . $a['id']) ?>">Attachment</a><?php endif; ?></small>
        </div>
        <div style="text-align:right">
        <?php if ($a['sub_id']): ?>
            <span class="pill <?= $a['sub_status']==='evaluated'?'pill-green':($a['sub_status']==='late'?'pill-amber':'pill-blue') ?>"><?= e($a['sub_status']) ?></span>
            <p class="muted mt-2"><a href="<?= url('download.php?type=submission&id=' . $a['sub_id']) ?>"><?= e($a['file_name']) ?></a><br>
                submitted <?= fmt_datetime($a['submitted_at']) ?></p>
            <?php if ($a['sub_status'] === 'evaluated'): ?>
            <p><strong>Marks: <?= e($a['marks']) ?>/<?= e($a['max_marks']) ?></strong></p>
            <?php if ($a['feedback']): ?><p class="muted">“<?= e($a['feedback']) ?>”</p><?php endif; ?>
            <?php endif; ?>
        <?php else: ?>
            <span class="pill pill-red">not submitted</span>
        <?php endif; ?>
        </div>
    </div>
    <form method="POST" enctype="multipart/form-data" class="toolbar mt-2" style="margin:14px 0 0">
        <?= CSRF::field() ?>
        <input type="hidden" name="assignment_id" value="<?= $a['id'] ?>">
        <div class="dropzone" style="flex:1;padding:16px;min-width:220px">
            <input type="file" name="file" hidden required>
            <p style="margin:0"><strong><?= $a['sub_id'] ? 'Replace submission' : 'Choose file' ?></strong></p>
        </div>
        <button class="btn <?= $a['sub_id'] ? 'btn-ghost' : 'btn-primary' ?>" type="submit">
            <?= $a['sub_id'] ? 'Re-submit' : 'Submit Assignment' ?></button>
    </form>
</div>
<?php endforeach; ?>
<?php if (!$assignments): ?><div class="glass-card"><div class="empty-state">No assignments in your enrolled courses.</div></div><?php endif; ?>
<?php dash_footer(); ?>
