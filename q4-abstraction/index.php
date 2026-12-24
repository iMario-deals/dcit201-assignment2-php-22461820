<?php
// Name: Mario Elikem Adrah | Student ID: 22461820 | Question 4: Abstraction
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

echo "=== Question 4: Abstraction (Report Exporters) ===\n\n";

$title = 'DCIT 201 Lab Scores';
$date = date('Y-m-d');

// Three rows of student lab scores.
$rows = [
    ['student_id' => '22461820', 'name' => 'Mario Elikem Adrah', 'course' => 'DCIT 201', 'score' => 85],
    ['student_id' => '22461821', 'name' => 'Ama Mensah', 'course' => 'DCIT 201', 'score' => 78],
    ['student_id' => '22461822', 'name' => 'Kofi Boateng', 'course' => 'DCIT 201', 'score' => 62],
];

$csvExporter = new CsvExporter($title, $date);
$markdownExporter = new MarkdownExporter($title, $date);

echo "--- CSV export ---\n";
echo $csvExporter->export($rows) . "\n\n";

echo "--- Markdown export ---\n";
echo $markdownExporter->export($rows) . "\n\n";

echo "Saving files:\n";
echo saveReport($csvExporter, $rows, 'lab-scores') . "\n";
echo saveReport($markdownExporter, $rows, 'lab-scores') . "\n";

// Show that the abstract class cannot be instantiated.
echo "\nTrying to create a ReportExporter object directly:\n";
try {
    new ReportExporter($title, $date);
    echo "Created (unexpected)\n";
} catch (Error $e) {
    echo "Blocked: " . $e->getMessage() . "\n";
}
