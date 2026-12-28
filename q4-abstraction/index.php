<?php
declare(strict_types=1);

// Name: Harry Philip Yates
// Student ID: 22409660
// Question 4: Abstraction

require_once __DIR__ . "/CsvExporter.php";
require_once __DIR__ . "/MarkdownExporter.php";
require_once __DIR__ . "/saveReport.php";

echo "===== REPORT EXPORTER TEST =====" . PHP_EOL;

// Sample report data with three rows.
$data = [
    [
        "Student ID" => "22409660",
        "Name" => "Harry Philip Yates",
        "Course" => "DCIT 201",
        "Score" => 85
    ],
    [
        "Student ID" => "22409661",
        "Name" => "Student Two",
        "Course" => "DCIT 202",
        "Score" => 76
    ],
    [
        "Student ID" => "22409662",
        "Name" => "Student Three",
        "Course" => "DCIT 203",
        "Score" => 68
    ]
];

// Create the CSV report.
echo PHP_EOL . "1. CSV EXPORT" . PHP_EOL;

$csvExporter = new CsvExporter("Student Report");

$csvPath = saveReport($csvExporter, $data);

echo "File created: " . basename($csvPath) . PHP_EOL;
echo "Created at: " . $csvExporter->getCreatedAt() . PHP_EOL;
echo file_get_contents($csvPath);

// Create the Markdown report.
echo PHP_EOL . "2. MARKDOWN EXPORT" . PHP_EOL;

$markdownExporter = new MarkdownExporter("Student Report");

$markdownPath = saveReport($markdownExporter, $data);

echo "File created: " . basename($markdownPath) . PHP_EOL;
echo "Created at: " . $markdownExporter->getCreatedAt() . PHP_EOL;
echo file_get_contents($markdownPath);

// Confirm that both files exist.
echo PHP_EOL . "3. FILE EXISTENCE TEST" . PHP_EOL;

echo "CSV file exists: "
    . (file_exists($csvPath) ? "YES" : "NO") . PHP_EOL;

echo "Markdown file exists: "
    . (file_exists($markdownPath) ? "YES" : "NO") . PHP_EOL;
// Test that an abstract class cannot be instantiated.
echo PHP_EOL . "4. ABSTRACT CLASS TEST" . PHP_EOL;

$output = [];
$returnCode = 0;

$command = escapeshellarg(PHP_BINARY) . " "
    . escapeshellarg(__DIR__ . "/abstract-class-violation.php")
    . " 2>&1";

exec($command, $output, $returnCode);

if ($returnCode !== 0) {
    echo "PHP correctly rejected abstract class instantiation." . PHP_EOL;
} else {
    echo "Unexpected result: abstract class was instantiated." . PHP_EOL;
}

echo implode(PHP_EOL, $output) . PHP_EOL;
echo PHP_EOL . "===== END OF TEST =====" . PHP_EOL;
