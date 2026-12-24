<?php
/** Friendly 404 page. */
http_response_code(404);
require_once __DIR__ . '/config/config.php';
require_once ROOT_PATH . '/resources/views/layouts/auth.php';
public_header('Page Not Found');
?>
<main class="auth-wrap">
    <div class="auth-card glass" style="text-align:center">
        <img src="<?= asset('images/suit-logo.svg') ?>" alt="SUIT logo" class="auth-logo">
        <h2 style="font-size:3rem" class="grad-text">404</h2>
        <p class="lead muted">This page does not exist or has been moved.</p>
        <div class="flex" style="justify-content:center;margin-top:16px">
            <a href="<?= url('index.php') ?>" class="btn btn-primary">Go Home</a>
            <?php if (Auth::check()): ?>
            <a href="<?= url(Auth::role() . '/dashboard.php') ?>" class="btn btn-ghost">My Dashboard</a>
            <?php else: ?>
            <a href="<?= url('login.php') ?>" class="btn btn-ghost">Sign In</a>
            <?php endif; ?>
        </div>
    </div>
</main>
<?php public_footer(); ?>
