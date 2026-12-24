<?php
/** Teacher — profile management & password change (shared pattern). */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('teacher');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

$profile = Auth::profile();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::check();
    $action = $_POST['_action'] ?? '';
    if ($action === 'update_profile') {
        $v = new Validator($_POST);
        $v->required('name')->required('phone');
        if ($v->passes()) {
            DB::run('UPDATE users SET name = ?, phone = ? WHERE id = ?',
                [trim($_POST['name']), trim($_POST['phone']), Auth::id()]);
            Logger::log('profile.update', 'Teacher updated profile');
            Auth::refresh();
            flash('success', 'Profile updated.');
        } else { flash('error', $v->firstError()); }
    } elseif ($action === 'change_password') {
        $v = new Validator($_POST);
        $v->required('current_password')->required('password')->min('password', 8)
          ->required('password_confirmation');
        $user = DB::one('SELECT password FROM users WHERE id = ?', [Auth::id()]);
        if (!password_verify($_POST['current_password'], $user['password'])) {
            flash('error', 'Current password is incorrect.');
        } elseif ($_POST['password'] !== $_POST['password_confirmation']) {
            flash('error', 'New passwords do not match.');
        } elseif ($v->passes()) {
            DB::run('UPDATE users SET password = ? WHERE id = ?',
                [password_hash($_POST['password'], PASSWORD_DEFAULT), Auth::id()]);
            Logger::log('password.change', 'Teacher changed password');
            flash('success', 'Password changed.');
        } else { flash('error', $v->firstError()); }
    }
    redirect(url('teacher/profile.php'));
}

dash_header('My Profile', 'dashboard');
?>
<div class="grid grid-2">
    <div class="glass-card">
        <h3 class="section-title">Profile Information</h3>
        <dl class="kv mb-3">
            <dt>Employee No</dt><dd><?= e($profile['employee_no'] ?? '—') ?></dd>
            <dt>Designation</dt><dd><?= e($profile['designation'] ?? '—') ?></dd>
            <dt>Qualification</dt><dd><?= e($profile['qualification'] ?? '—') ?></dd>
            <dt>Department</dt><dd><?= e($profile['department_name'] ?? '—') ?></dd>
            <dt>Joined</dt><dd><?= fmt_date($profile['joining_date'] ?? null) ?></dd>
        </dl>
        <form method="POST">
            <?= CSRF::field() ?><input type="hidden" name="_action" value="update_profile">
            <div class="field"><label>Full Name</label><input class="input" name="name" required value="<?= e(Auth::user()['name']) ?>"></div>
            <div class="field"><label>Phone</label><input class="input" name="phone" required value="<?= e(Auth::user()['phone'] ?? '') ?>"></div>
            <div class="field"><label>Email</label><input class="input" value="<?= e(Auth::user()['email']) ?>" disabled></div>
            <button class="btn btn-primary" type="submit">Save Profile</button>
        </form>
    </div>

    <div class="glass-card">
        <h3 class="section-title">Change Password</h3>
        <form method="POST">
            <?= CSRF::field() ?><input type="hidden" name="_action" value="change_password">
            <div class="field"><label>Current Password</label><input class="input" type="password" name="current_password" required autocomplete="current-password"></div>
            <div class="field"><label>New Password (min 8 chars)</label><input class="input" type="password" name="password" required minlength="8" autocomplete="new-password"></div>
            <div class="field"><label>Confirm New Password</label><input class="input" type="password" name="password_confirmation" required autocomplete="new-password"></div>
            <button class="btn btn-primary" type="submit">Change Password</button>
        </form>
    </div>
</div>
<?php dash_footer(); ?>
