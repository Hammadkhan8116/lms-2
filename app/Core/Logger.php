<?php
/**
 * Activity logging (DB) + file logging fallback.
 */
final class Logger
{
    public static function log(string $action, string $description = ''): void
    {
        $uid = Auth::id();
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'cli';
        $ua = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);
        try {
            DB::insert(
                'INSERT INTO activity_logs (user_id, action, description, ip_address, user_agent) VALUES (?,?,?,?,?)',
                [$uid, $action, $description, $ip, $ua]
            );
        } catch (Throwable $e) {
            error_log("[ACTIVITY] {$action}: {$description} (user={$uid}, ip={$ip})");
        }
    }
}
