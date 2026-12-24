<?php
/** Student — enrolled courses grid (redirect to dashboard course section). */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('student');
redirect(url('student/dashboard.php#courses'));
