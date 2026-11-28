<?php
declare(strict_types=1);

// Exercise 10.1: Weekday switch
function get_weekday_name(int $day): string
{
    switch ($day) {
        case 1: return 'Monday';
        case 2: return 'Tuesday';
        case 3: return 'Wednesday';
        case 4: return 'Thursday';
        case 5: return 'Friday';
        case 6: return 'Saturday';
        case 7: return 'Sunday';
        default: return 'Invalid weekday number (must be 1-7)';
    }
}

echo "<h2>Exercise 10.1: Switch Statement Weekday</h2>";
echo "Day 3: " . get_weekday_name(3) . "<br>";
echo "Day 9: " . get_weekday_name(9) . "<br>";

// Exercise 10.2: Grouped cases for student and guest
$role = 'guest';
switch ($role) {
    case 'student':
    case 'guest':
        $homePage = 'dashboard.php';
        $permissions = ['view_notices', 'view_public_profile'];
        break;
    case 'faculty':
        $homePage = 'enter_marks.php';
        $permissions = ['enter_marks', 'view_roster'];
        break;
    case 'admin':
        $homePage = 'admin.php';
        $permissions = ['manage_users', 'view_logs'];
        break;
    default:
        $homePage = 'login.php';
        $permissions = [];
}

echo "<h2>Exercise 10.2: Grouped Role Handling</h2>";
echo "Role '{$role}' redirected to '{$homePage}' with permissions: " . implode(', ', $permissions) . "<br>";

// Exercise 10.3: Match expression for grade points
function grade_points_match(string $grade): int
{
    return match (strtoupper($grade)) {
        'O' => 10,
        'A+' => 9,
        'A' => 8,
        'B' => 7,
        'C' => 6,
        'P' => 5,
        'F' => 0,
        default => throw new InvalidArgumentException("Unknown grade: {$grade}"),
    };
}

echo "<h2>Exercise 10.3: Match Expression</h2>";
echo "Grade A+ points: " . grade_points_match('A+') . "<br>";
try {
    grade_points_match('Z');
} catch (InvalidArgumentException $e) {
    echo "Caught expected exception for 'Z': <em>" . $e->getMessage() . "</em><br>";
}

// Exercise 10.4: Calculator with switch & zero division protection
function calculate(string $op, float $num1, float $num2): float|string
{
    switch ($op) {
        case 'add': return $num1 + $num2;
        case 'sub': return $num1 - $num2;
        case 'mul': return $num1 * $num2;
        case 'div': 
            if ($num2 === 0.0) {
                return 'Division by zero is undefined!';
            }
            return $num1 / $num2;
        default: return 'Unsupported operation';
    }
}

echo "<h2>Exercise 10.4: Calculator with Guard</h2>";
echo "10 add 5 = " . calculate('add', 10, 5) . "<br>";
echo "10 div 0 = " . calculate('div', 10, 0) . "<br>";
echo "10 div 4 = " . calculate('div', 10, 4) . "<br>";
