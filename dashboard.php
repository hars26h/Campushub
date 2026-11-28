<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

require_login(); // Enforces active session, timeout, and authentication

$user = current_user();

// Retrieve fresh user record from database (attendance, backlogs, etc.)
$studentInfo = db_one(
    'SELECT name, email, enrollment, branch, semester, role, attendance, backlogs, created_at 
     FROM users 
     WHERE id = ?',
    [$user['id']]
) ?? $user;

$attendance = (int) ($studentInfo['attendance'] ?? 75);
$backlogs = (int) ($studentInfo['backlogs'] ?? 0);

// Load marks for the student
$marksRows = db_select(
    'SELECT id, subject, marks, max_marks 
     FROM marks 
     WHERE user_id = ? 
     ORDER BY subject ASC',
    [$user['id']]
);

// Calculate totals and statistics
$totalObtained = 0.0;
$totalMax = 0.0;
$marksList = [];

foreach ($marksRows as $m) {
    $totalObtained += (float) $m['marks'];
    $totalMax += (float) $m['max_marks'];
    $marksList[] = (float) $m['marks'];
}

$overallPercentage = $totalMax > 0 ? percentage($totalObtained, $totalMax) : 0.0;
$cgpa = round($overallPercentage / 9.5, 2); // University standard conversion (Exercise 7.1)
$overallGrade = grade_from_percentage($overallPercentage);
$avgMark = average(...$marksList);

// Placement Drive Eligibility Evaluation (Section 8)
$isEligible = false;
$eligibilityStatus = 'Not eligible';
$eligibilityClass = 'badge-danger';

if ($cgpa >= 6.0 && $backlogs === 0) {
    if ($attendance >= 75) {
        $eligibilityStatus = 'Eligible for the campus placement drive';
        $eligibilityClass = 'badge-success';
        $isEligible = true;
    } else {
        $eligibilityStatus = 'Eligible after attendance condonation';
        $eligibilityClass = 'badge-warning';
    }
} else {
    $eligibilityStatus = 'Not eligible (Min 6.0 CGPA & 0 backlogs required)';
    $eligibilityClass = 'badge-danger';
}

// Load uploaded documents for this student
$documents = db_select(
    'SELECT id, original_name, stored_name, file_size, uploaded_at 
     FROM documents 
     WHERE user_id = ? 
     ORDER BY uploaded_at DESC',
    [$user['id']]
);

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>

<div class="dashboard-header">
    <div class="welcome-box">
        <h1>Welcome, <?= e($studentInfo['name']) ?></h1>
        <p class="subtitle">Enrollment No: <strong><?= e($studentInfo['enrollment']) ?></strong> &bull; Department: <strong><?= e($studentInfo['branch']) ?></strong> (Semester <?= e((string) $studentInfo['semester']) ?>)</p>
    </div>
    <div class="role-badge-box">
        <span class="tag tag-<?= e($user['role']) ?>"><?= strtoupper(e($user['role'])) ?> PORTAL</span>
    </div>
</div>

<?php if ($user['role'] === 'faculty'): ?>
    <div class="alert alert-info">
        <strong>Faculty Actions:</strong> You have faculty privileges. You can enter and update student subject marks on the <a href="enter_marks.php">Enter Marks Page</a>.
    </div>
<?php elseif ($user['role'] === 'admin'): ?>
    <div class="alert alert-info">
        <strong>Administrator Actions:</strong> You have system administrator access. Visit the <a href="admin.php">Admin Panel</a> or check <a href="logview.php">Application Logs</a>.
    </div>
<?php endif; ?>

<!-- Interactive Theme Studio Showcase Bar (Exercise 16.2 & Theme Architecture) -->
<div class="card theme-studio-dashboard-card" style="margin-top: 1.25rem;">
    <div class="theme-dashboard-flex">
        <div class="theme-dashboard-info">
            <span class="theme-dashboard-badge">🎨 Theme Studio</span>
            <h3 style="margin: 0.35rem 0 0.25rem 0;">Explore 4 Designer Themes in Light &amp; Dark Mode</h3>
            <p style="margin: 0; font-size: 0.9rem; color: var(--text-muted);">Switch between any palette below to watch the KPI cards, tables, badges, and placement tracker transform instantly.</p>
        </div>
        <div class="theme-dashboard-controls">
            <div class="theme-selector-chips" role="radiogroup" aria-label="Dashboard Theme Selector">
                <button type="button" class="theme-chip-btn" data-palette-target="midnight-indigo" title="Midnight Indigo Theme">
                    <span class="chip-color-swatches">
                        <span class="chip-dot" style="background:#2E3A8C;"></span>
                        <span class="chip-dot" style="background:#8B5CF6;"></span>
                    </span>
                    <span class="chip-name">Midnight Indigo</span>
                </button>
                <button type="button" class="theme-chip-btn" data-palette-target="cherry-alabaster" title="Cherry &amp; Alabaster Theme">
                    <span class="chip-color-swatches">
                        <span class="chip-dot" style="background:#C51D34;"></span>
                        <span class="chip-dot" style="background:#E07A8A;"></span>
                    </span>
                    <span class="chip-name">Cherry &amp; Alabaster</span>
                </button>
                <button type="button" class="theme-chip-btn" data-palette-target="matcha-cream" title="Matcha &amp; Cream Theme">
                    <span class="chip-color-swatches">
                        <span class="chip-dot" style="background:#4A7C59;"></span>
                        <span class="chip-dot" style="background:#7A8B53;"></span>
                    </span>
                    <span class="chip-name">Matcha &amp; Cream</span>
                </button>
                <button type="button" class="theme-chip-btn" data-palette-target="lavender-graphite" title="Lavender &amp; Graphite Theme">
                    <span class="chip-color-swatches">
                        <span class="chip-dot" style="background:#7C66DC;"></span>
                        <span class="chip-dot" style="background:#A78BFA;"></span>
                    </span>
                    <span class="chip-name">Lavender &amp; Graphite</span>
                </button>
            </div>
            <button type="button" class="btn btn-secondary dashboard-mode-btn" id="dashboard-mode-toggle" title="Toggle Light / Dark mode">
                <span class="dashboard-mode-icon">🌙</span>
                <span class="dashboard-mode-label">Dark Mode</span>
            </button>
        </div>
    </div>
