<?php
/** Shared bootstrap for API endpoints. */
require_once dirname(__DIR__) . '/config/config.php';

// CORS: same-origin by default. Adjust ALLOWED_ORIGIN in .env if the API is consumed cross-origin.
$allowed = env('ALLOWED_ORIGIN', '');
if ($allowed !== '') {
    header('Access-Control-Allow-Origin: ' . $allowed);
    header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token');
    header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
    if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') exit;
}

if (!Auth::check()) {
    Response::error('Unauthenticated.', 401);
}

/** Require one of the given roles, else 403. */
function api_roles(string ...$roles): void
{
    if (!in_array(Auth::role(), $roles, true)) {
        Response::error('Forbidden for role "' . Auth::role() . '".', 403);
    }
}

/** Enforce CSRF on mutating requests. */
function api_csrf(): void
{
    if (in_array($_SERVER['REQUEST_METHOD'], ['POST', 'PUT', 'PATCH', 'DELETE'], true)) {
        $token = $_POST['_csrf'] ?? ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? null);
        if (!CSRF::verify($token)) {
            Response::error('CSRF verification failed.', 419);
        }
    }
}

/** Parse JSON or form body into $_req. */
function api_body(): array
{
    $ct = $_SERVER['CONTENT_TYPE'] ?? '';
    if (str_contains($ct, 'application/json')) {
        $data = json_decode((string)file_get_contents('php://input'), true);
        return is_array($data) ? $data : [];
    }
    return $_POST;
}
