<?php
/**
 * Authenticated dashboard layout: glass sidebar + topbar + content.
 * Role pages call dash_header('Page Title', 'nav-slug') ... dash_footer().
 */

function nav_items(): array
{
    $role = Auth::role();
    $common = [
        ['dashboard', 'Dashboard', 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10', url($role . '/dashboard.php')],
    ];
    if ($role === 'admin') {
        return array_merge($common, [
            ['students', 'Students', 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', url('admin/students.php')],
            ['teachers', 'Teachers', 'M12 14l9-5-9-5-9 5 9 5zm0 0v6', url('admin/teachers.php')],
            ['departments', 'Departments', 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0H5m14 0h2M5 21H3', url('admin/departments.php')],
            ['courses', 'Courses', 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', url('admin/courses.php')],
            ['semesters', 'Semesters', 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', url('admin/semesters.php')],
            ['assignments', 'Assignments', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 002 2h2a2 2 0 002-2', url('admin/assignments.php')],
            ['attendance', 'Attendance', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', url('admin/attendance.php')],
            ['examinations', 'Examinations', 'M9 17v-6a2 2 0 012-2h8a2 2 0 012 2v6M5 21h14a2 2 0 00-2-2V5a2 2 0 002 2v14a2 2 0 002-2H5z', url('admin/examinations.php')],
            ['announcements', 'Announcements', 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z', url('admin/announcements.php')],
            ['reports', 'Reports', 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 002-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', url('admin/reports.php')],
            ['settings', 'Settings', 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z', url('admin/settings.php')],
        ]);
    }
    if ($role === 'teacher') {
        return array_merge($common, [
            ['courses', 'My Courses', 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', url('teacher/courses.php')],
            ['assignments', 'Assignments', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 002 2h2a2 2 0 002-2', url('teacher/assignments.php')],
            ['attendance', 'Attendance', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', url('teacher/attendance.php')],
            ['results', 'Results', 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 002-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', url('teacher/results.php')],
        ]);
    }
    return array_merge($common, [
        ['courses', 'My Courses', 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', url('student/courses.php')],
        ['materials', 'Materials', 'M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z', url('student/materials.php')],
        ['assignments', 'Assignments', 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 002 2h2a2 2 0 002-2', url('student/assignments.php')],
        ['attendance', 'Attendance', 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z', url('student/attendance.php')],
        ['examinations', 'Exams', 'M9 17v-6a2 2 0 012-2h8a2 2 0 012 2v6M5 21h14a2 2 0 00-2-2V5a2 2 0 002 2v14a2 2 0 002-2H5z', url('student/examinations.php')],
        ['results', 'Results', 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 002-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', url('student/results.php')],
        ['timetable', 'Timetable', 'M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z', url('student/timetable.php')],
        ['notifications', 'Notifications', 'M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9', url('student/notifications.php')],
    ]);
}

function dash_header(string $title, string $active = 'dashboard'): void
{
    $user = Auth::user();
    $unread = unread_count();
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
<body class="app-body">
<div class="bg-orbs" aria-hidden="true"><span></span><span></span><span></span></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-brand">
        <img src="<?= asset('images/suit-logo-small.png') ?>" alt="SUIT Logo" class="brand-logo">
        <div class="brand-text">
            <strong><?= e(setting('app_name', 'SUIT LMS')) ?></strong>
            <small><?= e(setting('tagline', 'Learn. Connect. Achieve.')) ?></small>
        </div>
    </div>
    <nav class="sidebar-nav">
        <?php foreach (nav_items() as [$slug, $label, $iconPath, $href]): ?>
        <a href="<?= e($href) ?>" class="nav-link <?= $slug === $active ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="<?= e($iconPath) ?>"/></svg>
            <span><?= e($label) ?></span>
        </a>
        <?php endforeach; ?>
    </nav>
    <div class="sidebar-foot">
        <a href="<?= url($user['role_slug'] . '/profile.php') ?>" class="nav-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            <span>Profile</span>
        </a>
        <a href="<?= url('help.php') ?>" class="nav-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span>Help &amp; Support</span>
        </a>
        <a href="<?= url('logout.php') ?>" class="nav-link danger">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
            <span>Logout</span>
        </a>
    </div>
</aside>
<div class="sidebar-overlay" id="sidebarOverlay"></div>

<div class="main">
    <header class="topbar glass">
        <button class="icon-btn sidebar-toggle" id="sidebarToggle" aria-label="Toggle navigation">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <div class="topbar-title">
            <h1><?= e($title) ?></h1>
        </div>
        <div class="topbar-actions">
            <button class="icon-btn" id="themeToggle" aria-label="Toggle dark mode">
                <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4l1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
                <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
            </button>
            <a class="icon-btn badge-wrap" href="<?= url($user['role_slug'] . '/notifications.php') ?>" aria-label="Notifications">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                <?php if ($unread > 0): ?><span class="badge"><?= $unread > 99 ? '99+' : $unread ?></span><?php endif; ?>
            </a>
            <div class="user-chip">
                <span class="avatar"><?= e(strtoupper(substr($user['name'], 0, 1))) ?></span>
                <div class="user-chip-text">
                    <strong><?= e($user['name']) ?></strong>
                    <small><?= e($user['role_name']) ?></small>
                </div>
            </div>
        </div>
    </header>

    <main class="content">
        <?php foreach (flashes() as $f): ?>
        <div class="toast toast-<?= e($f['type']) ?>" data-toast><?= e($f['message']) ?></div>
        <?php endforeach; ?>
    <?php
}

function dash_footer(): void
{
    ?>
    </main>
    <footer class="app-footer">
        <img src="<?= asset('images/suit-logo-small.png') ?>" alt="">
        <p><?= e(setting('university_name', 'Sarhad University of Science & Information Technology')) ?> · <?= e(setting('university_campus', 'Mardan')) ?> · <em><?= e(setting('tagline', 'Learn. Connect. Achieve.')) ?></em></p>
    </footer>
</div>
<script src="<?= asset('js/app.js') ?>"></script>
</body>
</html>
<?php
}
