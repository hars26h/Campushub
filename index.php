<?php
declare(strict_types=1);

$pageTitle = 'Home';
require __DIR__ . '/includes/header.php';
?>

<div class="hero-section">
    <h1>Welcome to Campus Hub</h1>
    <p class="subtitle">Complete Student Information &amp; Academic Management Portal</p>
    <div class="badge-row">
        <span class="chip">PHP 8.2+</span>
        <span class="chip">Strict Types</span>
        <span class="chip">PHP ODBC / MySQL</span>
        <span class="chip">CSRF &amp; XSS Protected</span>
        <span class="chip">Session Security</span>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <h2>About Campus Hub</h2>
        <p>Campus Hub is an end-to-end student academic portal developed for the BTech curriculum. It consolidates student registration, authentication, academic performance tracking, placement eligibility evaluation, secure document uploads, and notice management.</p>
        
        <p><strong>System Status:</strong></p>
        <ul class="styled-list">
            <li><strong>Server Date:</strong> <?= date('l, d F Y') ?></li>
            <li><strong>Server Time:</strong> <?= date('H:i:s T') ?></li>
            <li><strong>PHP Version:</strong> <?= PHP_VERSION ?></li>
            <li><strong>Security:</strong> CSRF Tokens, Parameterized SQL, Password Hashing (BCrypt), Strict Output Escaping</li>
        </ul>

        <?php if (!is_logged_in()): ?>
            <div class="btn-group" style="margin-top: 1.5rem;">
                <a href="login.php" class="btn btn-primary">Login to Portal</a>
                <a href="register.php" class="btn btn-secondary">Student Registration</a>
            </div>
        <?php else: ?>
            <div class="btn-group" style="margin-top: 1.5rem;">
                <a href="dashboard.php" class="btn btn-primary">Go to My Dashboard &rarr;</a>
            </div>
        <?php endif; ?>
    </div>

    <div class="card">
        <h2>Quick Demo Credentials</h2>
        <p>Use these pre-configured accounts to evaluate different user roles:</p>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Role</th>
                    <th>Email</th>
                    <th>Password</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td><span class="tag tag-student">Student</span></td>
                    <td><code>asha@campus.edu</code></td>
                    <td><code>Student@123</code></td>
                </tr>
                <tr>
                    <td><span class="tag tag-faculty">Faculty</span></td>
                    <td><code>faculty@campus.edu</code></td>
                    <td><code>Faculty@123</code></td>
                </tr>
                <tr>
                    <td><span class="tag tag-admin">Admin</span></td>
                    <td><code>admin@campus.edu</code></td>
                    <td><code>Admin@123</code></td>
                </tr>
            </tbody>
        </table>

        <h3 style="margin-top: 1.25rem;">Core Portal Modules</h3>
        <ul class="features-list">
            <li><a href="notices.php">📢 Public Notice Board</a> (Search &amp; Pagination)</li>
            <li><a href="register.php">📝 Registration Module</a> (Filter Extension &amp; Validation)</li>
            <li><a href="dashboard.php">📊 Academic Dashboard</a> (Marks, CGPA &amp; Placement Eligibility)</li>
            <li><a href="upload.php">📁 Document Vault</a> (MIME-checked File Uploads)</li>
        </ul>
    </div>
</div>

<?php
require __DIR__ . '/includes/footer.php';
?>
