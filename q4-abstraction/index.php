<?php
// Nana Yaw Okyere-Asante, 22437517 - Question 4
declare(strict_types=1);

require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/saveReport.php';

// Keep the output folder inside q4-abstraction wherever the script is run from.
chdir(__DIR__);

$rows = [
    ['ID' => '22437517', 'Name' => 'Nana Yaw Okyere-Asante', 'Score' => 85],
    ['ID' => '10000001', 'Name' => 'Mensah, Ama', 'Score' => 78],
    ['ID' => '10000002', 'Name' => 'Kofi Boateng', 'Score' => 64],
];

$exporters = [
    new CsvExporter('DCIT 201 Lab Scores', '2026-12-29'),
    new MarkdownExporter('DCIT 201 Lab Scores', '2026-12-29'),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

echo "Cases that should fail\n";

try {
    new ReportExporter('Test', '2026-12-29');
} catch (Error $e) {
    echo "Abstract class: {$e->getMessage()}\n";
}

try {
    $exporters[0]->export([]);
} catch (InvalidArgumentException $e) {
    echo "Empty report: {$e->getMessage()}\n";
}
