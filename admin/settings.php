<?php
/** Admin — System settings, activity logs, database backup. */
require_once dirname(__DIR__) . '/config/config.php';
Auth::requireRole('admin');
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    CSRF::check();
    $action = $_POST['_action'] ?? '';
    try {
        if ($action === 'save_settings') {
            foreach (['app_name', 'tagline', 'university_name', 'university_campus', 'max_upload_mb', 'academic_year'] as $key) {
                if (isset($_POST[$key])) {
                    DB::run('UPDATE system_settings SET setting_value = ? WHERE setting_key = ?', [trim((string)$_POST[$key]), $key]);
                }
            }
            Logger::log('settings.update', 'System settings updated');
            flash('success', 'Settings saved.');
        } elseif ($action === 'backup') {
            // Logical SQL dump via mysqldump if available; otherwise export key tables with PDO.
            $dir = STORAGE_PATH . '/backups';
            if (!is_dir($dir)) mkdir($dir, 0750, true);
            $file = 'suit_lms_' . date('Ymd_His') . '.sql';
            $full = $dir . '/' . $file;
            $dumped = false;
            $mysqldump = trim((string)shell_exec('which mysqldump 2>/dev/null'));
            if ($mysqldump !== '') {
                $cmd = sprintf('%s --user=%s --password=%s --host=%s --port=%d %s > %s 2>/dev/null',
                    escapeshellarg($mysqldump), escapeshellarg(DB_USER), escapeshellarg(DB_PASS),
                    escapeshellarg(DB_HOST), DB_PORT, escapeshellarg(DB_NAME), escapeshellarg($full));
                exec($cmd, $out, $code);
                $dumped = $code === 0 && filesize($full) > 0;
            }
            if (!$dumped) {
                // Portable fallback: dump schema-agnostic data for core tables with PDO.
                $tables = ['roles','permissions','role_permissions','users','faculties','departments','programs',
                           'teachers','students','academic_sessions','semesters','courses','course_enrollments',
                           'teacher_courses','course_materials','assignments','assignment_submissions',
                           'attendance_sessions','attendance','examinations','exam_schedules','exam_results',
                           'grade_scales','announcements','notifications','system_settings','activity_logs'];
                $sql = "-- SUIT LMS backup (PDO fallback) " . date('c') . "\nSET FOREIGN_KEY_CHECKS=0;\n";
                foreach ($tables as $t) {
                    try {
                        $rows = DB::all("SELECT * FROM `$t`");
                        $sql .= "\n-- Table: $t (" . count($rows) . " rows)\n";
                        foreach ($rows as $row) {
                            $cols = implode(',', array_map(fn($c) => "`$c`", array_keys($row)));
                            $vals = implode(',', array_map(fn($v) => $v === null ? 'NULL' : DB::pdo()->quote((string)$v), array_values($row)));
                            $sql .= "INSERT INTO `$t` ($cols) VALUES ($vals);\n";
                        }
                    } catch (Throwable) { /* skip missing table */ }
                }
                $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";
                file_put_contents($full, $sql);
            }
            DB::insert('INSERT INTO database_backups (user_id, file_name, file_path, file_size) VALUES (?,?,?,?)',
                [Auth::id(), $file, 'backups/' . $file, (int)filesize($full)]);
            Logger::log('backup.create', "Database backup {$file}");
            flash('success', "Backup created: {$file}");
        }
    } catch (Throwable $e) {
        flash('error', 'Operation failed: ' . $e->getMessage());
    }
    redirect(url('admin/settings.php'));
}

$settingsRows = DB::all('SELECT * FROM system_settings ORDER BY setting_key');
$logs = DB::all('SELECT l.*, u.name FROM activity_logs l LEFT JOIN users u ON u.id=l.user_id ORDER BY l.created_at DESC LIMIT 40');
$backups = DB::all('SELECT b.*, u.name AS created_by FROM database_backups b LEFT JOIN users u ON u.id=b.user_id ORDER BY b.created_at DESC LIMIT 10');

dash_header('System Settings', 'settings');
?>
<div class="grid grid-3">
    <div class="glass-card">
        <h3 class="section-title">Application Configuration</h3>
        <form method="POST">
            <?= CSRF::field() ?><input type="hidden" name="_action" value="save_settings">
            <?php foreach ($settingsRows as $s): ?>
            <div class="field">
                <label><?= e(ucwords(str_replace('_', ' ', $s['setting_key']))) ?></label>
                <input class="input" name="<?= e($s['setting_key']) ?>" value="<?= e($s['setting_value']) ?>">
                <?php if ($s['description']): ?><small class="muted"><?= e($s['description']) ?></small><?php endif; ?>
            </div>
            <?php endforeach; ?>
            <button class="btn btn-primary" type="submit">Save Settings</button>
        </form>
    </div>

    <div class="glass-card">
        <h3 class="section-title">Database Backups</h3>
        <form method="POST" class="mb-2">
            <?= CSRF::field() ?><input type="hidden" name="_action" value="backup">
            <button class="btn btn-primary" type="submit">Create Backup Now</button>
        </form>
        <?php foreach ($backups as $b): ?>
        <div class="list-item">
            <div class="li-body">
                <strong><?= e($b['file_name']) ?></strong>
                <small><?= e(format_bytes((int)$b['file_size'])) ?> · <?= e($b['created_by'] ?? 'system') ?> · <?= time_ago($b['created_at']) ?></small>
            </div>
        </div>
        <?php endforeach; ?>
        <?php if (!$backups): ?><div class="empty-state">No backups yet.</div><?php endif; ?>
        <small class="muted">Backups are stored in storage/backups (protect this folder on production hosts).</small>
    </div>

    <div class="glass-card">
        <h3 class="section-title">Activity Logs</h3>
        <div style="max-height:520px;overflow-y:auto">
        <?php foreach ($logs as $l): ?>
        <div class="list-item">
            <div class="li-body">
                <strong><?= e($l['action']) ?></strong>
                <small><?= e($l['name'] ?? 'System') ?> — <?= e($l['description']) ?> · <?= time_ago($l['created_at']) ?></small>
            </div>
        </div>
        <?php endforeach; ?>
        </div>
    </div>
</div>
<?php dash_footer(); ?>
