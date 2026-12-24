<?php
/** Student dashboard — welcome, courses, attendance, assignments, announcements, exams. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('student');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$profile = Auth::profile();
if (!$profile) { exit('No student profile is linked to your account. Contact the administration.'); }
$sid = (int)$profile['id'];

$courses = DB::all(
    "SELECT c.*, t_u.name AS teacher, s.name AS semester
     FROM course_enrollments e
     JOIN courses c ON c.id = e.course_id
     LEFT JOIN semesters s ON s.id = e.semester_id
     LEFT JOIN teacher_courses tc ON tc.course_id = c.id AND tc.is_primary = 1
     LEFT JOIN teachers t ON t.id = tc.teacher_id
     LEFT JOIN users t_u ON t_u.id = t.user_id
     WHERE e.student_id = ? AND e.status = 'enrolled' ORDER BY c.code", [$sid]);

$att = DB::one(
    "SELECT COUNT(a.id) AS total, SUM(a.status='present') AS present, SUM(a.status='absent') AS absent,
            SUM(a.status='late') AS late, SUM(a.status='leave') AS leaves
     FROM attendance a JOIN attendance_sessions ase ON ase.id = a.session_id
     JOIN course_enrollments e ON e.course_id = ase.course_id AND e.student_id = a.student_id AND e.status='enrolled'
     WHERE a.student_id = ?", [$sid]);
$attPct = ($att['total'] ?? 0) > 0 ? round($att['present'] / $att['total'] * 100) : 0;

$upcoming = DB::all(
    "SELECT a.id, a.title, a.due_date, c.code,
        (SELECT s.id FROM assignment_submissions s WHERE s.assignment_id=a.id AND s.student_id=?) AS my_sub
     FROM assignments a JOIN course_enrollments e ON e.course_id=a.course_id AND e.status='enrolled'
     JOIN courses c ON c.id=a.course_id
     WHERE e.student_id = ? AND a.due_date > NOW()
     ORDER BY a.due_date LIMIT 6", [$sid, $sid]);

$announcements = DB::all(
    "SELECT a.*, u.name AS author FROM announcements a JOIN users u ON u.id=a.user_id
     WHERE a.target_role IN ('all','student')
        OR (a.department_id IS NOT NULL AND a.department_id = ?)
        OR (a.course_id IS NOT NULL AND a.course_id IN (SELECT course_id FROM course_enrollments WHERE student_id=? AND status='enrolled'))
     ORDER BY a.published_at DESC LIMIT 6", [$profile['department_id'], $sid]);

$exams = DB::all(
    "SELECT DISTINCT e2.* FROM examinations e2
     JOIN exam_schedules es ON es.examination_id = e2.id
     WHERE es.course_id IN (SELECT course_id FROM course_enrollments WHERE student_id=? AND status='enrolled')
        AND e2.status IN ('scheduled','ongoing') AND e2.end_date >= CURDATE()
     ORDER BY e2.start_date LIMIT 4", [$sid]);

$hour = (int)date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');

dash_header('Student Dashboard', 'dashboard');
?>
<div class="glass-card mb-3">
    <div class="flex-between" style="align-items:flex-start">
        <div>
            <h2 style="font-size:1.35rem"><?= $greeting ?>, <?= e(Auth::user()['name']) ?> 👋</h2>
            <p class="muted">
                <?= e($profile['student_no']) ?> · <?= e($profile['department_name'] ?? 'Department not assigned') ?> ·
                <?= e($profile['program_name'] ?? '') ?> · <?= e($profile['semester_name'] ?? '') ?>
            </p>
        </div>
        <img src="<?= asset('images/suit-logo-small.png') ?>" alt="" style="height:52px;background:#fff;border-radius:12px;padding:4px">
    </div>
</div>

<div class="grid grid-4">
    <div class="glass-card stat-card"><div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg></div>
        <div><div class="stat-value" data-count="<?= count($courses) ?>">0</div><div class="stat-label">Enrolled Courses</div></div></div>
    <div class="glass-card stat-card"><div class="stat-icon" style="background:linear-gradient(135deg,#18A058,#3CCB7F)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
        <div><div class="stat-value"><span data-count="<?= $attPct ?>">0</span>%</div><div class="stat-label">Attendance</div></div></div>
    <div class="glass-card stat-card"><div class="stat-icon" style="background:linear-gradient(135deg,#F0A020,#FFC95C)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/></svg></div>
        <div><div class="stat-value" data-count="<?= count($upcoming) ?>">0</div><div class="stat-label">Open Assignments</div></div></div>
    <div class="glass-card stat-card"><div class="stat-icon" style="background:linear-gradient(135deg,#7C5CFF,#A78BFA)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 17v-6a2 2 0 012-2h8a2 2 0 012 2v6M5 21h14a2 2 0 00-2-2V5a2 2 0 002 2v14a2 2 0 002-2H5z"/></svg></div>
        <div><div class="stat-value" data-count="<?= count($exams) ?>">0</div><div class="stat-label">Upcoming Exams</div></div></div>
</div>

<div class="glass-card mt-3">
    <div class="flex-between mb-2"><h3 class="section-title" style="margin:0">Attendance Overview</h3>
        <a class="btn btn-ghost btn-sm" href="<?= url('student/attendance.php') ?>">Details</a></div>
    <div class="flex" style="gap:20px;flex-wrap:wrap">
        <div style="flex:1;min-width:220px">
            <div class="flex" style="gap:10px"><div class="progress-track" style="flex:1"><div class="progress-fill" data-width="<?= $attPct ?>"></div></div><strong><?= $attPct ?>%</strong></div>
            <small class="muted">Present <?= (int)$att['present'] ?> · Absent <?= (int)$att['absent'] ?> · Late <?= (int)$att['late'] ?> · Leave <?= (int)$att['leaves'] ?> of <?= (int)$att['total'] ?> classes</small>
        </div>
    </div>
</div>

<h3 class="section-title mt-3">My Courses</h3>
<div class="grid grid-3">
    <?php foreach ($courses as $c): ?>
    <a href="<?= url('student/course.php?id=' . $c['id']) ?>" class="glass-card course-card" style="text-decoration:none;color:inherit">
        <span class="course-code"><?= e($c['code']) ?></span>
        <h3><?= e($c['title']) ?></h3>
        <p><?= e($c['teacher'] ?? 'Teacher TBA') ?></p>
        <div class="flex-between mt-2">
            <span class="pill pill-blue"><?= (int)$c['credit_hours'] ?> cr. hrs</span>
            <span class="pill pill-grey"><?= e($c['semester'] ?? '') ?></span>
        </div>
    </a>
    <?php endforeach; ?>
    <?php if (!$courses): ?><div class="glass-card"><div class="empty-state">You are not enrolled in any course yet.</div></div><?php endif; ?>
</div>

<div class="grid grid-2 mt-3">
    <div class="glass-card">
        <h3 class="section-title">Upcoming Assignments</h3>
        <?php foreach ($upcoming as $a): ?>
        <div class="list-item">
            <div class="li-body">
                <strong><?= e($a['title']) ?> <span class="pill pill-grey"><?= e($a['code']) ?></span></strong>
                <small>Due <?= fmt_datetime($a['due_date']) ?></small>
            </div>
            <?php if ($a['my_sub']): ?><span class="pill pill-green">submitted</span>
            <?php else: ?><a class="btn btn-primary btn-sm" href="<?= url('student/assignments.php') ?>">Submit</a><?php endif; ?>
        </div>
        <?php endforeach; ?>
        <?php if (!$upcoming): ?><div class="empty-state">No pending assignments. 🎉</div><?php endif; ?>
    </div>

    <div class="glass-card">
        <h3 class="section-title">Announcements</h3>
        <?php foreach ($announcements as $a): ?>
        <div class="list-item">
            <div class="li-body">
                <strong><?= e($a['title']) ?></strong>
                <small><?= e($a['author']) ?> · <?= time_ago($a['published_at']) ?> — <?= e(mb_strimwidth($a['body'], 0, 90, '…')) ?></small>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if (!$announcements): ?><div class="empty-state">No announcements.</div><?php endif; ?>

        <h3 class="section-title mt-3">Upcoming Examinations</h3>
        <?php foreach ($exams as $ex): ?>
        <div class="list-item">
            <div class="li-body">
                <strong><?= e($ex['name']) ?> <span class="pill pill-blue"><?= e($ex['type']) ?></span></strong>
                <small><?= fmt_date($ex['start_date']) ?> — <?= fmt_date($ex['end_date']) ?></small>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if (!$exams): ?><div class="empty-state">No upcoming examinations.</div><?php endif; ?>
    </div>
</div>
<?php dash_footer(); ?>
