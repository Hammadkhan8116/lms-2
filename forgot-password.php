<?php
/** Forgot password — creates a reset token and e-mails (or logs) the link. */
require_once __DIR__ . '/config/config.php';

if (Auth::check()) {
    redirect(url(Auth::role() . '/dashboard.php'));
}

$done = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::check();
    $v = new Validator($_POST);
    $v->required('email', 'Email')->email('email');
    if ($v->passes()) {
        $email = strtolower(trim($_POST['email']));
        $user = DB::one('SELECT id FROM users WHERE email = ?', [$email]);
        // Always show the same message to avoid account enumeration.
        if ($user) {
            $token = bin2hex(random_bytes(32));
            DB::run('UPDATE password_resets SET used_at = NOW() WHERE email = ? AND used_at IS NULL', [$email]);
            DB::insert(
                'INSERT INTO password_resets (email, token, expires_at) VALUES (?,?, DATE_ADD(NOW(), INTERVAL 1 HOUR))',
                [$email, hash('sha256', $token)]
            );
            $link = url('reset-password.php?token=' . $token . '&email=' . urlencode($email));
            Mailer::send($email, 'SUIT LMS Password Reset',
                "Assalam-o-Alaikum,\n\nA password reset was requested for your SUIT LMS account.\n\nReset link (valid 1 hour):\n{$link}\n\nIf you did not request this, ignore this message.");
            Logger::log('auth.reset_request', "Password reset requested for {$email}");
        }
        $done = true;
    }
}

require_once ROOT_PATH . '/resources/views/layouts/auth.php';
public_header('Forgot Password', 'auth-page');
?>
<main class="auth-wrap">
    <div class="auth-card glass">
        <img src="<?= asset('images/suit-logo.svg') ?>" alt="Sarhad University logo" class="auth-logo">
        <h2>Reset your password</h2>
        <p class="tagline">Enter your university email and we will send a reset link.</p>

        <?php if ($done): ?>
            <div class="toast toast-success">If that email exists, a reset link has been sent. Check storage/logs/mail.log when running with the default log mail driver.</div>
            <div class="auth-links" style="justify-content:center"><a href="<?= url('login.php') ?>">← Back to login</a></div>
        <?php else: ?>
        <form method="POST" action="" novalidate>
            <?= CSRF::field() ?>
            <div class="field">
                <label for="email">University Email</label>
                <input class="input" type="email" id="email" name="email" required autofocus placeholder="name@suit.edu.pk">
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">Send Reset Link</button>
        </form>
        <div class="auth-links"><a href="<?= url('login.php') ?>">← Back to login</a></div>
        <?php endif; ?>
    </div>
</main>
<?php public_footer(); ?>
