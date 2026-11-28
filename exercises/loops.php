<?php
declare(strict_types=1);

// Exercise 9.1: Multiplication table of 7 up to 10
echo "<h2>Exercise 9.1: Multiplication Table of 7</h2>";
echo "<pre>";
for ($i = 1; $i <= 10; $i++) {
    printf("7 x %2d = %2d\n", $i, 7 * $i);
}
echo "</pre>";

// Exercise 9.2: Extended Marks Table with Pass/Fail and Percentage
$subjects = [
    'DBMS' => 78,
    'Operating Systems' => 85,
    'Computer Networks' => 69,
    'Software Engineering' => 91,
    'Theory of Computation' => 38,
];

$totalObtained = 0;
$maxTotal = count($subjects) * 100;

echo "<h2>Exercise 9.2: Extended Marks Table</h2>";
echo "<table border='1' cellpadding='8' style='border-collapse:collapse;'>";
echo "<tr style='background:#f1f5f9;'><th>Subject</th><th>Marks</th><th>Result</th></tr>";

foreach ($subjects as $subj => $mark) {
    $totalObtained += $mark;
    $passed = $mark >= 40;
    $resultColor = $passed ? 'green' : 'red';
    echo "<tr><td>" . htmlspecialchars($subj) . "</td><td>{$mark}</td><td style='color:{$resultColor};font-weight:bold;'>" . ($passed ? 'Pass' : 'Fail') . "</td></tr>";
}

$pct = ($totalObtained / $maxTotal) * 100;
echo "<tr style='font-weight:bold; background:#e2e8f0;'><td colspan='2'>Aggregate Percentage</td><td>" . round($pct, 2) . "%</td></tr>";
echo "</table>";

// Exercise 9.3: While loop to reverse digits of enrollment number
$enrollmentNum = 2201042;
$original = $enrollmentNum;
$reversed = 0;
while ($enrollmentNum > 0) {
    $digit = $enrollmentNum % 10;
    $reversed = ($reversed * 10) + $digit;
    $enrollmentNum = intdiv($enrollmentNum, 10);
}
echo "<h2>Exercise 9.3: Reverse Digits with While Loop</h2>";
echo "Original: {$original} | Reversed: <strong>{$reversed}</strong><br>";

// Exercise 9.4: Nested loops printing right-angled triangle
echo "<h2>Exercise 9.4: Star Pattern with Nested Loops</h2>";
echo "<pre>";
for ($row = 1; $row <= 5; $row++) {
    for ($col = 1; $col <= $row; $col++) {
        echo "* ";
    }
    echo "\n";
}
echo "</pre>";

// Exercise 9.5: break and continue
echo "<h2>Exercise 9.5: Break and Continue</h2>";
// Find first failed subject
foreach ($subjects as $s => $m) {
    if ($m < 40) {
        echo "First failing subject encountered: <strong>{$s}</strong> ({$m} marks) - stopped search with break.<br>";
        break;
    }
}
// Count subjects above 80
$distinctionCount = 0;
foreach ($subjects as $s => $m) {
    if ($m <= 80) {
        continue;
    }
    $distinctionCount++;
}
echo "Total subjects scoring above 80: <strong>{$distinctionCount}</strong>.<br>";

// Exercise 9.6: Alternate Row Colors using $i % 2
echo "<h2>Exercise 9.6: Alternating Row Colors ($i % 2)</h2>";
echo "<table border='1' cellpadding='6' style='border-collapse:collapse;width:300px;'>";
for ($i = 1; $i <= 10; $i++) {
    $bg = ($i % 2 === 0) ? '#f8fafc' : '#ffffff';
    echo "<tr style='background:{$bg};'><td>Student Row {$i}</td><td>Value: " . ($i * 10) . "</td></tr>";
}
echo "</table>";
