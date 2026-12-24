<?php
/** Public / auth page layout (landing page, login, password reset). */

function public_header(string $title, string $bodyClass = ''): void
{
    ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="<?= e(CSRF::token()) ?>">
<title><?= e($title) ?> · <?= e(setting('app_name', 'SUIT LMS')) ?></title>
<link rel="icon" href="<?= asset('images/suit-logo-small.png') ?>">
<link rel="stylesheet" href="<?= asset('css/style.css') ?>">
<script>document.documentElement.dataset.theme = localStorage.getItem('suit-theme') || 'light';</script>
</head>
<body class="public-body <?= e($bodyClass) ?>">
<div class="bg-orbs" aria-hidden="true"><span></span><span></span><span></span></div>
<div class="float-symbols" aria-hidden="true">
    <svg class="fs" style="--x:8%;  --d:0s;   --t:22s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M12 3L2 8l10 5 10-5-10-5zm-6 8.5V16c0 1.66 2.69 3 6 3s6-1.34 6-3v-4.5M22 8v6"/></svg>
    <svg class="fs" style="--x:82%; --d:3s;   --t:26s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
    <svg class="fs" style="--x:18%; --d:7s;   --t:30s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M4 19.5A2.5 2.5 0 016.5 17H20M4 19.5A2.5 2.5 0 006.5 22H20V2H6.5A2.5 2.5 0 004 4.5v15z"/></svg>
    <svg class="fs" style="--x:68%; --d:11s;  --t:24s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><circle cx="12" cy="12" r="9"/><path d="M15.5 8.5l-2 5-5 2 2-5 5-2z"/></svg>
    <svg class="fs" style="--x:45%; --d:5s;   --t:28s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
    <svg class="fs" style="--x:90%; --d:9s;   --t:20s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M12 2l2.4 7.2H22l-6 4.6 2.3 7.2-6.3-4.5-6.3 4.5L8 13.8 2 9.2h7.6L12 2z"/></svg>
    <svg class="fs" style="--x:28%; --d:13s;  --t:32s" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2M5 21H3M9 7h6m-6 4h6m-6 4h4"/></svg>
</div>
    <?php
}

function public_footer(): void
{
    ?>
<footer class="public-footer glass">
    <img src="<?= asset('images/suit-logo.svg') ?>" alt="Sarhad University logo" class="footer-logo">
    <p><?= e(setting('university_name', 'Sarhad University of Science & Information Technology')) ?> · Mardan, Khyber Pakhtunkhwa, Pakistan</p>
    <p class="muted">© <?= date('Y') ?> <?= e(setting('app_name', 'SUIT LMS')) ?> — <em><?= e(setting('tagline', 'Learn. Connect. Achieve.')) ?></em></p>
</footer>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
<?php
}
