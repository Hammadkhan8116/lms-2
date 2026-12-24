<?php
/**
 * API entry point with pretty routing:
 *   /api/courses/123        -> api/courses.php?id=123
 *   /api/assignments/5/submit -> api/assignments.php?action=submit&id=5
 */
require_once dirname(__DIR__) . '/config/config.php';

$path = trim((string)($_GET['path'] ?? ''), '/');
$parts = $path !== '' ? explode('/', $path) : [];

$resource = $parts[0] ?? '';
$allowed = ['courses', 'students', 'teachers', 'assignments', 'attendance', 'materials', 'results', 'notifications'];

if (!in_array($resource, $allowed, true) || !is_file(__DIR__ . '/' . $resource . '.php')) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Unknown API resource. Available: ' . implode(', ', $allowed)]);
    exit;
}

// Map /api/x/123 and /api/x/123/submit onto query params for the resource handler.
if (isset($parts[1]) && ctype_digit($parts[1])) {
    $_GET['id'] = (int)$parts[1];
}
if (($parts[2] ?? '') === 'submit') {
    $_GET['action'] = 'submit';
}

require __DIR__ . '/' . $resource . '.php';
