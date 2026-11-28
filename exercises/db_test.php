<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

echo "<h2>Database Connection Verification Test</h2>";


try {
    $row = db_one('SELECT VERSION() AS version, DATABASE() AS current_db');
    $driver = db_driver_type();
    
    echo "<div style='padding:1rem;background:#dcfce7;border:1px solid #86efac;border-radius:6px;color:#166534;'>";
    echo "<h3>&check; Database Connection Successful!</h3>";
    echo "<p><strong>Active Driver:</strong> " . strtoupper($driver) . "</p>";
    echo "<p><strong>MySQL Server Version:</strong> " . e($row['version'] ?? 'N/A') . "</p>";
    echo "<p><strong>Connected Database:</strong> " . e($row['current_db'] ?? 'N/A') . "</p>";
    echo "</div>";
} catch (DatabaseException $ex) {
    echo "<div style='padding:1rem;background:#fee2e2;border:1px solid #fca5a5;border-radius:6px;color:#991b1b;'>";
    echo "<h3>&cross; Database Connection Failed</h3>";
    echo "<p><strong>Error Message:</strong> " . e($ex->getMessage()) . "</p>";
    echo "<p><strong>Troubleshooting Steps (Section 20):</strong></p>";
    echo "<ol>";
    echo "<li>Ensure MySQL service is started in XAMPP control panel.</li>";
    echo "<li>Import <code>sql/schema.sql</code> into phpMyAdmin.</li>";
    echo "<li>If using ODBC, ensure 64-bit MySQL Connector/ODBC is installed and System DSN <code>campushub</code> is configured.</li>";
    echo "<li>Check credentials in <code>config/config.php</code>.</li>";
    echo "</ol>";
    echo "</div>";
}
