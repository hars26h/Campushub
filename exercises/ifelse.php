<?php
declare(strict_types=1);

// Exercise 8.1: Grade and Remark Assignment
function evaluate_grade(int $score): array
{
    if ($score < 0 || $score > 100) {
        return ['Invalid marks', 'N/A'];
    } elseif ($score >= 85) {
        return ['O', 'Excellent'];
    } elseif ($score >= 70) {
        return ['A', 'Good'];
    } elseif ($score >= 50) {
        return ['B', 'Average'];
    } elseif ($score >= 40) {
        return ['P', 'Pass'];
    } else {
        return ['F', 'Fail'];
    }
}

echo "<h2>Exercise 8.1: Grade and Remarks</h2>";
$scores = [95, 78, 62, 45, 28, 105, -5];
foreach ($scores as $s) {
    [$g, $remark] = evaluate_grade($s);
    echo "Score: {$s} => Grade: <strong>{$g}</strong>, Remark: <em>{$remark}</em><br>";
}

// Exercise 8.2: Leap Year Determination
function is_leap_year(int $year): bool
{
    // Divisible by 4, but not by 100 unless also by 400
    return ($year % 4 === 0 && $year % 100 !== 0) || ($year % 400 === 0);
}

echo "<h2>Exercise 8.2: Leap Year Check</h2>";
$years = [1900, 2000, 2024, 2026];
foreach ($years as $y) {
    echo "Year {$y}: " . (is_leap_year($y) ? 'Leap Year' : 'Not a Leap Year') . "<br>";
}

// Exercise 8.3: Placement Eligibility Three-Tier Rule
function evaluate_placement_tier(float $cgpa, int $attendance): string
{
    if ($cgpa >= 6.0 && $attendance >= 75) {
        return 'Eligible';
    } elseif ($cgpa >= 6.0 && $attendance < 75) {
        return 'Conditional (Attendance Condonation required)';
    } else {
        return 'Not Eligible';
    }
}

echo "<h2>Exercise 8.3: Placement Boundary Value Tests</h2>";
$boundaries = [
    ['cgpa' => 5.99, 'att' => 75],
    ['cgpa' => 6.00, 'att' => 74],
    ['cgpa' => 6.00, 'att' => 75],
];
foreach ($boundaries as $b) {
    echo "CGPA: {$b['cgpa']}, Attendance: {$b['att']}% => " . evaluate_placement_tier($b['cgpa'], $b['att']) . "<br>";
}

// Exercise 8.4: empty(0) demonstration and fix
echo "<h2>Exercise 8.4: empty(0) Trap and Fix</h2>";
$rawMark = '0';
echo "empty('0') evaluates to: " . (empty($rawMark) ? 'TRUE (danger: rejects valid 0 score!)' : 'FALSE') . "<br>";
echo "Safe check: ($rawMark !== '' && is_numeric($rawMark)) evaluates to: " . (($rawMark !== '' && is_numeric($rawMark)) ? 'VALID (accepts score of 0 correctly!)' : 'INVALID') . "<br>";
