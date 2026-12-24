<?php
/** Role-based router for /dashboard.php */
require_once __DIR__ . '/config/config.php';
Auth::requireLogin();
redirect(url(Auth::role() . '/dashboard.php'));
