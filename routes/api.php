<?php
/**
 * SUIT LMS — JSON API route map.
 * All endpoints require a session (cookie) login; mutations require CSRF.
 * Examples from the specification map as follows:
 *   GET    /api/courses            -> api/courses.php
 *   POST   /api/courses            -> api/courses.php (admin)
 *   GET    /api/courses/123        -> api/courses.php?id=123
 *   PUT    /api/courses/123        -> api/courses.php (body: id or ?id=123)
 *   DELETE /api/courses/123        -> api/courses.php?id=123
 *   GET    /api/students           -> api/students.php (admin)
 *   POST   /api/students           -> api/students.php (admin)
 *   GET    /api/assignments        -> api/assignments.php
 *   POST   /api/assignments        -> api/assignments.php (teacher)
 *   POST   /api/assignments/5/submit -> api/assignments.php?action=submit&id=5 (student, multipart)
 *   GET    /api/attendance         -> api/attendance.php
 *   POST   /api/attendance         -> api/attendance.php (teacher)
 *   GET    /api/results            -> api/results.php
 *   GET    /api/notifications      -> api/notifications.php
 *
 * Response envelope: { "success": bool, "message": string, "data": any }
 */

return [
    'courses'       => 'GET list (role-scoped) · GET ?id · POST create (admin) · PUT/PATCH update (admin) · DELETE archive (admin)',
    'students'      => 'admin only: GET list/?id/?q · POST create · PUT update · DELETE deactivate',
    'teachers'      => 'admin only: GET list · POST create · PUT update · DELETE deactivate',
    'assignments'   => 'GET list (role-scoped) · GET ?id · GET ?id&submissions=1 · POST create (teacher) · POST ?action=submit&id=N (student)',
    'attendance'    => 'GET sessions / ?session_id=N · POST mark (teacher)',
    'materials'     => 'GET list (role-scoped)',
    'results'       => 'GET (student: own published · teacher: own courses · admin: all)',
    'notifications' => 'GET list · GET ?action=unread_count',
];
