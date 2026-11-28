<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

require_login('admin'); // Only administrators can view error logs (Exercise 17.3)

$config = require __DIR__ . '/config/config.php';
$logFile = $config['log_file'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_log'])) {
    verify_csrf();
    @file_put_contents($logFile, '[' . date('Y-m-d H:i:s') . '] Log cleared by administrator.' . PHP_EOL);
    set_flash('info', 'Application log has been reset.');
    redirect('logview.php');
}

$lines = [];
if (is_file($logFile)) {
    $allLines = file($logFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];
    // Last 20 lines (Exercise 17.3)
    $lines = array_slice($allLines, -20);
}

$pageTitle = 'Application Log Viewer';
require __DIR__ . '/includes/header.php';
?>

<div class="card">
    <div class="card-header-flex">
        <div>
            <h2>Application Log Monitor</h2>
            <p class="subtitle">Inspecting latest 20 runtime entries from <code><?= e(basename($logFile)) ?></code></p>
        </div>
        <form method="post" action="logview.php" onsubmit="return confirm('Clear application log file?');">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <button type="submit" name="clear_log" value="1" class="btn btn-sm btn-danger-outline">Clear Log</button>
        </form>
    </div>

    <?php if ($lines === []): ?>
        <p class="text-muted">The application log is currently empty.</p>
    <?php else: ?>
        <div class="log-terminal">
            <?php foreach ($lines as $line): ?>
                <div class="log-entry"><?= e($line) ?></div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div style="margin-top: 1rem;">
        <a href="admin.php" class="btn btn-secondary">&larr; Return to Admin Panel</a>
    </div>
</div>

<?php
require __DIR__ . '/includes/footer.php';
?>