</div>

<!-- Performance KPI Cards -->
<div class="kpi-grid">
    <div class="kpi-card">
        <span class="kpi-label">Cumulative GPA</span>
        <span class="kpi-value text-primary"><?= number_format($cgpa, 2) ?></span>
        <span class="kpi-sub">Overall <?= $overallPercentage ?>%</span>
    </div>
    <div class="kpi-card">
        <span class="kpi-label">Overall Grade</span>
        <span class="kpi-value"><?= e($overallGrade) ?></span>
        <span class="kpi-sub">Grade Letter</span>
    </div>
    <div class="kpi-card">
        <span class="kpi-label">Attendance</span>
        <span class="kpi-value <?= $attendance >= 75 ? 'text-success' : 'text-danger' ?>"><?= $attendance ?>%</span>
        <span class="kpi-sub"><?= $attendance >= 75 ? 'Meets threshold' : 'Attendance shortage' ?></span>
    </div>
    <div class="kpi-card">
        <span class="kpi-label">Placement Eligibility</span>
        <span class="badge <?= $eligibilityClass ?>" style="margin-top: 0.5rem; display: inline-block; font-size: 0.85rem;"><?= e($eligibilityStatus) ?></span>
        <span class="kpi-sub">Backlogs: <?= $backlogs ?></span>
    </div>
</div>

<!-- Academic Marks Table -->
<div class="card" style="margin-top: 1.5rem;">
    <div class="card-header-flex">
        <h2>Academic Subject Performance</h2>
        <?php if ($user['role'] === 'faculty'): ?>
            <a href="enter_marks.php" class="btn btn-sm btn-outline">+ Update Marks</a>
        <?php endif; ?>
    </div>

    <?php if ($marksRows === []): ?>
        <p class="text-muted">No marks records have been posted for this account yet.</p>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Subject Name</th>
                    <th>Marks Obtained</th>
                    <th>Maximum</th>
                    <th>Percentage</th>
                    <th>Grade</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $idx = 1; foreach ($marksRows as $row): 
                    $p = percentage((float) $row['marks'], (float) $row['max_marks']);
                    $grade = grade_from_percentage($p);
                    $pass = $p >= 40;
                ?>
                    <tr>
                        <td><?= $idx++ ?></td>
                        <td><strong><?= e($row['subject']) ?></strong></td>
                        <td><?= e((string) $row['marks']) ?></td>
                        <td><?= e((string) $row['max_marks']) ?></td>
                        <td><?= $p ?>%</td>
                        <td><span class="grade-pill"><?= e($grade) ?></span></td>
                        <td>
                            <span class="badge <?= $pass ? 'badge-success' : 'badge-danger' ?>">
                                <?= $pass ? 'Pass' : 'Fail' ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr class="table-summary-row">
                    <th colspan="2">Aggregate Total / Average</th>
                    <th><?= $totalObtained ?></th>
                    <th><?= $totalMax ?></th>
                    <th><?= $overallPercentage ?>%</th>
                    <th><?= e($overallGrade) ?></th>
                    <th>Avg: <?= $avgMark ?></th>
                </tr>
            </tfoot>
        </table>
    <?php endif; ?>
</div>

<!-- Uploaded Documents Vault -->
<div class="card" style="margin-top: 1.5rem;">
    <div class="card-header-flex">
        <h2>Uploaded Documents Vault</h2>
        <a href="upload.php" class="btn btn-sm btn-primary">📤 Upload New Document</a>
    </div>

    <?php if ($documents === []): ?>
        <p class="text-muted">No documents uploaded yet. You can upload marksheets or ID proofs in PDF, JPG, or PNG format.</p>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Original Filename</th>
                    <th>File Size</th>
                    <th>Uploaded Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php $docIndex = 1; foreach ($documents as $doc): ?>
                    <tr>
                        <td><?= $docIndex++ ?></td>
                        <td>📄 <?= e($doc['original_name']) ?></td>
                        <td><?= round((int) $doc['file_size'] / 1024, 1) ?> KB</td>
                        <td><?= format_date($doc['uploaded_at']) ?></td>
                        <td>
                            <a href="download.php?id=<?= (int) $doc['id'] ?>" class="btn btn-sm btn-outline">
                                Download
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php
require __DIR__ . '/includes/footer.php';
?>
