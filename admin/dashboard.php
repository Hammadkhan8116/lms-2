<?php
/** Admin dashboard — live database statistics, charts, recent activity. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('admin');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$stats = [
    'students'      => DB::count('students'),
    'teachers'      => DB::count('teachers'),
    'departments'   => DB::count('departments'),
    'courses'       => DB::count('courses'),
    'enrollments'   => DB::count('course_enrollments', "status = 'enrolled'"),
    'active_sem'    => DB::count('semesters', 'is_active = 1'),
    'pending_assign'=> DB::count('assignments', 'due_date > NOW()'),
    'announcements' => DB::count('announcements'),
];

$enrollPerCourse = DB::all(
    "SELECT c.code, c.title, COUNT(e.id) AS total
     FROM courses c LEFT JOIN course_enrollments e ON e.course_id = c.id AND e.status = 'enrolled'
     GROUP BY c.id ORDER BY total DESC LIMIT 8"
);

$att = DB::one("SELECT
    SUM(status='present') AS present, SUM(status='absent') AS absent,
    SUM(status='late') AS late, SUM(status='leave') AS leaves FROM attendance");

$recent = DB::all(
    'SELECT l.*, u.name FROM activity_logs l LEFT JOIN users u ON u.id = l.user_id
     ORDER BY l.created_at DESC LIMIT 8'
);
$recentAnnouncements = DB::all(
    'SELECT a.*, u.name AS author FROM announcements a JOIN users u ON u.id = a.user_id
     ORDER BY a.published_at DESC LIMIT 4'
);

dash_header('Admin Dashboard', 'dashboard');
?>
<div class="grid grid-4">
    <?php
    $cards = [
        ['Total Students', $stats['students'], 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197'],
        ['Total Teachers', $stats['teachers'], 'M12 14l9-5-9-5-9 5 9 5zm0 0v6'],
        ['Departments', $stats['departments'], 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2M5 21H3'],
        ['Courses', $stats['courses'], 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253'],
        ['Enrollments', $stats['enrollments'], 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'],
        ['Active Semesters', $stats['active_sem'], 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z'],
        ['Pending Assignments', $stats['pending_assign'], 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 002 2h2a2 2 0 002-2'],
        ['Announcements', $stats['announcements'], 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6'],
    ];
    foreach ($cards as [$label, $value, $icon]): ?>
    <div class="glass-card stat-card">
        <div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="<?= $icon ?>"/></svg></div>
        <div><div class="stat-value" data-count="<?= (int)$value ?>">0</div><div class="stat-label"><?= e($label) ?></div></div>
    </div>
    <?php endforeach; ?>
</div>

<div class="grid grid-2 mt-3">
    <div class="glass-card">
        <h3 class="section-title">Enrollments per Course</h3>
        <?php if ($enrollPerCourse): ?>
        <div class="chart-box"><canvas id="enrollChart"></canvas></div>
        <?php else: ?><div class="empty-state">No enrollment data yet.</div><?php endif; ?>
    </div>
    <div class="glass-card">
        <h3 class="section-title">Attendance Overview</h3>
        <?php if (($att['present'] ?? 0) + ($att['absent'] ?? 0) > 0): ?>
        <div class="chart-box"><canvas id="attChart"></canvas></div>
        <div class="legend">
            <span style="--c:#1769D2">Present (<?= (int)$att['present'] ?>)</span>
            <span style="--c:#E5484D">Absent (<?= (int)$att['absent'] ?>)</span>
            <span style="--c:#F0A020">Late (<?= (int)$att['late'] ?>)</span>
            <span style="--c:#9FB4D8">Leave (<?= (int)$att['leaves'] ?>)</span>
        </div>
        <?php else: ?><div class="empty-state">No attendance recorded yet.</div><?php endif; ?>
    </div>
</div>

<div class="grid grid-2 mt-3">
    <div class="glass-card">
        <h3 class="section-title">Recent Activity</h3>
        <?php if (!$recent): ?><div class="empty-state">No activity yet.</div><?php endif; ?>
        <?php foreach ($recent as $r): ?>
        <div class="list-item">
            <div class="li-body">
                <strong><?= e($r['action']) ?> — <?= e($r['name'] ?? 'System') ?></strong>
                <small><?= e($r['description']) ?> · <?= time_ago($r['created_at']) ?></small>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <div class="glass-card">
        <h3 class="section-title">Latest Announcements</h3>
        <?php foreach ($recentAnnouncements as $a): ?>
        <div class="list-item">
            <div class="li-body">
                <strong><?= e($a['title']) ?></strong>
                <small><?= e($a['author']) ?> · <?= time_ago($a['published_at']) ?></small>
            </div>
        </div>
        <?php endforeach; ?>
        <a class="btn btn-ghost btn-sm mt-2" href="<?= url('admin/announcements.php') ?>">Manage Announcements</a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
const css = getComputedStyle(document.documentElement);
const royal = css.getPropertyValue('--royal').trim(), sky = css.getPropertyValue('--sky').trim();
const isDark = document.documentElement.dataset.theme === 'dark';
Chart.defaults.color = isDark ? '#9FB4D8' : '#4A5F82';
Chart.defaults.borderColor = isDark ? 'rgba(120,170,255,.12)' : 'rgba(16,42,86,.08)';

<?php if ($enrollPerCourse): ?>
new Chart(document.getElementById('enrollChart'), {
    type: 'bar',
    data: {
        labels: <?= json_encode(array_map(fn($r) => $r['code'], $enrollPerCourse)) ?>,
        datasets: [{ label: 'Enrolled students', data: <?= json_encode(array_map('intval', array_column($enrollPerCourse, 'total'))) ?>,
            backgroundColor: royal + 'CC', borderRadius: 8, hoverBackgroundColor: sky }]
    },
    options: { responsive: true, maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});
<?php endif; ?>

<?php if (($att['present'] ?? 0) + ($att['absent'] ?? 0) > 0): ?>
new Chart(document.getElementById('attChart'), {
    type: 'doughnut',
    data: {
        labels: ['Present', 'Absent', 'Late', 'Leave'],
        datasets: [{ data: [<?= (int)$att['present'] ?>, <?= (int)$att['absent'] ?>, <?= (int)$att['late'] ?>, <?= (int)$att['leaves'] ?>],
            backgroundColor: ['#1769D2', '#E5484D', '#F0A020', '#9FB4D8'], borderWidth: 0 }]
    },
    options: { responsive: true, maintainAspectRatio: false, cutout: '62%',
        plugins: { legend: { position: 'bottom' } } }
});
<?php endif; ?>
</script>
<?php dash_footer(); ?>
