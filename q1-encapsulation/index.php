<?php
declare(strict_types=1);

// Name: Harry Philip Yates
// Student ID: 22409660
// Question 1: Encapsulation Testing



require_once 'StudentRecord.php';

echo "===== STUDENT ACADEMIC RECORD =====\n\n";

// Create student record
$record = new StudentRecord("22409660", "Harry Philip Yates");

echo "Student ID: " . $record->studentId . "\n";
echo "Student Name: " . $record->getName() . "\n\n";

// Add valid scores
echo "Adding Scores:\n";

var_dump($record->addScore("DCIT 201", 85.0));
var_dump($record->addScore("DCIT 202", 76.0));
var_dump($record->addScore("DCIT 203", 68.0));

// Test invalid scores
echo "\nTesting Invalid Scores:\n";

var_dump($record->addScore("DCIT 204", 120.0));
var_dump($record->addScore("DCIT 201", 90.0));
var_dump($record->addScore("DCIT201", 80.0));

// Display results
echo "\nTotal Courses: " . $record->getCourseCount() . "\n";
echo "Average Score: " . $record->getAverage() . "\n";

// Display grades
echo "\nGrades:\n";
echo "DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
echo "DCIT 202: " . $record->getGrade("DCIT 202") . "\n";
echo "DCIT 203: " . $record->getGrade("DCIT 203") . "\n";
echo "DCIT 204: " . $record->getGrade("DCIT 204") . "\n";

// Test empty name
echo "\nTesting Empty Name:\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}

// Test private scores
echo "\nTesting Private Scores:\n";

try {
    $record->scores;
} catch (Error $e) {
    echo "Cannot access private scores.\n";
}

// Test readonly student ID
echo "\nTesting Readonly Student ID:\n";

try {
    $record->studentId = "12345678";
} catch (Error $e) {
    echo "Cannot change readonly student ID.\n";
// Test invalid student ID
echo "\nTesting Invalid Student ID:\n";

try {
    $badRecord = new StudentRecord("12345", "John");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "\n";
}

// Test average with no scores
echo "\nTesting Empty Record Average:\n";

$emptyRecord = new StudentRecord("12345678", "John");
echo "Average: " . $emptyRecord->getAverage() . "\n";

}

echo "\n===== END OF TEST =====\n";

