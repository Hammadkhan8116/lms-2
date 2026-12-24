<?php
/**
 * Creates in-app notifications for one or many users, honoring
 * per-user notification preferences.
 */
final class Notifier
{
    /** @param array<int> $userIds */
    public static function toUsers(array $userIds, string $title, string $body = '', string $type = 'general', string $link = ''): int
    {
        $userIds = array_unique(array_filter(array_map('intval', $userIds)));
        if (!$userIds) return 0;

        $prefs = DB::all(
            'SELECT user_id, notification_type FROM notification_preferences WHERE enabled = 0'
        );
        $disabled = [];
        foreach ($prefs as $p) {
            $disabled[$p['user_id']][$p['notification_type']] = true;
        }

        $stmt = DB::pdo()->prepare(
            'INSERT INTO notifications (user_id, title, body, type, link) VALUES (?,?,?,?,?)'
        );
        $count = 0;
        foreach ($userIds as $uid) {
            if (isset($disabled[$uid][$type])) continue; // user opted out of this type
            $stmt->execute([$uid, $title, $body, $type, $link]);
            $count++;
        }
        return $count;
    }

    /** Notify every active user with a given role slug. */
    public static function toRole(string $roleSlug, string $title, string $body = '', string $type = 'general', string $link = ''): int
    {
        $users = DB::all(
            'SELECT u.id FROM users u JOIN roles r ON r.id = u.role_id
             WHERE r.slug = ? AND u.status = ?',
            [$roleSlug, 'active']
        );
        return self::toUsers(array_column($users, 'id'), $title, $body, $type, $link);
    }

    /** Notify all students enrolled in a course. */
    public static function toCourseStudents(int $courseId, string $title, string $body = '', string $type = 'general', string $link = ''): int
    {
        $users = DB::all(
            'SELECT u.id FROM course_enrollments e
             JOIN students s ON s.id = e.student_id
             JOIN users u ON u.id = s.user_id
             WHERE e.course_id = ? AND e.status = ? AND u.status = ?',
            [$courseId, 'enrolled', 'active']
        );
        return self::toUsers(array_column($users, 'id'), $title, $body, $type, $link);
    }
}
