<?php
declare(strict_types=1);

// Exercise 5.1 & 5.3: Constants & Data Types
const COLLEGE = 'Campus Institute of Technology';
define('PORTAL_NAME', 'Campus Hub Student Portal');

$name = 'Asha Verma';         // string
$enrollment = 'CH2201042';    // string: preserves leading zeroes
$semester = 5;                // int
$cgpa = 8.42;                 // float
$has_backlog = false;         // bool
$mentor = null;               // null

echo "<h2>Exercise 5.1: Profile Variables & Types</h2>";
echo "Name: {$name}<br>";
echo "Enrollment: {$enrollment}<br>";
echo "Semester: {$semester}<br>";
echo "CGPA: {$cgpa}<br>";
echo "College: " . COLLEGE . "<br>";
echo "<pre>var_dump outputs:\n";
var_dump($name, $enrollment, $semester, $cgpa, $has_backlog, $mentor);
echo "</pre>";

// Exercise 5.2: Comparisons & Floating Point Precision
echo "<h2>Exercise 5.2: Comparisons & Floats</h2>";
echo "<pre>";
echo "10 / 4: "; var_dump(10 / 4); // float(2.5)
echo "10 / 5: "; var_dump(10 / 5); // int(2)
echo "'10' == 10: "; var_dump('10' == 10); // bool(true)
echo "0.1 + 0.2 == 0.3: "; var_dump((0.1 + 0.2) == 0.3); // bool(false) due to IEEE 754 binary floating-point representation
echo "</pre>";

// Exercise 5.4: Static Variable vs Local Variable
function visit_counter(): int
{
    static $count = 0;
    return ++$count;
}

echo "<h2>Exercise 5.4: Static Variable Scope Counter</h2>";
echo "Call 1: " . visit_counter() . "<br>";
echo "Call 2: " . visit_counter() . "<br>";
echo "Call 3: " . visit_counter() . "<br>";
echo "Call 4: " . visit_counter() . "<br>";
echo "Call 5: " . visit_counter() . "<br>";
