
<?php
/** Authentication & authorization core. */
final class Auth
{
    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function id(): ?int
    {
        return isset($_SESSION['user']['id'])
            ? (int) $_SESSION['user']['id']
            : null;
    }

    public static function role(): ?string
    {
        return $_SESSION['user']['role_slug'] ?? null;
    }

    public static function check(): bool
    {
        return isset($_SESSION['user']['id']);
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            flash('error', 'Please sign in to continue.');
            redirect(url('login.php'));
        }
    }

    public static function requireRole(string ...$roles): void
    {
        self::requireLogin();

        if (!in_array(self::role(), $roles, true)) {
            http_response_code(403);
            exit('403 Forbidden - You do not have permission to access this resource.');
        }
    }

    public static function can(string $permission): bool
    {
        static $cache = [];

        $roleId = $_SESSION['user']['role_id'] ?? 0;

        if (!isset($cache[$roleId])) {
            $cache[$roleId] = array_column(
                DB::all(
                    'SELECT p.slug
                     FROM permissions p
                     JOIN role_permissions rp ON rp.permission_id = p.id
                     WHERE rp.role_id = ?',
                    [$roleId]
                ),
                'slug'
            );
        }

        return in_array($permission, $cache[$roleId], true);
    }

    public static function attempt(string $email, string $password): ?array
    {
        $email = strtolower(trim($email));
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'cli';

        $fails = DB::one(
            "SELECT COUNT(*) AS c
             FROM login_attempts
             WHERE email = ?
             AND ip_address = ?
             AND success = 0
             AND attempted_at > (NOW() - INTERVAL 15 MINUTE)",
            [$email, $ip]
        );

        if ((int) ($fails['c'] ?? 0) >= 5) {
            flash('error', 'Too many failed attempts. Try again in 15 minutes.');
            return null;
        }

        $user = DB::one(
            'SELECT u.*, r.slug AS role_slug, r.name AS role_name
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.email = ?',
            [$email]
        );

        $ok = $user !== null
            && $user['status'] === 'active'
            && password_verify($password, $user['password']);

        DB::insert(
            'INSERT INTO login_attempts
             (email, ip_address, user_agent, success)
             VALUES (?, ?, ?, ?)',
            [
                $email,
                $ip,
                substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255),
                $ok ? 1 : 0
            ]
        );

        if (!$ok) {
            return null;
        }

        $role = strtolower(trim($user['role_slug'] ?? ''));

        if (!in_array($role, ['admin', 'teacher', 'student'], true)) {
            return null;
        }

        session_regenerate_id(true);

        $_SESSION['_fingerprint'] = hash(
            'sha256',
            ($_SERVER['HTTP_USER_AGENT'] ?? '') . '|' . $ip
        );

        DB::run(
            'UPDATE users SET last_login_at = NOW() WHERE id = ?',
            [$user['id']]
        );

        unset($user['password']);

        $user['role_slug'] = $role;

        $_SESSION['user'] = $user;

        Logger::log(
            'auth.login',
            "User {$user['email']} signed in"
        );

        return $user;
    }

    public static function logout(): void
    {
        if (self::check()) {
            Logger::log(
                'auth.logout',
                'User ' . ($_SESSION['user']['email'] ?? '') . ' signed out'
            );
        }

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
    }

    public static function profile(): ?array
    {
        $uid = self::id();

        if (!$uid) {
            return null;
        }

        $role = self::role();

        if ($role === 'student') {
            return DB::one(
                'SELECT s.*, d.name AS department_name,
                        p.name AS program_name,
                        sem.name AS semester_name
                 FROM students s
                 LEFT JOIN departments d ON d.id = s.department_id
                 LEFT JOIN programs p ON p.id = s.program_id
                 LEFT JOIN semesters sem ON sem.id = s.semester_id
                 WHERE s.user_id = ?',
                [$uid]
            );
        }

        if ($role === 'teacher') {
            return DB::one(
                'SELECT t.*, d.name AS department_name
                 FROM teachers t
                 LEFT JOIN departments d ON d.id = t.department_id
                 WHERE t.user_id = ?',
                [$uid]
            );
        }

        return null;
    }

    public static function refresh(): void
    {
        $uid = self::id();

        if (!$uid) {
            return;
        }

        $user = DB::one(
            'SELECT u.*, r.slug AS role_slug, r.name AS role_name
             FROM users u
             JOIN roles r ON r.id = u.role_id
             WHERE u.id = ?',
            [$uid]
        );

        if ($user) {
            unset($user['password']);

            $user['role_slug'] = strtolower(trim($user['role_slug']));

            $_SESSION['user'] = $user;
        }
    }
}
