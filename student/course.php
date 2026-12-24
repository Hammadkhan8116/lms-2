<?php
/** Student — single course: info, teacher, materials, assignments, announcements, schedule. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('student');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$profile = Auth::profile();
$sid = (int)$profile['id'];
$courseId = q_int('id');

$enrolled = DB::count("course_enrollments", "course_id = ? AND student_id = ? AND status = 'enrolled'", [$courseId, $sid]);
if (!$enrolled) { http_response_code(403); exit('You are not enrolled in this course.'); }

$course = DB::one('SELECT c.*, d.name AS dept, s.name AS semester FROM courses c
    LEFT JOIN departments d ON d.id=c.department_id LEFT JOIN semesters s ON s.id=c.semester_id WHERE c.id = ?', [$courseId]);
$teacher = DB::one(
    'SELECT u.name, t.designation, t.qualification FROM teacher_courses tc
     JOIN teachers t ON t.id=tc.teacher_id JOIN users u ON u.id=t.user_id
     WHERE tc.course_id = ? ORDER BY tc.is_primary DESC LIMIT 1', [$courseId]);
$materials = DB::all('SELECT * FROM course_materials WHERE course_id = ? ORDER BY created_at DESC', [$courseId]);
$assignments = DB::all(
    'SELECT a.*, s.id AS sub_id, s.marks, s.status AS sub_status, s.feedback
     FROM assignments a LEFT JOIN assignment_submissions s ON s.assignment_id=a.id AND s.student_id=?
     WHERE a.course_id = ? ORDER BY a.due_date DESC', [$sid, $courseId]);
$announcements = DB::all('SELECT * FROM course_announcements WHERE course_id = ? ORDER BY created_at DESC', [$courseId]);
$schedule = DB::all(
    'SELECT t.*, cl.name AS room_name, cl.code AS room_code FROM timetable t
     LEFT JOIN classrooms cl ON cl.id=t.classroom_id WHERE t.course_id=? ORDER BY t.day_of_week, t.start_time', [$courseId]);
$days = [1=>'Monday',2=>'Tuesday',3=>'Wednesday',4=>'Thursday',5=>'Friday',6=>'Saturday',7=>'Sunday'];
$tab = $_GET['tab'] ?? 'materials';

dash_header($course['code'] . ' — ' . $course['title'], 'courses');
?>
<p class="muted mb-2"><a href="<?= url('student/courses.php') ?>">← My Courses</a> · <?= e($course['semester'] ?? '') ?> · <?= (int)$course['credit_hours'] ?> credit hours</p>

<div class="grid grid-2 mb-3">
    <div class="glass-card">
        <h3 class="section-title">Course Information</h3>
        <dl class="kv">
            <dt>Code</dt><dd><?= e($course['code']) ?></dd>
            <dt>Department</dt><dd><?= e($course['dept'] ?? '—') ?></dd>
            <dt>Semester</dt><dd><?= e($course['semester'] ?? '—') ?></dd>
            <dt>Credit Hours</dt><dd><?= (int)$course['credit_hours'] ?></dd>
            <dt>Description</dt><dd><?= e($course['description'] ?? '—') ?></dd>
        </dl>
    </div>
    <div class="glass-card">
        <h3 class="section-title">Teacher</h3>
        <?php if ($teacher): ?>
        <div class="flex">
            <span class="avatar" style="width:52px;height:52px;font-size:1.3rem"><?= e(strtoupper(substr($teacher['name'],0,1))) ?></span>
            <div><strong><?= e($teacher['name']) ?></strong><br>
                <small class="muted"><?= e($teacher['designation'] ?? '') ?><?= $teacher['qualification'] ? ' · ' . e($teacher['qualification']) : '' ?></small></div>
        </div>
        <?php else: ?><div class="empty-state">Teacher not assigned yet.</div><?php endif; ?>
    </div>
</div>

<div class="toolbar">
    <div class="flex" style="flex-wrap:wrap">
        <?php foreach (['materials'=>'Materials','assignments'=>'Assignments','announcements'=>'Announcements','schedule'=>'Schedule'] as $slug=>$label): ?>
        <a class="btn btn-sm <?= $tab===$slug?'btn-primary':'btn-ghost' ?>" href="?id=<?= $courseId ?>&tab=<?= $slug ?>"><?= $label ?></a>
        <?php endforeach; ?>
    </div>
</div>

<?php if ($tab === 'materials'): ?>
<div class="glass-card">
    <h3 class="section-title">Study Materials</h3>
    <?php foreach ($materials as $m): ?>
    <div class="list-item">
        <div class="li-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg></div>
        <div class="li-body">
            <strong><?= e($m['title']) ?></strong>
            <small><?= e($m['file_name']) ?> · <?= format_bytes((int)$m['file_size']) ?> · <?= time_ago($m['created_at']) ?>
                <?= $m['description'] ? ' — ' . e($m['description']) : '' ?></small>
        </div>
        <a class="btn btn-primary btn-sm" href="<?= url('download.php?type=material&id=' . $m['id']) ?>">Download</a>
    </div>
    <?php endforeach; ?>
    <?php if (!$materials): ?><div class="empty-state">No materials uploaded yet.</div><?php endif; ?>
</div>

<?php elseif ($tab === 'assignments'): ?>
<div class="glass-card">
    <h3 class="section-title">Assignments</h3>
    <?php foreach ($assignments as $a): ?>
    <div class="list-item">
        <div class="li-body">
            <strong><?= e($a['title']) ?> <span class="pill pill-grey">max <?= e($a['max_marks']) ?></span></strong>
            <small>Due <?= fmt_datetime($a['due_date']) ?>
                <?php if ($a['sub_status'] === 'evaluated'): ?> · Marks: <?= e($a['marks']) ?>/<?= e($a['max_marks']) ?>
                    <?= $a['feedback'] ? ' · Feedback: ' . e($a['feedback']) : '' ?>
                <?php elseif ($a['sub_id']): ?> · submitted <?= fmt_datetime(DB::one('SELECT submitted_at FROM assignment_submissions WHERE id=?', [$a['sub_id']])['submitted_at']) ?>
                <?php endif; ?></small>
        </div>
        <?php if ($a['attachment_path']): ?>
        <a class="btn btn-ghost btn-sm" href="<?= url('download.php?type=assignment&id=' . $a['id']) ?>">Attachment</a>
        <?php endif; ?>
        <?php if (!$a['sub_id']): ?>
        <a class="btn btn-primary btn-sm" href="<?= url('student/assignments.php#submit-' . $a['id']) ?>">Submit</a>
        <?php else: ?>
        <span class="pill <?= $a['sub_status']==='evaluated'?'pill-green':($a['sub_status']==='late'?'pill-amber':'pill-blue') ?>"><?= e($a['sub_status']) ?></span>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
    <?php if (!$assignments): ?><div class="empty-state">No assignments for this course.</div><?php endif; ?>
</div>

<?php elseif ($tab === 'announcements'): ?>
<div class="glass-card">
    <h3 class="section-title">Course Announcements</h3>
    <?php foreach ($announcements as $a): ?>
    <div class="list-item">
        <div class="li-body"><strong><?= e($a['title']) ?></strong>
            <small><?= e($a['body']) ?> · <?= time_ago($a['created_at']) ?></small></div>
    </div>
    <?php endforeach; ?>
    <?php if (!$announcements): ?><div class="empty-state">No announcements.</div><?php endif; ?>
</div>

<?php else: ?>
<div class="glass-card">
    <h3 class="section-title">Class Schedule</h3>
    <div class="table-wrap"><table class="data-table">
        <thead><tr><th>Day</th><th>Time</th><th>Room</th></tr></thead>
        <tbody>
        <?php foreach ($schedule as $t): ?>
        <tr><td><?= e($days[$t['day_of_week']] ?? $t['day_of_week']) ?></td>
            <td><?= e(substr($t['start_time'],0,5) . ' – ' . substr($t['end_time'],0,5)) ?></td>
            <td><?= e(($t['room_name'] ?? '') . ($t['room_code'] ? ' (' . $t['room_code'] . ')' : '')) ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$schedule): ?><tr><td colspan="3"><div class="empty-state">No schedule entries.</div></td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div>
<?php endif; ?>
<?php dash_footer(); ?>
