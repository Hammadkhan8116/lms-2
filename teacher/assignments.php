<?php
/** Teacher — all assignments across assigned courses. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('teacher');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$teacher = Auth::profile();
$tid = (int)$teacher['id'];

$assignments = DB::all(
    "SELECT a.*, c.code, c.title AS course,
        (SELECT COUNT(*) FROM assignment_submissions s WHERE s.assignment_id=a.id) AS subs,
        (SELECT COUNT(*) FROM assignment_submissions s WHERE s.assignment_id=a.id AND s.status='evaluated') AS evaluated,
        (SELECT COUNT(*) FROM course_enrollments e WHERE e.course_id=a.course_id AND e.status='enrolled') AS enrolled
     FROM assignments a JOIN courses c ON c.id=a.course_id
     WHERE a.teacher_id = ? ORDER BY a.due_date DESC", [$tid]);

dash_header('Assignments', 'assignments');
?>
<div class="glass-card">
    <div class="table-wrap"><table class="data-table">
        <thead><tr><th>Assignment</th><th>Course</th><th>Due Date</th><th>Max</th><th>Submitted</th><th>Evaluated</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($assignments as $a): ?>
        <tr>
            <td><strong><?= e($a['title']) ?></strong></td>
            <td><?= e($a['code']) ?></td>
            <td><?= fmt_datetime($a['due_date']) ?>
                <?= strtotime($a['due_date']) < time() ? '<span class="pill pill-red">closed</span>' : '<span class="pill pill-green">open</span>' ?></td>
            <td><?= e($a['max_marks']) ?></td>
            <td><?= (int)$a['subs'] ?> / <?= (int)$a['enrolled'] ?></td>
            <td><?= (int)$a['evaluated'] ?></td>
            <td><a class="btn btn-ghost btn-sm" href="<?= url('teacher/submissions.php?assignment_id=' . $a['id']) ?>">Submissions</a></td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$assignments): ?><tr><td colspan="7"><div class="empty-state">No assignments. Create one from a course page.</div></td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div>
<?php dash_footer(); ?>
