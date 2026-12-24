
<?php
/**
 * Secure session configuration.
 */

// Start session only once.
if (session_status() === PHP_SESSION_NONE) {

    session_name(SESSION_NAME);

    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure'   => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
    ]);

    session_start();
}

// Regenerate session ID periodically.
if (!isset($_SESSION['_initiated'])) {

    session_regenerate_id(true);
    $_SESSION['_initiated'] = time();

} elseif (time() - (int) $_SESSION['_initiated'] > 1800) {

    session_regenerate_id(true);
    $_SESSION['_initiated'] = time();
}

// Check session fingerprint.
$fingerprint = hash(
    'sha256',
    ($_SERVER['HTTP_USER_AGENT'] ?? '') . '|' .
    ($_SERVER['REMOTE_ADDR'] ?? '')
);

if (!isset($_SESSION['_fingerprint'])) {

    $_SESSION['_fingerprint'] = $fingerprint;

} elseif (!hash_equals(
    (string) $_SESSION['_fingerprint'],
    $fingerprint
)) {

    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'] ?? '',
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
    session_start();

    session_regenerate_id(true);

    $_SESSION['_initiated'] = time();
    $_SESSION['_fingerprint'] = $fingerprint;
}
