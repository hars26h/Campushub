<?php
declare(strict_types=1);

// Single-line comment style 1
# Single-line comment style 2
/* Multi-line comment style 3:
   Campus Hub - Exercise 4.1 & 4.2
   Display student details and formatted dates
*/

$name = 'Asha Verma';
$branch = 'Computer Science & Engineering';
$college = 'Campus Institute of Technology';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Exercise 4 - PHP Syntax &amp; Comments</title>
    <style>
        body { font-family: sans-serif; padding: 2rem; background: #f8fafc; }
        table { border-collapse: collapse; width: 450px; background: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.1); }
        th, td { border: 1px solid #cbd5e1; padding: 10px 14px; text-align: left; }
        th { background: #e2e8f0; }
    </style>
</head>
<body>
    <h2>Exercise 4.1: Student Profile Table</h2>
    <table>
        <tr><th>Field</th><th>Value</th></tr>
        <tr><td>Name</td><td><?= htmlspecialchars($name) ?></td></tr>
        <tr><td>Branch</td><td><?= htmlspecialchars($branch) ?></td></tr>
        <tr><td>College</td><td><?= htmlspecialchars($college) ?></td></tr>
    </table>

    <h2 style="margin-top: 2rem;">Exercise 4.2: Date Formatting Examples</h2>
    <ul>
        <li>Format 1 (d-m-Y): <strong><?= date('d-m-Y') ?></strong></li>
        <li>Format 2 (l j F Y): <strong><?= date('l j F Y') ?></strong></li>
        <li>Format 3 (h:i A): <strong><?= date('h:i A') ?></strong></li>
    </ul>
</body>
</html>
