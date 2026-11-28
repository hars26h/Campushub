<?php
declare(strict_types=1);

// Exercise 7.1: Percentage to CGPA calculation
$subjectMarks = [85, 78, 92, 88, 76];
$totalScore = array_sum($subjectMarks);
$maxTotal = count($subjectMarks) * 100;
$percentage = ($totalScore / $maxTotal) * 100;
$cgpa = round($percentage / 9.5, 2);

echo "<h2>Exercise 7.1: Aggregate Marks to CGPA</h2>";
echo "Total Obtained: {$totalScore} / {$maxTotal}<br>";
echo "Percentage: {$percentage}%<br>";
echo "Calculated CGPA: <strong>{$cgpa}</strong><br>";

// Exercise 7.2: Examination Hall Ticket Eligibility Expression
function check_exam_eligibility(int $attendance, int $backlogs, bool $medicalCert): bool
{
    // A student can sit the exam if attendance is at least 75 and backlogs are at most 2,
    // or if a medical certificate flag is true.
    return ($attendance >= 75 && $backlogs <= 2) || $medicalCert;
}

echo "<h2>Exercise 7.2: Exam Eligibility Compound Logic</h2>";
$testCases = [
    ['att' => 80, 'back' => 1, 'med' => false],
    ['att' => 60, 'back' => 1, 'med' => true],
    ['att' => 70, 'back' => 0, 'med' => false],
    ['att' => 85, 'back' => 3, 'med' => false],
];

foreach ($testCases as $tc) {
    $ok = check_exam_eligibility($tc['att'], $tc['back'], $tc['med']);
    echo "Attendance: {$tc['att']}%, Backlogs: {$tc['back']}, Medical: " . ($tc['med'] ? 'Yes' : 'No') . " => Result: <strong>" . ($ok ? 'ALLOW' : 'DENY') . "</strong><br>";
}

// Exercise 7.3: Loose vs Strict Equality
echo "<h2>Exercise 7.3: Loose vs Strict Equality Comparison</h2>";
echo "<pre>";
echo "0 == 'abc': "; var_dump(0 == 'abc'); // Note: In PHP 8+, non-numeric strings compare as false against 0!
echo "'1' == '01': "; var_dump('1' == '01'); // bool(true)
echo "100 == '1e2': "; var_dump(100 == '1e2'); // bool(true)
echo "null ?? 'default': "; var_dump(null ?? 'default'); // string 'default'
echo "</pre>";

// Exercise 7.4: Guarded Division to avoid DivisionByZeroError
echo "<h2>Exercise 7.4: Guarded Division by Zero</h2>";
$total = 450;
$subjects = 0;
if ($subjects <= 0) {
    echo "Check triggered: Cannot compute average marks because number of subjects is {$subjects}.<br>";
} else {
    echo "Average marks: " . ($total / $subjects) . "<br>";
}
