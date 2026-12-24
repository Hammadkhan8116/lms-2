<?php
/** Teacher — course list (redirects into course detail). */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('teacher');
redirect(url('teacher/dashboard.php#courses'));
