<?php
/** Help & Support — FAQ and support tickets (any signed-in user). */
require_once __DIR__ . '/config/config.php';
Auth::requireLogin();
require_once ROOT_PATH . '/resources/views/layouts/dashboard.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['_action'] ?? '') === 'ticket') {
    CSRF::check();
    $v = new Validator($_POST);
    $v->required('subject', 'Subject')->max('subject', 180)->required('message', 'Message');
    if ($v->passes()) {
        DB::insert(
            'INSERT INTO support_tickets (user_id, subject, message, category, priority) VALUES (?,?,?,?,?)',
            [Auth::id(), trim($_POST['subject']), trim($_POST['message']),
             ($_POST['category'] ?? 'general'), (in_array($_POST['priority'] ?? '', ['low','medium','high'], true) ? $_POST['priority'] : 'medium')]
        );
        flash('success', 'Support ticket submitted. The IT team will respond soon.');
    } else {
        flash('error', $v->firstError());
    }
    redirect(url('help.php'));
}

$tickets = DB::all('SELECT * FROM support_tickets WHERE user_id = ? ORDER BY created_at DESC LIMIT 20', [Auth::id()]);

dash_header('Help & Support', 'dashboard');
?>
<div class="grid grid-2">
    <div class="glass-card">
        <h3 class="section-title">Frequently Asked Questions</h3>
        <div class="list-item"><div class="li-body"><strong>How do I reset my password?</strong><small>Use “Forgot password” on the login page. A one-hour reset link will be e-mailed to your university address.</small></div></div>
        <div class="list-item"><div class="li-body"><strong>Where are my course materials?</strong><small>Open My Courses → a course → Materials, or the Materials section in your portal. PDFs and slides are downloadable.</small></div></div>
        <div class="list-item"><div class="li-body"><strong>Can I re-submit an assignment?</strong><small>Yes — submitting again before the deadline replaces your previous file. After the deadline, submissions are marked “late”.</small></div></div>
        <div class="list-item"><div class="li-body"><strong>When are results published?</strong><small>Results appear in the Results section once your teacher or the examination branch publishes them.</small></div></div>
    </div>

    <div class="glass-card">
        <h3 class="section-title">Open a Support Ticket</h3>
        <form method="POST" action="">
            <?= CSRF::field() ?>
            <input type="hidden" name="_action" value="ticket">
            <div class="field"><label for="subject">Subject</label>
                <input class="input" id="subject" name="subject" required maxlength="180"></div>
            <div class="form-grid">
                <div class="field"><label for="category">Category</label>
                    <select class="select" id="category" name="category">
                        <option value="general">General</option><option value="login">Login</option>
                        <option value="assignments">Assignments</option><option value="results">Results</option>
                        <option value="technical">Technical</option>
                    </select></div>
                <div class="field"><label for="priority">Priority</label>
                    <select class="select" id="priority" name="priority">
                        <option value="low">Low</option><option value="medium" selected>Medium</option><option value="high">High</option>
                    </select></div>
            </div>
            <div class="field"><label for="message">Describe the issue</label>
                <textarea class="textarea" id="message" name="message" required></textarea></div>
            <button class="btn btn-primary" type="submit">Submit Ticket</button>
        </form>
    </div>
</div>

<div class="glass-card mt-3">
    <h3 class="section-title">My Tickets</h3>
    <?php if (!$tickets): ?>
        <div class="empty-state">No support tickets yet.</div>
    <?php else: ?>
    <div class="table-wrap"><table class="data-table">
        <thead><tr><th>Subject</th><th>Category</th><th>Priority</th><th>Status</th><th>Opened</th></tr></thead>
        <tbody>
        <?php foreach ($tickets as $t): ?>
            <tr>
                <td><?= e($t['subject']) ?></td>
                <td><?= e($t['category']) ?></td>
                <td><?= e($t['priority']) ?></td>
                <td><span class="pill <?= $t['status']==='resolved'?'pill-green':($t['status']==='open'?'pill-amber':'pill-blue') ?>"><?= e($t['status']) ?></span></td>
                <td class="muted"><?= time_ago($t['created_at']) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table></div>
    <?php endif; ?>
</div>
<?php dash_footer(); ?>
