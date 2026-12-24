<?php
/** Admin — Announcements: publish, target roles/departments/courses, delete. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('admin');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::check();
    $action = $_POST['_action'] ?? '';
    if ($action === 'publish') {
        $v = new Validator($_POST);
        $v->required('title')->max('title', 180)->required('body');
        if ($v->passes()) {
            $targetRole = in_array($_POST['target_role'] ?? 'all', ['all','admin','teacher','student'], true) ? $_POST['target_role'] : 'all';
            DB::insert(
                'INSERT INTO announcements (user_id, title, body, target_role, department_id, course_id) VALUES (?,?,?,?,?,?)',
                [Auth::id(), trim($_POST['title']), trim($_POST['body']), $targetRole,
                 (int)($_POST['department_id'] ?? 0) ?: null, (int)($_POST['course_id'] ?? 0) ?: null]
            );
            // Notify targeted users
            $uids = [];
            if ($targetRole === 'all') {
                $uids = array_column(DB::all("SELECT id FROM users WHERE status='active' AND id != ?", [Auth::id()]), 'id');
            } elseif ($_POST['course_id'] ?? 0) {
                Notifier::toCourseStudents((int)$_POST['course_id'], trim($_POST['title']), 'New course announcement.', 'announcement');
                $uids = [];
            } elseif ($_POST['department_id'] ?? 0) {
                $uids = array_column(DB::all(
                    "SELECT u.id FROM users u JOIN students s ON s.user_id=u.id WHERE u.status='active' AND s.department_id=? AND ? = 'student'", [(int)$_POST['department_id'], $targetRole]), 'id');
                if ($targetRole !== 'student') {
                    $uids = array_merge($uids, array_column(DB::all("SELECT id FROM users WHERE status='active' AND id != ?", [Auth::id()]), 'id'));
                }
            } else {
                $uids = array_column(DB::all("SELECT u.id FROM users u JOIN roles r ON r.id=u.role_id WHERE r.slug=? AND u.status='active'", [$targetRole]), 'id');
            }
            if ($uids) Notifier::toUsers($uids, trim($_POST['title']), 'New announcement from the administration.', 'announcement');
            Logger::log('announcement.publish', 'Published: ' . trim($_POST['title']));
            flash('success', 'Announcement published.');
        } else {
            flash('error', $v->firstError());
        }
    } elseif ($action === 'delete') {
        DB::run('DELETE FROM announcements WHERE id = ?', [(int)$_POST['id']]);
        flash('success', 'Announcement deleted.');
    }
    redirect(url('admin/announcements.php'));
}

$announcements = DB::all(
    'SELECT a.*, u.name AS author, d.name AS dept, c.code AS course
     FROM announcements a JOIN users u ON u.id=a.user_id
     LEFT JOIN departments d ON d.id=a.department_id
     LEFT JOIN courses c ON c.id=a.course_id
     ORDER BY a.published_at DESC LIMIT 60');
$departments = DB::all('SELECT id, name FROM departments ORDER BY name');
$courses = DB::all('SELECT id, code, title FROM courses ORDER BY code');

dash_header('Announcements', 'announcements');
?>
<div class="grid grid-3">
    <div class="glass-card">
        <h3 class="section-title">Publish Announcement</h3>
        <form method="POST">
            <?= CSRF::field() ?><input type="hidden" name="_action" value="publish">
            <div class="field"><label>Title</label><input class="input" name="title" required maxlength="180"></div>
            <div class="field"><label>Message</label><textarea class="textarea" name="body" required></textarea></div>
            <div class="field"><label>Audience</label><select class="select" name="target_role">
                <option value="all">Everyone</option><option value="student">Students</option>
                <option value="teacher">Teachers</option><option value="admin">Administrators</option></select></div>
            <div class="field"><label>Department (optional)</label><select class="select" name="department_id">
                <option value="0">All</option><?php foreach ($departments as $d): ?>
                <option value="<?= $d['id'] ?>"><?= e($d['name']) ?></option><?php endforeach; ?></select></div>
            <div class="field"><label>Course (optional)</label><select class="select" name="course_id">
                <option value="0">All</option><?php foreach ($courses as $c): ?>
                <option value="<?= $c['id'] ?>"><?= e($c['code'] . ' — ' . $c['title']) ?></option><?php endforeach; ?></select></div>
            <button class="btn btn-primary" type="submit">Publish</button>
        </form>
    </div>

    <div class="glass-card" style="grid-column: span 2;">
        <h3 class="section-title">Published Announcements</h3>
        <?php foreach ($announcements as $a): ?>
        <div class="list-item">
            <div class="li-body">
                <strong><?= e($a['title']) ?> <span class="pill pill-blue"><?= e($a['target_role']) ?></span>
                    <?php if ($a['dept']): ?><span class="pill pill-grey"><?= e($a['dept']) ?></span><?php endif; ?>
                    <?php if ($a['course']): ?><span class="pill pill-grey"><?= e($a['course']) ?></span><?php endif; ?></strong>
                <small><?= e($a['author']) ?> · <?= time_ago($a['published_at']) ?> — <?= e(mb_strimwidth($a['body'], 0, 140, '…')) ?></small>
            </div>
            <form method="POST" data-confirm="Delete this announcement?"><?= CSRF::field() ?>
                <input type="hidden" name="_action" value="delete"><input type="hidden" name="id" value="<?= $a['id'] ?>">
                <button class="btn btn-danger btn-sm" type="submit">Delete</button></form>
        </div>
        <?php endforeach; ?>
        <?php if (!$announcements): ?><div class="empty-state">No announcements yet.</div><?php endif; ?>
    </div>
</div>
<?php dash_footer(); ?>
