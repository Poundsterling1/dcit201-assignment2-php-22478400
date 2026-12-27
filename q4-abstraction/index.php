<?php
// Name: Hafiz Abdul Rahman | Student ID: 22478400 | Question 4
declare(strict_types=1);

require_once __DIR__ . '/Exporters.php';

$rows = [
    ['Student ID' => '22478400', 'Name' => 'Hafiz Abdul Rahman', 'Score' => 85],
    ['Student ID' => '10000001', 'Name' => 'Ama Mensah', 'Score' => 78],
    ['Student ID' => '10000002', 'Name' => 'Boateng, Kofi', 'Score' => 66],
];

$date = date('Y-m-d');
$exporters = [new CsvExporter('Lab Scores', $date), new MarkdownExporter('Lab Scores', $date)];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows);
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter('Lab Scores', $date);
} catch (Error $e) {
    echo "Caught: {$e->getMessage()}\n";
}
