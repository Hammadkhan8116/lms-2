<?php
/** Student — notifications center with read/unread and preferences. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('student');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::check();
    $action = $_POST['_action'] ?? '';
    if ($action === 'read') {
        DB::run('UPDATE notifications SET is_read = 1, read_at = NOW() WHERE id = ? AND user_id = ?',
            [(int)$_POST['id'], Auth::id()]);
    } elseif ($action === 'read_all') {
        DB::run('UPDATE notifications SET is_read = 1, read_at = NOW() WHERE user_id = ? AND is_read = 0', [Auth::id()]);
        flash('success', 'All notifications marked as read.');
    } elseif ($action === 'preferences') {
        foreach (['assignment','material','announcement','result','general'] as $type) {
            DB::run(
                'INSERT INTO notification_preferences (user_id, notification_type, enabled) VALUES (?,?,?)
                 ON DUPLICATE KEY UPDATE enabled = VALUES(enabled)',
                [Auth::id(), $type, isset($_POST[$type]) ? 1 : 0]
            );
        }
        flash('success', 'Notification preferences saved.');
    }
    redirect(url('student/notifications.php'));
}

$notifications = DB::all('SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 60', [Auth::id()]);
$prefs = [];
foreach (DB::all('SELECT * FROM notification_preferences WHERE user_id = ?', [Auth::id()]) as $p) {
    $prefs[$p['notification_type']] = (bool)$p['enabled'];
}

dash_header('Notifications', 'notifications');
?>
<div class="grid grid-3">
    <div class="glass-card" style="grid-column: span 2;">
        <div class="flex-between mb-2">
            <h3 class="section-title" style="margin:0">All Notifications</h3>
            <form method="POST"><?= CSRF::field() ?><input type="hidden" name="_action" value="read_all">
                <button class="btn btn-ghost btn-sm" type="submit">Mark all read</button></form>
        </div>
        <?php foreach ($notifications as $n): ?>
        <form method="POST" class="notif-item <?= $n['is_read'] ? '' : 'unread' ?>" style="width:100%;border:none;background:none;text-align:left;cursor:pointer">
            <?= CSRF::field() ?><input type="hidden" name="_action" value="read"><input type="hidden" name="id" value="<?= $n['id'] ?>">
            <div class="li-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg></div>
            <div class="li-body">
                <strong><?= e($n['title']) ?></strong>
                <small><?= e($n['body']) ?> · <span class="muted"><?= time_ago($n['created_at']) ?></span></small>
            </div>
            <button type="submit" class="btn btn-ghost btn-sm">Mark read</button>
        </form>
        <?php endforeach; ?>
        <?php if (!$notifications): ?><div class="empty-state">No notifications yet.</div><?php endif; ?>
    </div>

    <div class="glass-card">
        <h3 class="section-title">Notification Preferences</h3>
        <form method="POST">
            <?= CSRF::field() ?><input type="hidden" name="_action" value="preferences">
            <?php foreach (['assignment'=>'Assignments','material'=>'New materials','announcement'=>'Announcements','result'=>'Results','general'=>'General'] as $type=>$label): ?>
            <label class="flex" style="justify-content:space-between;border-bottom:1px solid rgba(120,150,200,.14);padding:10px 0">
                <span><?= $label ?></span>
                <input type="checkbox" name="<?= $type ?>" <?= ($prefs[$type] ?? true) ? 'checked' : '' ?>>
            </label>
            <?php endforeach; ?>
            <button class="btn btn-primary mt-2" type="submit">Save Preferences</button>
        </form>
    </div>
</div>
<?php dash_footer(); ?>
