<?php
/** Teacher dashboard — assigned courses, students, pending work, recent submissions. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('teacher');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$teacher = Auth::profile();
if (!$teacher) { exit('No teacher profile is linked to your account. Contact the administrator.'); }
$tid = (int)$teacher['id'];

$courses = DB::all(
    'SELECT c.*, s.name AS semester,
        (SELECT COUNT(*) FROM course_enrollments e WHERE e.course_id=c.id AND e.status="enrolled") AS students
     FROM teacher_courses tc JOIN courses c ON c.id=tc.course_id
     LEFT JOIN semesters s ON s.id = tc.semester_id
     WHERE tc.teacher_id = ? AND c.status != "archived" ORDER BY c.code', [$tid]);

$totalStudents = DB::count(
    'course_enrollments', "course_id IN (SELECT course_id FROM teacher_courses WHERE teacher_id = ?) AND status = 'enrolled'", [$tid]);

$pendingAssignments = DB::all(
    "SELECT a.id, a.title, a.due_date, c.code,
        (SELECT COUNT(*) FROM assignment_submissions s WHERE s.assignment_id=a.id AND s.status != 'evaluated') AS unevaluated
     FROM assignments a JOIN courses c ON c.id=a.course_id
     WHERE a.teacher_id = ? AND a.due_date > NOW() - INTERVAL 30 DAY
     ORDER BY a.due_date LIMIT 6", [$tid]);

$recentSubs = DB::all(
    'SELECT s.id, s.file_name, s.submitted_at, s.status, st.student_no, u.name AS student, a.title AS assignment, c.code
     FROM assignment_submissions s
     JOIN students st ON st.id=s.student_id JOIN users u ON u.id=st.user_id
     JOIN assignments a ON a.id=s.assignment_id JOIN courses c ON c.id=a.course_id
     JOIN teacher_courses tc ON tc.course_id = a.course_id AND tc.teacher_id = ?
     ORDER BY s.submitted_at DESC LIMIT 6', [$tid]);

$attSummary = DB::one(
    "SELECT COUNT(DISTINCT ase.id) AS sessions, COUNT(a.id) AS marks,
        SUM(a.status='present') AS present
     FROM attendance_sessions ase LEFT JOIN attendance a ON a.session_id = ase.id
     WHERE ase.teacher_id = ?", [$tid]);

$notifications = DB::all('SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 5', [Auth::id()]);
$totalAssignments = DB::count('assignments', 'teacher_id = ?', [$tid]);

dash_header('Teacher Dashboard', 'dashboard');
?>
<div class="grid grid-4">
    <div class="glass-card stat-card"><div class="stat-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg></div>
        <div><div class="stat-value" data-count="<?= count($courses) ?>">0</div><div class="stat-label">Assigned Courses</div></div></div>
    <div class="glass-card stat-card"><div class="stat-icon" style="background:linear-gradient(135deg,#18A058,#3CCB7F)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/></svg></div>
        <div><div class="stat-value" data-count="<?= $totalStudents ?>">0</div><div class="stat-label">Enrolled Students</div></div></div>
    <div class="glass-card stat-card"><div class="stat-icon" style="background:linear-gradient(135deg,#F0A020,#FFC95C)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/></svg></div>
        <div><div class="stat-value" data-count="<?= $totalAssignments ?>">0</div><div class="stat-label">Assignments Created</div></div></div>
    <div class="glass-card stat-card"><div class="stat-icon" style="background:linear-gradient(135deg,#7C5CFF,#A78BFA)"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
        <div><div class="stat-value" data-count="<?= (int)$attSummary['sessions'] ?>">0</div><div class="stat-label">Attendance Sessions</div></div></div>
</div>

<h3 class="section-title mt-3">My Courses</h3>
<div class="grid grid-3">
    <?php foreach ($courses as $c): ?>
    <a href="<?= url('teacher/course.php?id=' . $c['id']) ?>" class="glass-card course-card" style="text-decoration:none;color:inherit">
        <span class="course-code"><?= e($c['code']) ?></span>
        <h3><?= e($c['title']) ?></h3>
        <p><?= e($c['semester'] ?? '') ?></p>
        <div class="flex-between mt-2">
            <span class="pill pill-blue"><?= (int)$c['students'] ?> students</span>
            <span class="pill pill-grey"><?= (int)$c['credit_hours'] ?> cr. hrs</span>
        </div>
    </a>
    <?php endforeach; ?>
    <?php if (!$courses): ?><div class="glass-card"><div class="empty-state">No courses assigned yet. Contact the administration.</div></div><?php endif; ?>
</div>

<div class="grid grid-2 mt-3">
    <div class="glass-card">
        <h3 class="section-title">Pending Assignments</h3>
        <?php foreach ($pendingAssignments as $a): ?>
        <div class="list-item">
            <div class="li-body">
                <strong><?= e($a['title']) ?> <span class="pill pill-grey"><?= e($a['code']) ?></span></strong>
                <small>Due <?= fmt_datetime($a['due_date']) ?> · <?= (int)$a['unevaluated'] ?> unevaluated submission(s)</small>
            </div>
            <a class="btn btn-ghost btn-sm" href="<?= url('teacher/assignments.php') ?>">Manage</a>
        </div>
        <?php endforeach; ?>
        <?php if (!$pendingAssignments): ?><div class="empty-state">No pending assignments.</div><?php endif; ?>
        <a class="btn btn-primary btn-sm mt-2" href="<?= url('teacher/assignments.php') ?>">All Assignments</a>
    </div>

    <div class="glass-card">
        <h3 class="section-title">Recent Submissions</h3>
        <?php foreach ($recentSubs as $s): ?>
        <div class="list-item">
            <div class="li-body">
                <strong><?= e($s['student']) ?> <span class="pill pill-grey"><?= e($s['code']) ?></span></strong>
                <small><?= e($s['assignment']) ?> · <?= time_ago($s['submitted_at']) ?></small>
            </div>
            <span class="pill <?= $s['status']==='evaluated'?'pill-green':($s['status']==='late'?'pill-amber':'pill-blue') ?>"><?= e($s['status']) ?></span>
        </div>
        <?php endforeach; ?>
        <?php if (!$recentSubs): ?><div class="empty-state">No submissions yet.</div><?php endif; ?>

        <h3 class="section-title mt-3">Notifications</h3>
        <?php foreach ($notifications as $n): ?>
        <div class="list-item">
            <div class="li-body"><strong><?= e($n['title']) ?></strong><small><?= e(mb_strimwidth((string)$n['body'], 0, 90, '…')) ?> · <?= time_ago($n['created_at']) ?></small></div>
        </div>
        <?php endforeach; ?>
        <?php if (!$notifications): ?><div class="empty-state">No notifications.</div><?php endif; ?>
    </div>
</div>
<?php dash_footer(); ?>
