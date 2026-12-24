<?php
declare(strict_types=1);

// Name: Benjamin Bennin
// Student ID: 22484744
// Question 4: Abstraction

require_once __DIR__ . "/CsvExporter.php";
require_once __DIR__ . "/MarkdownExporter.php";
require_once __DIR__ . "/SaveReport.php";

echo "STUDENT SCORE REPORT SYSTEM\n\n";

$rows = [
    [
        "Student" => "Benjamin",
        "Course" => "DCIT 201",
        "Score" => 85
    ],
    [
        "Student" => "Michael",
        "Course" => "MATH 223",
        "Score" => 76
    ],
    [
        "Student" => "Daniel",
        "Course" => "DCIT 203",
        "Score" => 68
    ]
];

$csvExporter = new CsvExporter("Student Score Report", "2026-12-24");

$markdownExporter = new MarkdownExporter(
    "Student Score Report",
    "2026-12-24"
);

echo "CSV REPORT\n";

echo $csvExporter->export($rows) . "\n";

echo "MARKDOWN REPORT\n";

echo $markdownExporter->export($rows) . "\n";

echo "SAVING REPORTS\n";

$csvPath = saveReport($csvExporter, $rows, "student_scores");

$markdownPath = saveReport($markdownExporter, $rows, "student_scores");

echo "CSV saved to: " . $csvPath . "\n";
echo "Markdown saved to: " . $markdownPath . "\n";

echo "\nTESTING ABSTRACT CLASS\n";

try {
    $report = new ReportExporter("Student Score Report", "2026-12-24");
} catch (Error $e) {
    echo "Error: Cannot create an object of an abstract class.\n";
}