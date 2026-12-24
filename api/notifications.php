<?php
/** GET /api/notifications — list; ?action=unread_count — badge count. */
require_once __DIR__ . '/_bootstrap.php';

try {
    if (($_GET['action'] ?? '') === 'unread_count') {
        $row = DB::one('SELECT COUNT(*) AS c FROM notifications WHERE user_id = ? AND is_read = 0', [Auth::id()]);
        Response::ok((int)$row['c']);
    }

    $rows = DB::all('SELECT * FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 50', [Auth::id()]);
    Response::ok($rows);
} catch (Throwable $e) {
    Response::exception($e);
}
