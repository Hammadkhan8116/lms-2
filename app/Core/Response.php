<?php
/**
 * JSON API responses with consistent structure.
 */
final class Response
{
    public static function json(mixed $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        exit;
    }

    public static function ok(mixed $data = null, string $message = 'OK'): never
    {
        self::json(['success' => true, 'message' => $message, 'data' => $data]);
    }

    public static function error(string $message, int $status = 400, array $errors = []): never
    {
        $out = ['success' => false, 'message' => $message];
        if ($errors) {
            $out['errors'] = $errors;
        }
        self::json($out, $status);
    }

    /** Handle thrown exceptions for API endpoints. */
    public static function exception(Throwable $e): never
    {
        error_log('[API] ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine());
        self::error(APP_DEBUG ? $e->getMessage() : 'Internal server error.', 500);
    }
}
