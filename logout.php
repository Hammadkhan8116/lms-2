<?php
/** Destroy the session and return to the landing page. */
require_once __DIR__ . '/config/config.php';
Auth::logout();
redirect(url('index.php'));
