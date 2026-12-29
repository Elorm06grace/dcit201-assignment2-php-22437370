<?php
// Priscilla Adzoa Yeboah, 22437370, Question 4
declare(strict_types=1);

require_once __DIR__ . '/Reports.php';

$rows = [
    ['ID' => '22000001', 'Name' => 'Ama Mensah', 'Score' => 85],
    ['ID' => '22000002', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['ID' => '22000003', 'Name' => 'Efua Asante', 'Score' => 91],
];

$date = date('Y-m-d');
$exporters = [
    new CsvExporter('Lab Scores', $date),
    new MarkdownExporter('Lab Scores', $date),
];

foreach ($exporters as $exporter) {
    echo $exporter->export($rows) . PHP_EOL;
    echo 'Saved: ' . saveReport($exporter, $rows, 'lab-scores') . PHP_EOL . PHP_EOL;
}

try {
    new ReportExporter('Lab Scores', $date);
} catch (Error $e) {
    echo $e->getMessage() . PHP_EOL;
}
