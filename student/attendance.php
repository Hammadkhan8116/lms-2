<?php
/** Student — attendance history, subject-wise percentages. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('student');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$profile = Auth::profile();
$sid = (int)$profile['id'];

$byCourse = DB::all(
    "SELECT c.code, c.title, COUNT(a.id) AS total,
        SUM(a.status='present') AS present, SUM(a.status='absent') AS absent, SUM(a.status='late') AS late, SUM(a.status='leave') AS leaves
     FROM course_enrollments e
     JOIN courses c ON c.id = e.course_id
     LEFT JOIN attendance_sessions ase ON ase.course_id = c.id
     LEFT JOIN attendance a ON a.session_id = ase.id AND a.student_id = e.student_id
     WHERE e.student_id = ? AND e.status='enrolled'
     GROUP BY c.id ORDER BY c.code", [$sid]);

$overall = DB::one(
    "SELECT COUNT(a.id) AS total, SUM(a.status='present') AS present,
            SUM(a.status='absent') AS absent, SUM(a.status='late') AS late, SUM(a.status='leave') AS leaves
     FROM attendance a WHERE a.student_id = ?", [$sid]);
$overallPct = $overall['total'] > 0 ? round($overall['present'] / $overall['total'] * 100) : 0;

$history = DB::all(
    "SELECT ase.session_date, a.status, a.remarks, c.code, c.title, ase.topic
     FROM attendance a
     JOIN attendance_sessions ase ON ase.id = a.session_id
     JOIN courses c ON c.id = ase.course_id
     WHERE a.student_id = ? ORDER BY ase.session_date DESC, ase.id DESC LIMIT 60", [$sid]);

dash_header('My Attendance', 'attendance');
?>
<div class="grid grid-4">
    <div class="glass-card stat-card"><div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
        <div><div class="stat-value"><span data-count="<?= $overallPct ?>">0</span>%</div><div class="stat-label">Overall Attendance</div></div></div>
    <div class="glass-card stat-card"><div class="stat-icon" style="background:linear-gradient(135deg,#18A058,#3CCB7F)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7"/></svg></div>
        <div><div class="stat-value" data-count="<?= (int)$overall['present'] ?>">0</div><div class="stat-label">Present</div></div></div>
    <div class="glass-card stat-card"><div class="stat-icon" style="background:linear-gradient(135deg,#E5484D,#F0716F)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M6 18L18 6M6 6l12 12"/></svg></div>
        <div><div class="stat-value" data-count="<?= (int)$overall['absent'] ?>">0</div><div class="stat-label">Absent</div></div></div>
    <div class="glass-card stat-card"><div class="stat-icon" style="background:linear-gradient(135deg,#F0A020,#FFC95C)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
        <div><div class="stat-value" data-count="<?= (int)$overall['late'] ?>">0</div><div class="stat-label">Late</div></div></div>
</div>

<div class="grid grid-2 mt-3">
    <div class="glass-card">
        <h3 class="section-title">Subject-wise Attendance</h3>
        <?php foreach ($byCourse as $c): ?>
        <?php $pct = $c['total'] > 0 ? round($c['present'] / $c['total'] * 100) : 0; ?>
        <div class="mb-2">
            <div class="flex-between" style="margin-bottom:4px">
                <strong style="font-size:.92rem"><?= e($c['code'] . ' — ' . $c['title']) ?></strong>
                <span><?= (int)$c['present'] ?>/<?= (int)$c['total'] ?> · <strong><?= $pct ?>%</strong></span>
            </div>
            <div class="progress-track"><div class="progress-fill" data-width="<?= $pct ?>"></div></div>
            <small class="muted">Absent <?= (int)$c['absent'] ?> · Late <?= (int)$c['late'] ?> · Leave <?= (int)$c['leaves'] ?></small>
        </div>
        <?php endforeach; ?>
        <?php if (!$byCourse): ?><div class="empty-state">Not enrolled in any course.</div><?php endif; ?>
    </div>

    <div class="glass-card">
        <h3 class="section-title">Attendance History</h3>
        <div style="max-height:460px;overflow-y:auto">
        <?php foreach ($history as $h): ?>
        <div class="list-item">
            <div class="li-body">
                <strong><?= e($h['code']) ?> — <?= fmt_date($h['session_date']) ?></strong>
                <small><?= e($h['topic'] ?? '') ?><?= $h['remarks'] ? ' · ' . e($h['remarks']) : '' ?></small>
            </div>
            <span class="pill <?= $h['status']==='present'?'pill-green':($h['status']==='absent'?'pill-red':($h['status']==='late'?'pill-amber':'pill-grey')) ?>"><?= e($h['status']) ?></span>
        </div>
        <?php endforeach; ?>
        <?php if (!$history): ?><div class="empty-state">No attendance records yet.</div><?php endif; ?>
        </div>
    </div>
</div>
<?php dash_footer(); ?>
