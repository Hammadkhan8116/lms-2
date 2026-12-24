<?php
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('teacher');
require_once ROOT_PATH . '/resources/views/pages/notifications.php';
