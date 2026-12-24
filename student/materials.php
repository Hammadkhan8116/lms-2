<?php
/** Student — all study materials across enrolled courses, with recent-first ordering. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('student');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$profile = Auth::profile();
$sid = (int)$profile['id'];

$materials = DB::all(
    "SELECT m.*, c.code, c.title AS course, u.name AS teacher
     FROM course_materials m
     JOIN courses c ON c.id = m.course_id
     JOIN course_enrollments e ON e.course_id = m.course_id AND e.status='enrolled' AND e.student_id = ?
     LEFT JOIN teachers t ON t.id = m.teacher_id
     LEFT JOIN users u ON u.id = t.user_id
     ORDER BY m.created_at DESC LIMIT 100", [$sid]);

dash_header('Study Materials', 'materials');
?>
<div class="glass-card">
    <div class="table-wrap"><table class="data-table">
        <thead><tr><th>Title</th><th>Course</th><th>File</th><th>Size</th><th>Uploaded</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($materials as $m): ?>
        <tr>
            <td><strong><?= e($m['title']) ?></strong><br><small class="muted"><?= e($m['description'] ?? '') ?></small></td>
            <td><span class="pill pill-blue"><?= e($m['code']) ?></span></td>
            <td class="muted"><?= e($m['file_name']) ?></td>
            <td class="muted"><?= format_bytes((int)$m['file_size']) ?></td>
            <td class="muted"><?= time_ago($m['created_at']) ?></td>
            <td><a class="btn btn-primary btn-sm" href="<?= url('download.php?type=material&id=' . $m['id']) ?>">Download</a></td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$materials): ?><tr><td colspan="6"><div class="empty-state">No materials available yet.</div></td></tr><?php endif; ?>
        </tbody>
    </table></div>
</div>
<?php dash_footer(); ?>
