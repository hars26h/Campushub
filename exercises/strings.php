<?php
declare(strict_types=1);

// Exercise 6.1: Clean raw input string
$rawName = '  rAHUL   kumar   sharma  ';
$spaced = preg_replace('/\s+/', ' ', trim($rawName));
$cleanName = ucwords(strtolower($spaced));

echo "<h2>Exercise 6.1: Cleaned Name</h2>";
echo "Raw: '{$rawName}'<br>";
echo "Cleaned: '<strong>{$cleanName}</strong>'<br>";

// Exercise 6.2: Build email and username
[$first, $middle, $last] = explode(' ', $cleanName);
$enrollment = 'CH2201042';

$generatedEmail = strtolower($first . '.' . $last) . '@campus.edu';
$generatedUsername = strtolower(substr($first, 0, 4)) . substr($enrollment, -3);

echo "<h2>Exercise 6.2: Generated Account Credentials</h2>";
echo "Email: {$generatedEmail}<br>";
echo "Username: {$generatedUsername}<br>";

// Exercise 6.3: Verification of domain ending
$testEmail = 'rahul.sharma@campus.edu';
$isValidCampusEmail = str_contains($testEmail, '@') && str_ends_with($testEmail, '@campus.edu');
echo "<h2>Exercise 6.3: Campus Domain Check</h2>";
echo "Email {$testEmail} valid campus email: " . ($isValidCampusEmail ? 'YES' : 'NO') . "<br>";

// Exercise 6.4: Aligned marks table using sprintf and str_pad
echo "<h2>Exercise 6.4: Aligned Subject Columns</h2>";
echo "<pre>";
printf("%-20s | %s\n", "SUBJECT", "MARKS");
echo str_repeat("-", 30) . "\n";
echo str_pad("Mathematics", 20, ".") . " " . sprintf("%3d", 94) . "\n";
echo str_pad("Data Structures", 20, ".") . " " . sprintf("%3d", 88) . "\n";
echo str_pad("Computer Architecture", 20, ".") . " " . sprintf("%3d", 79) . "\n";
echo "</pre>";

// Exercise 6.5: HTML escaping demonstration
$dangerousScript = '<script>alert("XSS Attack!");</script>';
echo "<h2>Exercise 6.5: Output Escaping (XSS Prevention)</h2>";
echo "With htmlspecialchars: " . htmlspecialchars($dangerousScript, ENT_QUOTES, 'UTF-8') . "<br>";
echo "<em>View source to see how the &lt; and &gt; tags are escaped!</em>";
