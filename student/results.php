<?php
/** Student — published examination results and semester GPA. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('student');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$profile = Auth::profile();
$sid = (int)$profile['id'];

$exams = DB::all(
    "SELECT DISTINCT e.* FROM examinations e
     JOIN exam_results r ON r.examination_id = e.id
     WHERE r.student_id = ? AND r.status = 'published' AND e.results_published = 1
     ORDER BY e.start_date DESC", [$sid]);

$examId = q_int('view') ?: (int)($exams[0]['id'] ?? 0);
$results = $examId ? DB::all(
    "SELECT r.*, c.code, c.title FROM exam_results r JOIN courses c ON c.id=r.course_id
     WHERE r.student_id = ? AND r.examination_id = ? AND r.status='published'", [$sid, $examId]) : [];

$totalGp = 0; $count = 0;
foreach ($results as $r) { $totalGp += (float)$r['grade_point']; $count++; }
$gpa = $count > 0 ? round($totalGp / $count, 2) : 0;

dash_header('My Results', 'results');
?>
<?php if (!$exams): ?>
<div class="glass-card"><div class="empty-state">No results published yet.</div></div>
<?php else: ?>
<div class="toolbar">
    <form method="GET">
        <select class="select" name="view" onchange="this.form.submit()">
            <?php foreach ($exams as $ex): ?>
            <option value="<?= $ex['id'] ?>" <?= $examId===(int)$ex['id']?'selected':'' ?>><?= e($ex['name'] . ' (' . $ex['type'] . ')') ?></option>
            <?php endforeach; ?>
        </select>
    </form>
    <?php if ($count > 0): ?><span class="pill pill-blue" style="font-size:.9rem">GPA: <?= $gpa ?></span><?php endif; ?>
</div>

<div class="grid grid-3">
    <?php foreach ($results as $r): $pct = $r['total_marks'] > 0 ? $r['marks_obtained']/$r['total_marks']*100 : 0; ?>
    <div class="glass-card course-card">
        <span class="course-code"><?= e($r['code']) ?></span>
        <h3><?= e($r['title']) ?></h3>
        <div class="flex-between mt-2">
            <span class="pill <?= $r['grade']==='F'?'pill-red':'pill-green' ?>" style="font-size:1rem"><?= e($r['grade']) ?></span>
            <strong><?= e(rtrim(rtrim($r['marks_obtained'],'0'),'.')) ?>/<?= e(rtrim(rtrim($r['total_marks'],'0'),'.')) ?></strong>
        </div>
        <div class="progress-track mt-2"><div class="progress-fill" data-width="<?= round($pct) ?>"></div></div>
        <small class="muted">Grade point: <?= e($r['grade_point']) ?> · <?= round($pct) ?>%</small>
    </div>
    <?php endforeach; ?>
</div>
<?php endif; ?>
<?php dash_footer(); ?>
