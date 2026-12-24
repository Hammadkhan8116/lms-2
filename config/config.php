<?php
/**
 * SUIT LMS - Global configuration bootstrap.
 * Loads .env (if present) and defines application constants.
 */

declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');
define('CONFIG_PATH', ROOT_PATH . '/config');
define('STORAGE_PATH', ROOT_PATH . '/storage');
define('UPLOAD_PATH', STORAGE_PATH . '/uploads');

// Base URL path of the app (e.g. /SUIT-LMS when served from XAMPP htdocs).
if (!defined('BASE_URL')) {
    $scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    // Walk up from nested folders (admin/, teacher/, student/, api/) to project root.
    $base = $scriptDir;
    foreach (['/admin', '/teacher', '/student', '/api', '/public'] as $sub) {
        if (str_ends_with($base, $sub)) {
            $base = substr($base, 0, -strlen($sub));
            break;
        }
    }
    define('BASE_URL', rtrim($base, '/') ?: '/');
}

// ------------------------------------------------------------------
// Environment loader (.env file in project root)
// ------------------------------------------------------------------
function env(string $key, mixed $default = null): mixed
{
    static $vars = null;
    if ($vars === null) {
        $vars = [];
        $file = ROOT_PATH . '/.env';
        if (is_readable($file)) {
            foreach (file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
                $line = trim($line);
                if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
                    continue;
                }
                [$k, $v] = explode('=', $line, 2);
                $vars[trim($k)] = trim($v, "\"' \t");
            }
        }
        // Real environment variables override .env
        foreach ($_ENV as $k => $v) {
            $vars[$k] = $v;
        }
    }
    return $vars[$key] ?? getenv($key) ?: $default;
}

define('APP_NAME', env('APP_NAME', 'SUIT LMS'));
define('APP_URL', env('APP_URL', ''));
define('APP_ENV', env('APP_ENV', 'production'));
define('APP_DEBUG', env('APP_DEBUG', '0') === '1');
define('SESSION_NAME', env('SESSION_NAME', 'SUITLMSSESSID'));

define('DB_HOST', env('DB_HOST', '127.0.0.1'));
define('DB_PORT', (int) env('DB_PORT', 3306));
define('DB_NAME', env('DB_NAME', 'suit_lms'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS', ''));
define('DB_CHARSET', 'utf8mb4');

define('MAIL_DRIVER', env('MAIL_DRIVER', 'log'));   // log | smtp
define('MAIL_FROM', env('MAIL_FROM', 'no-reply@suit.edu.pk'));
define('MAIL_HOST', env('MAIL_HOST', 'localhost'));
define('MAIL_PORT', (int) env('MAIL_PORT', 587));
define('MAIL_USER', env('MAIL_USER', ''));
define('MAIL_PASS', env('MAIL_PASS', ''));

define('MAX_UPLOAD_BYTES', (int) env('MAX_UPLOAD_MB', 10) * 1024 * 1024);

date_default_timezone_set(env('APP_TIMEZONE', 'Asia/Karachi'));

if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    ini_set('error_log', STORAGE_PATH . '/logs/php_error.log');
}

require_once CONFIG_PATH . '/session.php';
require_once CONFIG_PATH . '/database.php';
require_once APP_PATH . '/Helpers/functions.php';

spl_autoload_register(function (string $class): void {
    $file = APP_PATH . '/Core/' . $class . '.php';
    if (is_file($file)) {
        require_once $file;
    }
});
