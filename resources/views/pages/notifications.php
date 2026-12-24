<?php
/** Shared notifications center for all roles. Expects Auth::check(). */
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::check();
    if (($_POST['_action'] ?? '') === 'read') {
        DB::run('UPDATE notifications SET is_read = 1, read_at = NOW() WHERE id = ? AND user_id = ?',
            [(int)$_POST['id'], Auth::id()]);
    } elseif (($_POST['_action'] ?? '') === 'read_all') {
        DB::run('UPDATE notifications SET is_read = 1, read_at = NOW() WHERE user_id = ? AND is_read = 0', [Auth::id()]);
        flash('success', 'All notifications marked as read.');
    }
    redirect(url(Auth::role() . '/notifications.php'));
}

$notifications = DB::all('SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 60', [Auth::id()]);

dash_header('Notifications', 'dashboard');
?>
<div class="glass-card">
    <div class="flex-between mb-2">
        <h3 class="section-title" style="margin:0">All Notifications</h3>
        <form method="POST"><?= CSRF::field() ?><input type="hidden" name="_action" value="read_all">
            <button class="btn btn-ghost btn-sm" type="submit">Mark all read</button></form>
    </div>
    <?php foreach ($notifications as $n): ?>
    <div class="notif-item <?= $n['is_read'] ? '' : 'unread' ?>">
        <div class="li-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg></div>
        <div class="li-body">
            <strong><?= e($n['title']) ?></strong>
            <small><?= e($n['body']) ?> · <span class="muted"><?= time_ago($n['created_at']) ?></span></small>
        </div>
        <?php if (!$n['is_read']): ?>
        <form method="POST"><?= CSRF::field() ?><input type="hidden" name="_action" value="read">
            <input type="hidden" name="id" value="<?= $n['id'] ?>">
            <button class="btn btn-ghost btn-sm" type="submit">Mark read</button></form>
        <?php endif; ?>
    </div>
    <?php endforeach; ?>
    <?php if (!$notifications): ?><div class="empty-state">No notifications yet.</div><?php endif; ?>
</div>
<?php dash_footer(); ?>
