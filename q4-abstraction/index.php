<?php
declare(strict_types=1);
// Enoch Owusu Bekoe - 22466970 - Question 4

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $dir = __DIR__ . '/output';
    if (!is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
    $path = $dir . '/' . $basename . '.' . $e->getFileExtension();
    file_put_contents($path, $e->export($rows));
    return $path;
}

$rows = [
    ["studentId" => "22466970", "name" => "Enoch Owusu Bekoe", "course" => "DCIT 201", "score" => 85],
    ["studentId" => "22466971", "name" => "Ama Mensah", "course" => "DCIT 201", "score" => 72],
    ["studentId" => "22466972", "name" => "Kwame Boateng", "course" => "DCIT 201", "score" => 58],
];

$csv = new CsvExporter("Lab Scores", "2026-12-28");
$md = new MarkdownExporter("Lab Scores", "2026-12-28");

echo "=== CSV ===\n";
echo $csv->export($rows) . "\n\n";

echo "=== Markdown ===\n";
echo $md->export($rows) . "\n\n";

echo "Saved: " . saveReport($csv, $rows, "lab-scores") . "\n";
echo "Saved: " . saveReport($md, $rows, "lab-scores") . "\n\n";

try {
    $bad = new ReportExporter("Test", "2026-12-28");
} catch (Error $e) {
    echo "Abstract instantiation blocked: {$e->getMessage()}\n";
}