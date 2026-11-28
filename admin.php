<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

require_login('admin'); // Restrict strictly to administrators

// System metrics
$totalUsers = (int) (db_one('SELECT COUNT(*) AS c FROM users')['c'] ?? 0);
$totalStudents = (int) (db_one("SELECT COUNT(*) AS c FROM users WHERE role = 'student'")['c'] ?? 0);
$totalFaculty = (int) (db_one("SELECT COUNT(*) AS c FROM users WHERE role = 'faculty'")['c'] ?? 0);
$totalDocs = (int) (db_one('SELECT COUNT(*) AS c FROM documents')['c'] ?? 0);
$totalMarks = (int) (db_one('SELECT COUNT(*) AS c FROM marks')['c'] ?? 0);

// User roster
$userList = db_select('SELECT id, name, email, enrollment, branch, semester, role, created_at FROM users ORDER BY id DESC');

$pageTitle = 'Admin Management Panel';
require __DIR__ . '/includes/header.php';
?>

<div class="dashboard-header">
    <div>
        <h1>Campus Hub Administration</h1>
        <p class="subtitle">System overview, user role management, and operational diagnostics.</p>
    </div>
    <div>
        <a href="logview.php" class="btn btn-outline">📜 View System Logs</a>
    </div>
</div>

<div class="kpi-grid">
    <div class="kpi-card">
        <span class="kpi-label">Registered Students</span>
        <span class="kpi-value text-primary"><?= $totalStudents ?></span>
        <span class="kpi-sub">Total <?= $totalUsers ?> system users</span>
    </div>
    <div class="kpi-card">
        <span class="kpi-label">Faculty Staff</span>
        <span class="kpi-value"><?= $totalFaculty ?></span>
        <span class="kpi-sub">Instructors &amp; evaluators</span>
    </div>
    <div class="kpi-card">
        <span class="kpi-label">Stored Documents</span>
        <span class="kpi-value text-success"><?= $totalDocs ?></span>
        <span class="kpi-sub">Secure storage</span>
    </div>
    <div class="kpi-card">
        <span class="kpi-label">Marks Recorded</span>
        <span class="kpi-value text-info"><?= $totalMarks ?></span>
        <span class="kpi-sub">Subject evaluations</span>
    </div>
</div>

<div class="card" style="margin-top: 1.5rem;">
    <h2>Registered Users Roster</h2>
    <table class="data-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Enrollment</th>
                <th>Branch</th>
                <th>Sem</th>
                <th>Role</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($userList as $u): ?>
                <tr>
                    <td><?= (int) $u['id'] ?></td>
                    <td><strong><?= e($u['name']) ?></strong></td>
                    <td><?= e($u['email']) ?></td>
                    <td><code><?= e($u['enrollment']) ?></code></td>
                    <td><?= e($u['branch']) ?></td>
                    <td><?= e((string) $u['semester']) ?></td>
                    <td>
                        <span class="tag tag-<?= e($u['role']) ?>"><?= strtoupper(e($u['role'])) ?></span>
                    </td>
                    <td><?= format_date($u['created_at']) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php
require __DIR__ . '/includes/footer.php';
?>
