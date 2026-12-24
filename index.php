<?php
/** Landing page — SUIT LMS. */
require_once __DIR__ . '/config/config.php';
if (Auth::check()) {
    redirect(url(Auth::role() . '/dashboard.php'));
}
require_once ROOT_PATH . '/resources/views/layouts/auth.php';

public_header('Welcome');
?>
<nav class="public-nav glass">
    <img src="<?= asset('images/suit-logo.svg') ?>" alt="SUIT logo">
    <div class="nav-links">
        <a href="#features">Features</a>
        <a href="<?= url('help.php') ?>">Help</a>
        <button class="icon-btn" id="themeToggle" aria-label="Toggle dark mode">
            <svg class="icon-sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4l1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
            <svg class="icon-moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
        </button>
        <a href="<?= url('login.php') ?>" class="btn btn-primary btn-sm">Sign In</a>
    </div>
</nav>

<section class="hero">
    <div class="reveal">
        <h1>Learn. Connect. <span class="grad-text">Achieve.</span></h1>
        <p class="lead">
            The official Learning Management System of
            <strong><?= e(setting('university_name')) ?></strong> — <?= e(setting('university_campus', 'Mardan Campus')) ?>.
            One glass-smooth portal for courses, assignments, attendance, examinations and results.
        </p>
        <div class="flex" style="justify-content:flex-start">
            <a href="<?= url('login.php') ?>" class="btn btn-primary">Login to LMS
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M13 7l5 5-5 5M6 12h12"/></svg>
            </a>
            <a href="<?= url('help.php') ?>" class="btn btn-ghost">Help &amp; Support</a>
        </div>
    </div>
    <div class="hero-art reveal">
        <img src="<?= asset('images/hero-campus.svg') ?>" alt="University campus illustration">
    </div>
</section>

<section class="feature-strip" id="features">
    <h2 class="section-title reveal">Everything your semester needs</h2>
    <div class="grid grid-3">
        <div class="glass-card reveal tilt">
            <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg></div>
            <h3>Course Materials</h3>
            <p class="muted">Lecture notes, PDFs and slides uploaded by your teachers, organized per course and always downloadable.</p>
        </div>
        <div class="glass-card reveal tilt">
            <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 002 2h2a2 2 0 002-2"/></svg></div>
            <h3>Assignments</h3>
            <p class="muted">Create, submit and evaluate assignments with deadlines, file uploads, marks and teacher feedback.</p>
        </div>
        <div class="glass-card reveal tilt">
            <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg></div>
            <h3>Attendance</h3>
            <p class="muted">Daily class attendance with subject-wise percentages for students and one-tap marking for teachers.</p>
        </div>
        <div class="glass-card reveal tilt">
            <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 002-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg></div>
            <h3>Examinations &amp; Results</h3>
            <p class="muted">Exam schedules, published marks and graded results computed against the official grade scale.</p>
        </div>
        <div class="glass-card reveal tilt">
            <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg></div>
            <h3>Timetable</h3>
            <p class="muted">Weekly class timetable with rooms, times and instructors — responsive on phones and desktops.</p>
        </div>
        <div class="glass-card reveal tilt">
            <div class="feature-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg></div>
            <h3>Announcements</h3>
            <p class="muted">University and course-level announcements with instant in-app notifications for every role.</p>
        </div>
    </div>
</section>

<section class="cta-band glass reveal">
    <h2>Ready for your next semester?</h2>
    <p>Sign in with your university account and everything is already there.</p>
    <a href="<?= url('login.php') ?>" class="btn btn-primary">Sign In to SUIT LMS</a>
</section>
<?php public_footer(); ?>
