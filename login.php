
<?php
/** Login page with throttling, role-based redirect. */
require_once __DIR__ . '/config/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (Auth::check()) {
    redirect(url(Auth::role() . '/dashboard.php'));
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $v = new Validator($_POST);
    $v->required('email', 'Email')->email('email')->required('password', 'Password');

    if ($v->passes()) {
        $user = Auth::attempt($_POST['email'], $_POST['password']);

        if ($user) {
            clear_old();
            redirect(url($user['role_slug'] . '/dashboard.php'));
        }

        if (empty($_SESSION['_flash'])) {
            $errors[] = 'Invalid credentials or account deactivated.';
        }

        set_old(['email' => $_POST['email']]);
    } else {
        $errors[] = $v->firstError();
        set_old(['email' => $_POST['email']]);
    }
}

require_once ROOT_PATH . '/resources/views/layouts/auth.php';
public_header('Sign In', 'auth-page');
?>

<main class="auth-wrap">
    <div class="auth-card glass">
        <img src="<?= asset('images/suit-logo.svg') ?>" alt="Sarhad University logo" class="auth-logo">

        <h2><?= e(setting('app_name', 'SUIT LMS')) ?></h2>
        <p class="tagline"><?= e(setting('tagline', 'Learn. Connect. Achieve.')) ?></p>

        <?php foreach (flashes() as $f): ?>
            <div class="toast toast-<?= e($f['type']) ?>">
                <?= e($f['message']) ?>
            </div>
        <?php endforeach; ?>

        <?php foreach ($errors as $err): ?>
            <div class="toast toast-error"><?= e($err) ?></div>
        <?php endforeach; ?>

        <form method="POST" action="" novalidate>

            <div class="field">
                <label for="email">University Email</label>
                <input
                    class="input"
                    type="email"
                    id="email"
                    name="email"
                    value="<?= old('email') ?>"
                    placeholder="name@suit.edu.pk"
                    required
                    autofocus
                    autocomplete="username"
                >
            </div>

            <div class="field">
                <label for="password">Password</label>
                <input
                    class="input"
                    type="password"
                    id="password"
                    name="password"
                    placeholder="••••••••"
                    required
                    autocomplete="current-password"
                >
            </div>

            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center">
                Sign In
            </button>
        </form>

        <div class="auth-links">
            <a href="<?= url('forgot-password.php') ?>">Forgot password?</a>
            <a href="<?= url('index.php') ?>">← Back to home</a>
        </div>

        <div class="credential-hint">
            <strong>Seed accounts</strong> (change after first login):<br>
            Admin — admin@suit.edu.pk / Admin@123<br>
            Teacher — teacher@suit.edu.pk / Teacher@123 ·
            Student — student@suit.edu.pk / Student@123
        </div>
    </div>
</main>

<?php public_footer(); ?>
