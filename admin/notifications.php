<?php
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('admin');
require_once ROOT_PATH . '/resources/views/pages/notifications.php';
