<?php
/**
 * Global helper functions.
 */

/** HTML-escape output (XSS protection). */
function e(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Redirect and stop execution. */
function redirect(string $url): never
{
    header('Location: ' . $url);
    exit;
}

/** Flash a message for the next request. */
function flash(string $type, string $message): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

/** Pull and clear flashed messages. */
function flashes(): array
{
    $f = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $f;
}

/** Keep old input across a redirect (single use). */
function old(string $key, string $default = ''): string
{
    $v = $_SESSION['_old'][$key] ?? $default;
    return e((string)$v);
}

function set_old(array $input): void
{
    $_SESSION['_old'] = $input;
}

function clear_old(): void
{
    unset($_SESSION['_old']);
}

/** Build an app URL from a project-relative path. */
function url(string $path = ''): string
{
    $base = rtrim(BASE_URL, '/');
    return ($base === '' ? '' : $base) . '/' . ltrim($path, '/');
}

/** Build an asset URL. */
function asset(string $path): string
{
    return url('public/assets/' . ltrim($path, '/'));
}

/** Human-readable file size. */
function format_bytes(int $bytes): string
{
    if ($bytes >= 1048576) return round($bytes / 1048576, 1) . ' MB';
    if ($bytes >= 1024) return round($bytes / 1024, 1) . ' KB';
    return $bytes . ' B';
}

/** Format a datetime for display. */
function fmt_datetime(?string $dt): string
{
    return $dt ? date('d M Y, h:i A', strtotime($dt)) : '—';
}

function fmt_date(?string $d): string
{
    return $d ? date('d M Y', strtotime($d)) : '—';
}

/** Render "x minutes ago"-style relative time. */
function time_ago(?string $dt): string
{
    if (!$dt) return '—';
    $diff = time() - strtotime($dt);
    if ($diff < 60) return 'just now';
    if ($diff < 3600) return floor($diff / 60) . ' min ago';
    if ($diff < 86400) return floor($diff / 3600) . ' hr ago';
    if ($diff < 2592000) return floor($diff / 86400) . ' days ago';
    return fmt_date($dt);
}

/** Safely read a GET parameter as integer. */
function q_int(string $key, int $default = 0): int
{
    return isset($_GET[$key]) ? (int)$_GET[$key] : $default;
}

/** Pagination helper: returns [limit, offset, page]. */
function paginate(int $total, int $perPage = 15): array
{
    $page = max(1, q_int('page', 1));
    $pages = max(1, (int)ceil($total / $perPage));
    $page = min($page, $pages);
    return [$perPage, ($page - 1) * $perPage, $page, $pages];
}

/** Render pagination links. */
function pagination_links(int $page, int $pages, array $extraQuery = []): string
{
    if ($pages <= 1) return '';
    $html = '<nav class="pagination" aria-label="Pagination">';
    for ($i = 1; $i <= $pages; $i++) {
        $query = array_merge($extraQuery, ['page' => $i]);
        $cls = $i === $page ? 'page-link active' : 'page-link';
        $html .= '<a class="' . $cls . '" href="?' . e(http_build_query($query)) . '">' . $i . '</a>';
    }
    return $html . '</nav>';
}

/** Current unread notification count for the navbar badge. */
function unread_count(): int
{
    if (!Auth::check()) return 0;
    $row = DB::one('SELECT COUNT(*) AS c FROM notifications WHERE user_id = ? AND is_read = 0', [Auth::id()]);
    return (int)($row['c'] ?? 0);
}

/** Grade lookup from grade_scales for a percentage. */
function grade_for(float $percentage): array
{
    return DB::one(
        'SELECT grade, grade_point FROM grade_scales
         WHERE ? BETWEEN min_marks AND max_marks ORDER BY grade_point DESC LIMIT 1',
        [$percentage]
    ) ?? ['grade' => 'F', 'grade_point' => 0.0];
}

/** Fetch a system setting. */
function setting(string $key, string $default = ''): string
{
    static $cache = null;
    if ($cache === null) {
        $cache = [];
        try {
            foreach (DB::all('SELECT setting_key, setting_value FROM system_settings') as $s) {
                $cache[$s['setting_key']] = (string)$s['setting_value'];
            }
        } catch (Throwable) {
            // settings table not available (pre-install)
        }
    }
    return $cache[$key] ?? $default;
}

/** GET (or POST) the app and page titles for layouts. */
function page_title(string $title): void
{
    $GLOBALS['_page_title'] = $title;
}
