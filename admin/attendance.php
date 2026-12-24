<?php
/** Admin — Attendance records & percentage monitoring. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('admin');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$courseId = q_int('course_id');
$deptId = q_int('department_id');
$courses = DB::all("SELECT id, code, title FROM courses WHERE status='active' ORDER BY code");
$departments = DB::all('SELECT id, name FROM departments ORDER BY name');

// Per-student attendance summary (optionally filtered by course/department)
$where = "st.status = 'active'"; $params = [];
if ($deptId) { $where .= ' AND st.department_id = ?'; $params[] = $deptId; }
if ($courseId) { $where .= ' AND st.id IN (SELECT student_id FROM course_enrollments WHERE course_id = ? AND status = ?)'; $params[] = $courseId; $params[] = 'enrolled'; }

$summary = DB::all(
    "SELECT st.id, st.student_no, u.name, d.name AS dept,
        COUNT(a.id) AS total,
        SUM(a.status='present') AS present, SUM(a.status='absent') AS absent,
        SUM(a.status='late') AS late, SUM(a.status='leave') AS leaves
     FROM students st
     JOIN users u ON u.id = st.user_id
     LEFT JOIN departments d ON d.id = st.department_id
     LEFT JOIN attendance a ON a.student_id = st.id
     WHERE $where
     GROUP BY st.id ORDER BY u.name LIMIT 300", $params);

$recentSessions = DB::all(
    'SELECT ase.*, c.code, u.name AS teacher,
        (SELECT COUNT(*) FROM attendance a WHERE a.session_id = ase.id AND a.status="present") AS present,
        (SELECT COUNT(*) FROM attendance a WHERE a.session_id = ase.id) AS marked
     FROM attendance_sessions ase
     JOIN courses c ON c.id = ase.course_id
     JOIN teachers t ON t.id = ase.teacher_id JOIN users u ON u.id = t.user_id
     ORDER BY ase.session_date DESC, ase.id DESC LIMIT 15');

dash_header('Attendance Management', 'attendance');
?>
<div class="toolbar">
    <form method="GET" class="flex" style="flex-wrap:wrap">
        <select class="select" name="department_id" onchange="this.form.submit()">
            <option value="0">All Departments</option>
            <?php foreach ($departments as $d): ?>
            <option value="<?= $d['id'] ?>" <?= $deptId===$d['id']?'selected':'' ?>><?= e($d['name']) ?></option><?php endforeach; ?>
        </select>
        <select class="select" name="course_id" onchange="this.form.submit()">
            <option value="0">All Courses</option>
            <?php foreach ($courses as $c): ?>
            <option value="<?= $c['id'] ?>" <?= $courseId===$c['id']?'selected':'' ?>><?= e($c['code']) ?></option><?php endforeach; ?>
        </select>
    </form>
</div>

<div class="grid grid-3">
    <div class="glass-card" style="grid-column: span 2;">
        <h3 class="section-title">Student Attendance Percentages</h3>
        <div class="table-wrap"><table class="data-table">
            <thead><tr><th>Student</th><th>Dept</th><th>Present</th><th>Absent</th><th>Percentage</th></tr></thead>
            <tbody>
            <?php foreach ($summary as $s): ?>
            <?php $pct = $s['total'] > 0 ? round($s['present'] / $s['total'] * 100) : 0; ?>
            <tr>
                <td><strong><?= e($s['name']) ?></strong><br><small class="muted"><?= e($s['student_no']) ?></small></td>
                <td class="muted"><?= e($s['dept'] ?? '—') ?></td>
                <td><?= (int)$s['present'] ?></td>
                <td><?= (int)$s['absent'] ?></td>
                <td style="min-width:150px">
                    <div class="flex" style="gap:10px">
                        <div class="progress-track" style="flex:1"><div class="progress-fill" data-width="<?= $pct ?>"></div></div>
                        <strong><?= $pct ?>%</strong>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            <?php if (!$summary): ?><tr><td colspan="5"><div class="empty-state">No students found.</div></td></tr><?php endif; ?>
            </tbody>
        </table></div>
    </div>

    <div class="glass-card">
        <h3 class="section-title">Recent Sessions</h3>
        <?php foreach ($recentSessions as $rs): ?>
        <div class="list-item">
            <div class="li-body">
                <strong><?= e($rs['code']) ?> — <?= fmt_date($rs['session_date']) ?></strong>
                <small><?= e($rs['teacher']) ?><?= $rs['topic'] ? ' · ' . e($rs['topic']) : '' ?></small>
            </div>
            <span class="pill <?= $rs['marked'] > 0 && $rs['present']/$rs['marked'] >= 0.75 ? 'pill-green' : 'pill-amber' ?>">
                <?= (int)$rs['present'] ?>/<?= (int)$rs['marked'] ?></span>
        </div>
        <?php endforeach; ?>
        <?php if (!$recentSessions): ?><div class="empty-state">No sessions recorded.</div><?php endif; ?>
    </div>
</div>
<?php dash_footer(); ?>
