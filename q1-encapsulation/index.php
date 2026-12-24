<?php
// Name: Mario Elikem Adrah | Student ID: 22461820 | Question 1: Encapsulation
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

echo "=== Question 1: Encapsulation (Student Academic Record) ===\n\n";

// Create a record with a valid 8-digit ID and a name with extra spaces.
$record = new StudentRecord('22461820', '  Mario Elikem Adrah  ');
echo "Student ID: " . $record->studentId . "\n";
echo "Name (trimmed): " . $record->getName() . "\n\n";

// Valid scores.
echo "Adding valid scores:\n";
echo "DCIT 201 = 85.5 -> " . ($record->addScore('DCIT 201', 85.5) ? 'added' : 'rejected') . "\n";
echo "DCIT 202 = 78.0 -> " . ($record->addScore('DCIT 202', 78.0) ? 'added' : 'rejected') . "\n";
echo "MATH 101 = 62.0 -> " . ($record->addScore('MATH 101', 62.0) ? 'added' : 'rejected') . "\n";

// Invalid scores: above 100, duplicate course, badly formatted course code.
echo "\nTesting invalid scores:\n";
echo "DCIT 203 = 105.0 (above 100) -> "
    . ($record->addScore('DCIT 203', 105.0) ? 'added' : 'rejected') . "\n";
echo "DCIT 201 = 90.0 (duplicate) -> "
    . ($record->addScore('DCIT 201', 90.0) ? 'added' : 'rejected') . "\n";
echo "dcit 204 = 70.0 (bad format) -> "
    . ($record->addScore('dcit 204', 70.0) ? 'added' : 'rejected') . "\n";

echo "\nCourses stored: " . $record->getCourseCount() . "\n";
echo "Average: " . number_format($record->getAverage(), 2) . "\n";

// Grades, including a course that was never added.
echo "\nGrades:\n";
foreach (['DCIT 201', 'DCIT 202', 'MATH 101', 'DCIT 203'] as $courseCode) {
    $score = $record->getScore($courseCode);
    echo "$courseCode: score = " . ($score === null ? 'N/A' : $score)
        . ", grade = " . $record->getGrade($courseCode) . "\n";
}

echo "\nTesting errors with try/catch:\n";

// Empty name is rejected by setName().
try {
    $record->setName('   ');
    echo "Empty name: accepted (unexpected)\n";
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

// Reading a private property from outside is not allowed; PHP throws an Error.
try {
    echo $record->scores;
    echo "\n\$scores was accessed (unexpected)\n";
} catch (Error $e) {
    echo "\$scores cannot be accessed from outside: " . $e->getMessage() . "\n";
}

// Changing a readonly property gives an Error.
try {
    $record->studentId = '11111111';
    echo "Student ID changed (unexpected)\n";
} catch (Error $e) {
    echo "\$studentId cannot be changed: " . $e->getMessage() . "\n";
}

// Invalid student ID when creating a record.
try {
    new StudentRecord('1234', 'Test Student');
    echo "Short ID accepted (unexpected)\n";
} catch (InvalidArgumentException $e) {
    echo "Invalid ID rejected: " . $e->getMessage() . "\n";
}

// Average when no scores exist.
$emptyRecord = new StudentRecord('11112222', 'New Student');
echo "Average with no scores: " . number_format($emptyRecord->getAverage(), 2) . "\n";
