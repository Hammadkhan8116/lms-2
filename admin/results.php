<?php
/** Admin — Examination results browser + grade scale management. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('admin');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$examId = q_int('exam_id');
$exams = DB::all('SELECT id, name, type, results_published FROM examinations ORDER BY start_date DESC');

$results = $examId ? DB::all(
    "SELECT r.*, c.code, c.title AS course, st.student_no, u.name AS student
     FROM exam_results r
     JOIN courses c ON c.id = r.course_id
     JOIN students st ON st.id = r.student_id
     JOIN users u ON u.id = st.user_id
     WHERE r.examination_id = ?
     ORDER BY u.name, c.code", [$examId]) : [];

$scales = DB::all('SELECT * FROM grade_scales ORDER BY min_marks DESC');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['_action'] ?? '') === 'unpublish') {
    CSRF::check();
    DB::run('UPDATE examinations SET results_published = 0 WHERE id = ?', [(int)$_POST['id']]);
    DB::run("UPDATE exam_results SET status='draft' WHERE examination_id = ? AND status='published'", [(int)$_POST['id']]);
    flash('success', 'Results unpublished.');
    redirect(url('admin/results.php?exam_id=' . (int)$_POST['id']));
}

dash_header('Examination Results', 'examinations');
?>
<div class="toolbar">
    <form method="GET">
        <select class="select" name="exam_id" onchange="this.form.submit()">
            <option value="0">Select examination…</option>
            <?php foreach ($exams as $ex): ?>
            <option value="<?= $ex['id'] ?>" <?= $examId===$ex['id']?'selected':'' ?>><?= e($ex['name'] . ' (' . $ex['type'] . ')') ?><?= $ex['results_published'] ? ' ✓' : '' ?></option>
            <?php endforeach; ?>
        </select>
    </form>
    <?php $cur = $examId ? array_find($exams, fn($x) => (int)$x['id'] === $examId) : null; ?>
    <?php if ($cur && $cur['results_published']): ?>
    <form method="POST" data-confirm="Unpublish these results? Students will no longer see them.">
        <?= CSRF::field() ?><input type="hidden" name="_action" value="unpublish"><input type="hidden" name="id" value="<?= $examId ?>">
        <button class="btn btn-danger btn-sm" type="submit">Unpublish</button>
    </form>
    <?php endif; ?>
</div>

<div class="grid grid-3">
    <div class="glass-card" style="grid-column: span 2;">
        <?php if ($examId): ?>
        <div class="table-wrap"><table class="data-table">
            <thead><tr><th>Student</th><th>Course</th><th>Marks</th><th>Grade</th><th>GP</th><th>Status</th></tr></thead>
            <tbody>
            <?php foreach ($results as $r): ?>
            <tr>
                <td><strong><?= e($r['student']) ?></strong><br><small class="muted"><?= e($r['student_no']) ?></small></td>
                <td><?= e($r['code']) ?></td>
                <td><?= e($r['marks_obtained']) ?> / <?= e($r['total_marks']) ?></td>
                <td><span class="pill <?= $r['grade']==='F'?'pill-red':'pill-green' ?>"><?= e($r['grade']) ?></span></td>
                <td><?= e($r['grade_point']) ?></td>
                <td><span class="pill <?= $r['status']==='published'?'pill-green':'pill-amber' ?>"><?= e($r['status']) ?></span></td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$results): ?><tr><td colspan="6"><div class="empty-state">No results recorded for this examination yet.</div></td></tr><?php endif; ?>
            </tbody>
        </table></div>
        <?php else: ?>
        <div class="empty-state">Choose an examination to view its results.<br>Teachers enter marks from the Teacher Portal → Results.</div>
        <?php endif; ?>
    </div>

    <div class="glass-card">
        <h3 class="section-title">Grade Scale</h3>
        <div class="table-wrap"><table class="data-table" style="min-width:0">
            <thead><tr><th>Grade</th><th>Range</th><th>GP</th></tr></thead>
            <tbody>
            <?php foreach ($scales as $g): ?>
            <tr><td><span class="pill <?= $g['grade']==='F'?'pill-red':'pill-blue' ?>"><?= e($g['grade']) ?></span></td>
                <td><?= e(rtrim(rtrim($g['min_marks'],'0'),'.') . '% – ' . rtrim(rtrim($g['max_marks'],'0'),'.') . '%') ?></td>
                <td><?= e($g['grade_point']) ?></td></tr>
            <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>
<?php dash_footer(); ?>
