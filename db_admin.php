<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

$pageTitle = 'Database Explorer & SQL Console';
require __DIR__ . '/includes/header.php';

$tables = db_select('SHOW TABLES');
$tableKey = array_key_first($tables[0] ?? ['Tables_in_campushub' => '']);
$selectedTable = trim((string) ($_GET['table'] ?? 'users'));

$query = trim((string) ($_POST['sql'] ?? ''));
$queryResults = null;
$queryError = '';
$affectedRows = 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $query !== '') {
    verify_csrf();
    try {
        if (stripos($query, 'SELECT') === 0 || stripos($query, 'SHOW') === 0 || stripos($query, 'DESCRIBE') === 0) {
            $queryResults = db_select($query);
        } else {
            $affectedRows = db_execute($query);
            set_flash('pass', "Query executed successfully. Affected rows: {$affectedRows}");
            redirect('db_admin.php?table=' . urlencode($selectedTable));
        }
    } catch (Throwable $e) {
        $queryError = $e->getMessage();
    }
}

// Fetch data for selected table
$tableRows = [];
$tableColumns = [];
if ($selectedTable !== '') {
    try {
        $tableColumns = db_select("DESCRIBE `{$selectedTable}`");
        $tableRows = db_select("SELECT * FROM `{$selectedTable}` LIMIT 50");
    } catch (Throwable $e) {
        $queryError = $e->getMessage();
    }
}
?>

<div class="card">
    <div class="card-header-flex">
        <div>
            <h2>🗄️ Database Management Console</h2>
            <p class="subtitle">Connected to database: <code>campushub</code> (MariaDB / MySQL)</p>
        </div>
        <div>
            <a href="admin.php" class="btn btn-sm btn-outline">&larr; Admin Panel</a>
            <a href="dashboard.php" class="btn btn-sm btn-secondary">Dashboard</a>
        </div>
    </div>

    <!-- Quick Credentials Box -->
    <div style="background:#f1f5f9; padding:1rem; border-radius:6px; margin-bottom:1.5rem; font-size:0.9rem;">
        <strong>Direct Connection Credentials (for external tools like VS Code / HeidiSQL):</strong><br>
        Host: <code>127.0.0.1</code> | Port: <code>3306</code> | Database: <code>campushub</code> | User: <code>campushub_app</code> | Password: <code>ChangeThis#2026</code>
    </div>

    <!-- Table Selector Pills -->
    <div style="margin-bottom: 1.5rem;">
        <label style="font-weight:600; display:block; margin-bottom:0.5rem;">Browse Tables:</label>
        <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
            <?php foreach ($tables as $t): 
                $tName = $t[$tableKey] ?? '';
            ?>
                <a href="db_admin.php?table=<?= urlencode($tName) ?>" class="btn btn-sm <?= $selectedTable === $tName ? 'btn-primary' : 'btn-secondary' ?>">
                    📋 <?= e($tName) ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- SQL Query Runner -->
    <form method="post" action="db_admin.php?table=<?= urlencode($selectedTable) ?>" style="margin-bottom: 2rem;">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
        <label for="sql" style="font-weight:600; display:block; margin-bottom:0.35rem;">Run Custom SQL Query:</label>
        <textarea id="sql" name="sql" rows="3" placeholder="SELECT * FROM users;" style="font-family:monospace;"><?= e($query) ?></textarea>
        <div style="margin-top:0.5rem;">
            <button type="submit" class="btn btn-sm btn-primary">Execute SQL</button>
        </div>
    </form>

    <?php if ($queryError !== ''): ?>
        <div class="alert alert-error">
            <strong>SQL Error:</strong> <?= e($queryError) ?>
        </div>
    <?php endif; ?>

    <!-- Query Results (if custom query was executed) -->
    <?php if ($queryResults !== null): ?>
        <h3>Query Results (<?= count($queryResults) ?> rows)</h3>
        <?php if ($queryResults === []): ?>
            <p class="text-muted">Empty result set returned.</p>
        <?php else: ?>
            <div style="overflow-x:auto;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <?php foreach (array_keys($queryResults[0]) as $col): ?>
                                <th><?= e($col) ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($queryResults as $r): ?>
                            <tr>
                                <?php foreach ($r as $val): ?>
                                    <td><?= e((string) $val) ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
        <hr style="margin:2rem 0;">
    <?php endif; ?>

    <!-- Table Data Grid -->
    <h3>Table Data: <code><?= e($selectedTable) ?></code> (<?= count($tableRows) ?> rows shown)</h3>
    <?php if ($tableRows === []): ?>
        <p class="text-muted">No records found in table <strong><?= e($selectedTable) ?></strong>.</p>
    <?php else: ?>
        <div style="overflow-x:auto;">
            <table class="data-table">
                <thead>
                    <tr>
                        <?php foreach (array_keys($tableRows[0]) as $col): ?>
                            <th><?= e($col) ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($tableRows as $r): ?>
                        <tr>
                            <?php foreach ($r as $val): ?>
                                <td><?= e((string) $val) ?></td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>

<?php
require __DIR__ . '/includes/footer.php';
?>
