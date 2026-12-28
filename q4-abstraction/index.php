<?php
declare(strict_types=1);
// Name: Amponsah Dennis
// Student ID: 22454570
// Question: Q4 - Abstraction


require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = 'output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }

    $path = $dir . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));

    return $path;
}

$scores = [
    ['Student ID' => '22454570', 'Name' => 'Dennis Amponsah', 'Score' => 88],
    ['Student ID' => '22454571', 'Name' => 'Ama Mensah', 'Score' => 76],
    ['Student ID' => '22454572', 'Name' => 'Kwame Boateng', 'Score' => 91],
];

$csvExporter = new CsvExporter('Lab Scores Report', '2026-12-28');
$mdExporter = new MarkdownExporter('Lab Scores Report', '2026-12-28');

echo "=== CSV Export ===" . PHP_EOL;
echo $csvExporter->export($scores) . PHP_EOL . PHP_EOL;

echo "=== Markdown Export ===" . PHP_EOL;
echo $mdExporter->export($scores) . PHP_EOL . PHP_EOL;

$csvPath = saveReport($csvExporter, $scores, 'lab_scores');
$mdPath = saveReport($mdExporter, $scores, 'lab_scores');

echo "Saved CSV to: {$csvPath}" . PHP_EOL;
echo "Saved Markdown to: {$mdPath}" . PHP_EOL . PHP_EOL;

try {
    $report = new ReportExporter('Test', '2026-12-28');
} catch (Error $e) {
    echo 'Instantiation error caught: ' . $e->getMessage() . PHP_EOL;
}