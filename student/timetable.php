<?php
/** Student — weekly timetable grid for enrolled courses. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('student');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$profile = Auth::profile();
$sid = (int)$profile['id'];

$slots = DB::all(
    "SELECT t.day_of_week, t.start_time, t.end_time, c.code, c.title,
            cl.name AS room_name, cl.code AS room_code, u.name AS teacher
     FROM course_enrollments e
     JOIN timetable t ON t.course_id = e.course_id
     JOIN courses c ON c.id = t.course_id
     LEFT JOIN classrooms cl ON cl.id = t.classroom_id
     LEFT JOIN teachers te ON te.id = t.teacher_id
     LEFT JOIN users u ON u.id = te.user_id
     WHERE e.student_id = ? AND e.status='enrolled'
     ORDER BY t.day_of_week, t.start_time", [$sid]);

$days = [1=>'Monday',2=>'Tuesday',3=>'Wednesday',4=>'Thursday',5=>'Friday'];
// Group times
$times = [];
foreach ($slots as $s) { $times[$s['start_time'] . '-' . $s['end_time']] = [$s['start_time'], $s['end_time']]; }
ksort($times);
$grid = [];
foreach ($slots as $s) { $grid[$s['day_of_week']][$s['start_time'] . '-' . $s['end_time']][] = $s; }

dash_header('Weekly Timetable', 'timetable');
?>
<div class="glass-card">
    <?php if ($slots): ?>
    <div class="table-wrap">
    <div class="timetable-grid">
        <div class="tt-head">Time</div>
        <?php foreach ($days as $d): ?><div class="tt-head"><?= $d ?></div><?php endforeach; ?>
        <?php foreach ($times as $key => [$st, $en]): ?>
        <div class="tt-time"><?= substr($st,0,5) ?>–<?= substr($en,0,5) ?></div>
        <?php foreach ($days as $dnum => $dname): ?>
        <div class="tt-cell">
            <?php foreach (($grid[$dnum][$key] ?? []) as $cell): ?>
            <div class="tt-slot">
                <strong><?= e($cell['code']) ?></strong>
                <?= e($cell['room_code'] ?: ($cell['room_name'] ?? '')) ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endforeach; ?>
        <?php endforeach; ?>
    </div>
    </div>
    <div class="legend mt-2">
        <?php foreach ($slots as $s): $legend[$s['code']] = e($s['code'] . ' — ' . $s['title'] . ' (' . ($s['teacher'] ?? 'TBA') . ')'); ?>
        <?php endforeach; ?>
        <?php foreach (array_unique($legend ?? []) as $l): ?><span style="--c:#1769D2"><?= $l ?></span><?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="empty-state">No timetable entries for your enrolled courses.</div>
    <?php endif; ?>
</div>
<?php dash_footer(); ?>
