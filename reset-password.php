<?php
/** Reset password with a valid token. */
require_once __DIR__ . '/config/config.php';

if (Auth::check()) {
    redirect(url(Auth::role() . '/dashboard.php'));
}

$token  = (string)($_GET['token'] ?? $_POST['token'] ?? '');
$email  = strtolower((string)($_GET['email'] ?? $_POST['email'] ?? ''));
$errors = [];
$done   = false;

$valid = $token !== '' && $email !== '' && DB::one(
    'SELECT id FROM password_resets
     WHERE email = ? AND token = ? AND used_at IS NULL AND expires_at > NOW()',
    [$email, hash('sha256', $token)]
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::check();
    if (!$valid) {
        $errors[] = 'This reset link is invalid or has expired. Request a new one.';
    } else {
        $v = new Validator($_POST);
        $v->required('password', 'New password')->min('password', 8)
          ->required('password_confirmation', 'Confirmation');
        if ($v->passes() && $_POST['password'] !== $_POST['password_confirmation']) {
            $errors[] = 'Passwords do not match.';
        } elseif ($v->passes()) {
            DB::pdo()->beginTransaction();
            try {
                DB::run('UPDATE users SET password = ? WHERE email = ?',
                    [password_hash($_POST['password'], PASSWORD_DEFAULT), $email]);
                DB::run('UPDATE password_resets SET used_at = NOW() WHERE email = ? AND used_at IS NULL', [$email]);
                DB::pdo()->commit();
                Logger::log('auth.reset', "Password reset completed for {$email}");
                $done = true;
            } catch (Throwable $e) {
                DB::pdo()->rollBack();
                $errors[] = 'Could not reset the password. Try again.';
            }
        } else {
            $errors[] = $v->firstError();
        }
    }
}

require_once ROOT_PATH . '/resources/views/layouts/auth.php';
public_header('Reset Password', 'auth-page');
?>
<main class="auth-wrap">
    <div class="auth-card glass">
        <img src="<?= asset('images/suit-logo.svg') ?>" alt="Sarhad University logo" class="auth-logo">
        <h2>Choose a new password</h2>
        <p class="tagline">Minimum 8 characters.</p>

        <?php foreach ($errors as $err): ?><div class="toast toast-error"><?= e($err) ?></div><?php endforeach; ?>

        <?php if ($done): ?>
            <div class="toast toast-success">Password updated. You can sign in now.</div>
            <a href="<?= url('login.php') ?>" class="btn btn-primary" style="width:100%;justify-content:center">Go to Login</a>
        <?php elseif ($valid): ?>
        <form method="POST" action="" novalidate>
            <?= CSRF::field() ?>
            <input type="hidden" name="token" value="<?= e($token) ?>">
            <input type="hidden" name="email" value="<?= e($email) ?>">
            <div class="field">
                <label for="password">New Password</label>
                <input class="input" type="password" id="password" name="password" required minlength="8" autocomplete="new-password">
            </div>
            <div class="field">
                <label for="password_confirmation">Confirm Password</label>
                <input class="input" type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">Update Password</button>
        </form>
        <?php else: ?>
            <div class="toast toast-error">This reset link is invalid or has expired.</div>
            <div class="auth-links" style="justify-content:center"><a href="<?= url('forgot-password.php') ?>">Request a new link</a></div>
        <?php endif; ?>
    </div>
</main>
<?php public_footer(); ?>
