<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

echo "<h2>Section 19: PHP Filter Extension Tests</h2>";

// Exercise 19.1: Validate 10 email addresses
$emails = [
    'asha@campus.edu',
    'a@b',
    'asha@@campus.edu',
    'asha verma@campus.edu',
    'admin@college.ac.in',
    'student.123@domain.org',
    '@nodomain.com',
    'missingatsign.com',
    'faculty.ece@campus.edu',
    'quotes"in"@email.com'
];

echo "<h3>Exercise 19.1: Email Address Validation</h3><ul>";
foreach ($emails as $em) {
    $valid = filter_var($em, FILTER_VALIDATE_EMAIL) !== false;
    $color = $valid ? 'green' : 'red';
    echo "<li><code>" . e($em) . "</code> &rarr; <strong style='color:{$color};'>" . ($valid ? 'VALID' : 'INVALID') . "</strong></li>";
}
echo "</ul>";

// Exercise 19.2: Validate marks 0 to 100 with boundary checks
$testMarks = ['0', '100', '101', '7.5', 'abc', ''];
echo "<h3>Exercise 19.2: Integer Range Validation (0 - 100)</h3><ul>";
foreach ($testMarks as $tm) {
    $val = filter_var($tm, FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 100]]);
    $status = ($val !== false) ? "Valid integer: {$val}" : "Rejected as invalid";
    echo "<li>Input <code>" . e($tm === '' ? '[empty]' : $tm) . "</code> &rarr; {$status}</li>";
}
echo "</ul>";

// Exercise 19.4: Project Link URL Validation
$testUrls = [
    'https://github.com/campushub/project',
    'http://localhost:8000/demo',
    'ftp://fileserver.local',
    'javascript:alert(1)',
];

echo "<h3>Exercise 19.4: Safe Project Link URL Check (http/https only)</h3><ul>";
foreach ($testUrls as $url) {
    $filtered = filter_var($url, FILTER_VALIDATE_URL);
    $parsed = parse_url((string) $filtered);
    $isHttp = $filtered !== false && in_array($parsed['scheme'] ?? '', ['http', 'https'], true);
    echo "<li><code>" . e($url) . "</code> &rarr; " . ($isHttp ? '<strong style="color:green;">ACCEPT</strong>' : '<strong style="color:red;">REJECT</strong>') . "</li>";
}
echo "</ul>";

// Exercise 19.5: FILTER_VALIDATE_EMAIL vs FILTER_SANITIZE_EMAIL
$malformed = 'asha@@campus.edu';
echo "<h3>Exercise 19.5: Validate vs Sanitize</h3>";
echo "Input: <code>{$malformed}</code><br>";
echo "FILTER_VALIDATE_EMAIL result: " . (filter_var($malformed, FILTER_VALIDATE_EMAIL) === false ? 'FALSE (safely rejected)' : 'ACCEPTED') . "<br>";
echo "FILTER_SANITIZE_EMAIL result: <code>" . filter_var($malformed, FILTER_SANITIZE_EMAIL) . "</code> (retains invalid double @@ without rejecting)<br>";
echo "<em>Conclusion: Always VALIDATE untrusted input; do not sanitize as a substitute for validation!</em>";
