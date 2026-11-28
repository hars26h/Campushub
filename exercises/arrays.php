<?php
declare(strict_types=1);

// Exercise 11.1: 5 subjects with highest, lowest, average, and top subject
$marks = [
    'Mathematics' => 92,
    'Data Structures' => 88,
    'Operating Systems' => 74,
    'Digital Electronics' => 69,
    'Computer Networks' => 81,
];

$scores = array_values($marks);
$maxScore = max($scores);
$minScore = min($scores);
$avgScore = round(array_sum($scores) / count($scores), 2);
$topSubject = array_search($maxScore, $marks, true);

echo "<h2>Exercise 11.1: Associative Array Marks Analysis</h2>";
echo "Highest: {$maxScore} (Subject: <strong>{$topSubject}</strong>)<br>";
echo "Lowest: {$minScore}<br>";
echo "Average: {$avgScore}<br>";

// Exercise 11.2: Multidimensional Students Filter & Count per Branch
$students = [
    ['id' => 1, 'name' => 'Asha Verma', 'branch' => 'CSE', 'cgpa' => 8.42],
    ['id' => 2, 'name' => 'Rohan Mehta', 'branch' => 'ECE', 'cgpa' => 7.15],
    ['id' => 3, 'name' => 'Priya Nair', 'branch' => 'CSE', 'cgpa' => 9.01],
    ['id' => 4, 'name' => 'Imran Khan', 'branch' => 'ME', 'cgpa' => 5.80],
    ['id' => 5, 'name' => 'Ananya Sen', 'branch' => 'ECE', 'cgpa' => 8.75],
];

echo "<h2>Exercise 11.2: Students with CGPA > 8.0</h2>";
$highPerformers = array_filter($students, fn($s) => $s['cgpa'] > 8.0);
echo "<ul>";
foreach ($highPerformers as $hp) {
    echo "<li>{$hp['name']} (CGPA: {$hp['cgpa']}, Branch: {$hp['branch']})</li>";
}
echo "</ul>";

$branchCounts = [];
foreach ($students as $s) {
    $branchCounts[$s['branch']] = ($branchCounts[$s['branch']] ?? 0) + 1;
}
echo "Students per branch: <pre>" . print_r($branchCounts, true) . "</pre>";

// Exercise 11.3: Sort by Name (A-Z) and Sort by CGPA (High to Low)
$byName = $students;
usort($byName, fn($a, $b) => strcmp($a['name'], $b['name']));

$byCgpa = $students;
usort($byCgpa, fn($a, $b) => $b['cgpa'] <=> $a['cgpa']);

echo "<h2>Exercise 11.3: Sorted Student Lists</h2>";
echo "<strong>Sorted by Name (A-Z):</strong> " . implode(', ', array_column($byName, 'name')) . "<br>";
echo "<strong>Topper by CGPA:</strong> " . $byCgpa[0]['name'] . " (" . $byCgpa[0]['cgpa'] . ")<br>";

// Exercise 11.4: Unique Email List
$emailList = [
    'asha@campus.edu',
    'rohan@campus.edu',
    'asha@campus.edu',
    'priya@campus.edu',
    'rohan@campus.edu',
];
$uniqueEmails = array_values(array_unique($emailList));
$hasAsha = in_array('asha@campus.edu', $uniqueEmails, true);

echo "<h2>Exercise 11.4: Unique Email List</h2>";
echo "Deduplicated Count: " . count($uniqueEmails) . "<br>";
echo "Is asha@campus.edu present? " . ($hasAsha ? 'YES' : 'NO') . "<br>";

// Exercise 11.5: Notice board sorting (newest first) and slicing
$notices = [
    ['title' => 'Exam Schedule', 'date' => '2026-11-01', 'text' => 'Exams start on Monday.'],
    ['title' => 'Fest Auditions', 'date' => '2026-11-08', 'text' => 'Auditions open.'],
    ['title' => 'Placement Drive', 'date' => '2026-11-03', 'text' => 'TechCorp drive registrations open.'],
    ['title' => 'Doc Verification', 'date' => '2026-11-05', 'text' => 'Upload IDs and marksheets.'],
];

usort($notices, fn($a, $b) => strcmp($b['date'], $a['date']));
$latestThree = array_slice($notices, 0, 3);

echo "<h2>Exercise 11.5: Latest 3 Notices</h2>";
foreach ($latestThree as $n) {
    echo "<div><strong>{$n['title']}</strong> ({$n['date']}) - {$n['text']}</div>";
}
