<?php
declare(strict_types=1);

// Name: Harry Philip Yates
// Student ID: 22409660
// Question 4: Abstraction

require_once __DIR__ . "/ReportExporter.php";

class CsvExporter extends ReportExporter
{
    protected function getFileExtension(): string
    {
        return "csv";
    }

    public function export(array $data): string
    {
        if (empty($data)) {
            return "";
        }

        $output = fopen("php://temp", "r+");

        if ($output === false) {
            throw new RuntimeException("Could not create CSV output.");
        }

        fputcsv($output, array_keys($data[0]));

        foreach ($data as $row) {
            fputcsv($output, $row);
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv === false ? "" : $csv;
    }
}
