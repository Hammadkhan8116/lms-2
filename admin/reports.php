<?php
/** Admin — Reports & analytics: enrollment, performance, attendance, activity. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('admin');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$report = $_GET['report'] ?? 'overview';

// Data for overview
$enrollByDept = DB::all(
    'SELECT d.name, COUNT(e.id) AS total FROM departments d
     LEFT JOIN students s ON s.department_id = d.id
     LEFT JOIN course_enrollments e ON e.student_id = s.id AND e.status = "enrolled"
     GROUP BY d.id ORDER BY total DESC');
$avgMarks = DB::all(
    "SELECT c.code, c.title, ROUND(AVG(r.marks_obtained / r.total_marks * 100), 1) AS avg_pct
     FROM exam_results r JOIN courses c ON c.id = r.course_id
     WHERE r.status = 'published'
     GROUP BY c.id ORDER BY avg_pct DESC LIMIT 10");
$attByCourse = DB::all(
    "SELECT c.code,
        ROUND(SUM(a.status='present') / COUNT(a.id) * 100, 1) AS pct
     FROM courses c
     JOIN attendance_sessions ase ON ase.course_id = c.id
     JOIN attendance a ON a.session_id = ase.id
     GROUP BY c.id ORDER BY pct DESC");
$topStudents = DB::all(
    "SELECT u.name, st.student_no, ROUND(AVG(r.marks_obtained / r.total_marks * 100), 1) AS avg_pct
     FROM exam_results r JOIN students st ON st.id = r.student_id JOIN users u ON u.id = st.user_id
     WHERE r.status='published' GROUP BY st.id HAVING COUNT(r.id) >= 1 ORDER BY avg_pct DESC LIMIT 10");
$logins = DB::all(
    "SELECT DATE(attempted_at) AS day, SUM(success) AS ok, SUM(NOT success) AS failed
     FROM login_attempts WHERE attempted_at > NOW() - INTERVAL 14 DAY GROUP BY DATE(attempted_at) ORDER BY day");

dash_header('Reports & Analytics', 'reports');
?>
<div class="toolbar">
    <div class="flex" style="flex-wrap:wrap">
        <a class="btn btn-ghost btn-sm" href="?report=overview">Academic Overview</a>
        <a class="btn btn-ghost btn-sm" href="?report=performance">Performance</a>
        <a class="btn btn-ghost btn-sm" href="?report=security">Security Log</a>
    </div>
</div>

<?php if ($report === 'overview'): ?>
<div class="grid grid-2">
    <div class="glass-card">
        <h3 class="section-title">Enrollments by Department</h3>
        <div class="chart-box"><canvas id="r1"></canvas></div>
    </div>
    <div class="glass-card">
        <h3 class="section-title">Attendance % by Course</h3>
        <div class="chart-box"><canvas id="r2"></canvas></div>
    </div>
</div>
<?php elseif ($report === 'performance'): ?>
<div class="grid grid-2">
    <div class="glass-card">
        <h3 class="section-title">Average Marks by Course (%)</h3>
        <?php if ($avgMarks): ?><div class="chart-box"><canvas id="r3"></canvas></div>
        <?php else: ?><div class="empty-state">No published results yet.</div><?php endif; ?>
    </div>
    <div class="glass-card">
        <h3 class="section-title">Top Students (published results)</h3>
        <div class="table-wrap"><table class="data-table">
            <thead><tr><th>#</th><th>Student</th><th>Average</th></tr></thead>
            <tbody>
            <?php $i=1; foreach ($topStudents as $t): ?>
            <tr><td><?= $i++ ?></td><td><?= e($t['name']) ?><br><small class="muted"><?= e($t['student_no']) ?></small></td>
                <td><strong><?= e($t['avg_pct']) ?>%</strong></td></tr>
            <?php endforeach; ?>
            <?php if (!$topStudents): ?><tr><td colspan="3"><div class="empty-state">No published results yet.</div></td></tr><?php endif; ?>
            </tbody>
        </table></div>
    </div>
</div>
<?php else: ?>
<div class="glass-card">
    <h3 class="section-title">Login Activity — Last 14 Days</h3>
    <?php if ($logins): ?>
    <div class="chart-box"><canvas id="r4"></canvas></div>
    <?php else: ?><div class="empty-state">No login attempts recorded.</div><?php endif; ?>
</div>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const css = getComputedStyle(document.documentElement);
const royal = css.getPropertyValue('--royal').trim(), sky = css.getPropertyValue('--sky').trim();
const isDark = document.documentElement.dataset.theme === 'dark';
Chart.defaults.color = isDark ? '#9FB4D8' : '#4A5F82';
Chart.defaults.borderColor = isDark ? 'rgba(120,170,255,.12)' : 'rgba(16,42,86,.08)';

<?php if ($report === 'overview'): ?>
new Chart(document.getElementById('r1'), { type: 'bar',
    data: { labels: <?= json_encode(array_column($enrollByDept, 'name')) ?>,
        datasets: [{ data: <?= json_encode(array_map('intval', array_column($enrollByDept, 'total'))) ?>, backgroundColor: royal + 'CC', borderRadius: 8 }] },
    options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } } });
new Chart(document.getElementById('r2'), { type: 'bar',
    data: { labels: <?= json_encode(array_column($attByCourse, 'code')) ?>,
        datasets: [{ data: <?= json_encode(array_map('floatval', array_column($attByCourse, 'pct'))) ?>, backgroundColor: sky + 'B3', borderRadius: 8 }] },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
        scales: { y: { min: 0, max: 100 } } } });
<?php elseif ($report === 'performance' && $avgMarks): ?>
new Chart(document.getElementById('r3'), { type: 'bar',
    data: { labels: <?= json_encode(array_column($avgMarks, 'code')) ?>,
        datasets: [{ data: <?= json_encode(array_map('floatval', array_column($avgMarks, 'avg_pct'))) ?>, backgroundColor: royal + 'CC', borderRadius: 8 }] },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } },
        scales: { y: { min: 0, max: 100 } } } });
<?php elseif ($report === 'security' && $logins): ?>
new Chart(document.getElementById('r4'), { type: 'line',
    data: { labels: <?= json_encode(array_column($logins, 'day')) ?>,
        datasets: [
            { label: 'Successful', data: <?= json_encode(array_map('intval', array_column($logins, 'ok'))) ?>, borderColor: '#18A058', backgroundColor: '#18A05833', fill: true, tension: .35 },
            { label: 'Failed', data: <?= json_encode(array_map('intval', array_column($logins, 'failed'))) ?>, borderColor: '#E5484D', backgroundColor: '#E5484D33', fill: true, tension: .35 }] },
    options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } } });
<?php endif; ?>
</script>
<?php dash_footer(); ?>
