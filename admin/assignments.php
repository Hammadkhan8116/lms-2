<?php
/** Admin — Assignment monitoring: deadlines, submissions, evaluation status. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('admin');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$courseId = q_int('course_id');
$where = '1=1'; $params = [];
if ($courseId) { $where .= ' AND a.course_id = ?'; $params[] = $courseId; }

$assignments = DB::all(
    "SELECT a.*, c.code, c.title AS course, u.name AS teacher,
        (SELECT COUNT(*) FROM assignment_submissions s WHERE s.assignment_id = a.id) AS submissions,
        (SELECT COUNT(*) FROM assignment_submissions s WHERE s.assignment_id = a.id AND s.status='evaluated') AS evaluated
     FROM assignments a
     JOIN courses c ON c.id = a.course_id
     JOIN teachers t ON t.id = a.teacher_id
     JOIN users u ON u.id = t.user_id
     WHERE $where ORDER BY a.due_date DESC", $params);
$courses = DB::all("SELECT id, code, title FROM courses WHERE status='active' ORDER BY code");

$viewId = q_int('view');
$submissions = $viewId ? DB::all(
    'SELECT s.*, st.student_no, u.name AS student FROM assignment_submissions s
     JOIN students st ON st.id = s.student_id JOIN users u ON u.id = st.user_id
     WHERE s.assignment_id = ? ORDER BY s.submitted_at DESC', [$viewId]) : [];

dash_header('Assignment Management', 'assignments');
?>
<div class="toolbar">
    <form method="GET" class="flex" style="flex-wrap:wrap">
        <select class="select" name="course_id" onchange="this.form.submit()">
            <option value="0">All Courses</option>
            <?php foreach ($courses as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $courseId===$c['id']?'selected':'' ?>><?= e($c['code'] . ' — ' . $c['title']) ?></option>
            <?php endforeach; ?>
        </select>
    </form>
</div>

<div class="glass-card">
    <div class="table-wrap"><table class="data-table">
        <thead><tr><th>Assignment</th><th>Course</th><th>Teacher</th><th>Due Date</th><th>Max Marks</th><th>Submissions</th><th>Evaluated</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($assignments as $a): ?>
        <tr>
            <td><strong><?= e($a['title']) ?></strong></td>
            <td><?= e($a['code']) ?></td>
            <td><?= e($a['teacher']) ?></td>
            <td><?= fmt_datetime($a['due_date']) ?>
                <?= strtotime($a['due_date']) < time() ? '<span class="pill pill-red">closed</span>' : '<span class="pill pill-green">open</span>' ?></td>
            <td><?= e($a['max_marks']) ?></td>
            <td><?= (int)$a['submissions'] ?></td>
            <td><?= (int)$a['evaluated'] ?></td>
            <td><a class="btn btn-ghost btn-sm" href="?view=<?= $a['id'] ?>&course_id=<?= $courseId ?>">View</a></td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$assignments): ?><tr><td colspan="8"><div class="empty-state">No assignments found.</div></td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div>

<?php if ($viewId): ?>
<div class="glass-card mt-3">
    <div class="flex-between mb-2"><h3 class="section-title" style="margin:0">Submissions</h3>
        <a class="btn btn-ghost btn-sm" href="<?= url('admin/assignments.php') . ($courseId ? '?course_id=' . $courseId : '') ?>">Close</a></div>
    <div class="table-wrap"><table class="data-table">
        <thead><tr><th>Student</th><th>File</th><th>Submitted</th><th>Status</th><th>Marks</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($submissions as $s): ?>
        <tr>
            <td><strong><?= e($s['student']) ?></strong><br><small class="muted"><?= e($s['student_no']) ?></small></td>
            <td><a href="<?= url('download.php?type=submission&id=' . $s['id']) ?>"><?= e($s['file_name']) ?></a></td>
            <td class="muted"><?= fmt_datetime($s['submitted_at']) ?></td>
            <td><span class="pill <?= $s['status']==='evaluated'?'pill-green':($s['status']==='late'?'pill-amber':'pill-blue') ?>"><?= e($s['status']) ?></span></td>
            <td><?= $s['marks'] !== null ? e($s['marks']) : '—' ?></td>
            <td></td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$submissions): ?><tr><td colspan="6"><div class="empty-state">No submissions yet.</div></td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div>
<?php endif; ?>
<?php dash_footer(); ?>
