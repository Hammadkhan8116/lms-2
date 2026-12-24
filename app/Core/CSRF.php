<?php
/**
 * CSRF token generation and verification.
 */
final class CSRF
{
    public static function token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    /** Render a hidden input field. */
    public static function field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . self::token() . '">';
    }

    public static function verify(?string $token): bool
    {
        return is_string($token) && $token !== '' &&
            isset($_SESSION['_csrf']) && hash_equals($_SESSION['_csrf'], $token);
    }

    /** Abort the request if the token is invalid. */
    public static function check(): void
    {
        $token = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
        if (!self::verify($token)) {
            http_response_code(419);
            exit('CSRF verification failed. Refresh the page and try again.');
        }
    }
}
