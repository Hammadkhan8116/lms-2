<?php
/** Student — examination schedules for enrolled courses. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('student');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$profile = Auth::profile();
$sid = (int)$profile['id'];

$exams = DB::all(
    "SELECT DISTINCT e.* FROM examinations e
     JOIN exam_schedules es ON es.examination_id = e.id
     WHERE es.course_id IN (SELECT course_id FROM course_enrollments WHERE student_id = ? AND status='enrolled')
     ORDER BY e.start_date DESC", [$sid]);

$examId = q_int('view');
$schedule = $examId ? DB::all(
    'SELECT es.*, c.code, c.title FROM exam_schedules es JOIN courses c ON c.id=es.course_id
     WHERE es.examination_id = ? AND es.course_id IN (SELECT course_id FROM course_enrollments WHERE student_id=? AND status="enrolled")
     ORDER BY es.exam_date, es.start_time', [$examId, $sid]) : [];

dash_header('Examinations', 'examinations');
?>
<div class="grid grid-3">
    <?php foreach ($exams as $ex): ?>
    <a href="?view=<?= $ex['id'] ?>" class="glass-card course-card" style="text-decoration:none;color:inherit">
        <span class="course-code"><?= e(strtoupper($ex['type'])) ?></span>
        <h3><?= e($ex['name']) ?></h3>
        <p><?= fmt_date($ex['start_date']) ?> — <?= fmt_date($ex['end_date']) ?></p>
        <div class="flex-between mt-2">
            <span class="pill <?= $ex['status']==='completed'?'pill-green':($ex['status']==='cancelled'?'pill-red':'pill-amber') ?>"><?= e($ex['status']) ?></span>
            <?php if ($ex['results_published']): ?><span class="pill pill-blue">results out</span><?php endif; ?>
        </div>
    </a>
    <?php endforeach; ?>
    <?php if (!$exams): ?><div class="glass-card"><div class="empty-state">No examinations scheduled for your courses.</div></div><?php endif; ?>
</div>

<?php if ($examId): ?>
<div class="glass-card mt-3">
    <div class="flex-between mb-2"><h3 class="section-title" style="margin:0">My Exam Schedule</h3>
        <a class="btn btn-ghost btn-sm" href="<?= url('student/examinations.php') ?>">Close</a></div>
    <div class="table-wrap"><table class="data-table">
        <thead><tr><th>Course</th><th>Date</th><th>Time</th><th>Room</th></tr></thead>
        <tbody>
        <?php foreach ($schedule as $s): ?>
        <tr><td><strong><?= e($s['code']) ?></strong> <?= e($s['title']) ?></td>
            <td><?= fmt_date($s['exam_date']) ?></td>
            <td><?= e(substr($s['start_time'],0,5) . ' – ' . substr($s['end_time'],0,5)) ?></td>
            <td><?= e($s['room'] ?? '—') ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$schedule): ?><tr><td colspan="4"><div class="empty-state">No scheduled papers for your courses in this examination.</div></td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div>
<?php endif; ?>
<?php dash_footer(); ?>
