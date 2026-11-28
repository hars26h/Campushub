<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';

// Exercise 12.1: is_leap_year
echo "<h2>Exercise 12.1: Leap Year Function</h2>";
echo "2024: " . (is_leap_year(2024) ? 'Leap' : 'Common') . "<br>";
echo "2026: " . (is_leap_year(2026) ? 'Leap' : 'Common') . "<br>";

// Exercise 12.2: calculate_sgpa with credits and grades
echo "<h2>Exercise 12.2: Semester SGPA Calculation</h2>";
$semesterSubjects = [
    ['name' => 'Data Structures', 'credits' => 4, 'grade' => 'O'],   // 4 * 10 = 40
    ['name' => 'DBMS',            'credits' => 4, 'grade' => 'A+'],  // 4 * 9  = 36
    ['name' => 'Maths III',       'credits' => 3, 'grade' => 'A'],   // 3 * 8  = 24
    ['name' => 'Digital Logic',   'credits' => 3, 'grade' => 'B'],   // 3 * 7  = 21
];
$sgpa = calculate_sgpa($semesterSubjects);
echo "Semester SGPA: <strong>{$sgpa}</strong><br>";

// Exercise 12.3: format_date
echo "<h2>Exercise 12.3: Date Formatter</h2>";
echo "Formatted: " . format_date('2026-11-03') . "<br>";

// Exercise 12.4: highest variadic
function highest(int ...$marks): ?int
{
    return $marks === [] ? null : max($marks);
}

echo "<h2>Exercise 12.4: Variadic Function highest()</h2>";
echo "Highest of 3 (75, 88, 92): " . highest(75, 88, 92) . "<br>";
echo "Highest of 6 (45, 99, 81, 72, 60, 95): " . highest(45, 99, 81, 72, 60, 95) . "<br>";
echo "Highest of 0: " . (highest() ?? 'None provided') . "<br>";

// Exercise 12.5: Recursive Factorial with exception
function factorial(int $n): int
{
    if ($n < 0) {
        throw new InvalidArgumentException('Factorial is not defined for negative integers.');
    }
    return $n <= 1 ? 1 : $n * factorial($n - 1);
}

echo "<h2>Exercise 12.5: Recursive Factorial</h2>";
echo "5! = " . factorial(5) . "<br>";
try {
    factorial(-3);
} catch (InvalidArgumentException $e) {
    echo "Caught expected negative factorial exception: <em>" . $e->getMessage() . "</em><br>";
}
