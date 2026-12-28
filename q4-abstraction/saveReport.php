<?php
declare(strict_types=1);

// Name: Harry Philip Yates
// Student ID: 22409660
// Question 4: Abstraction

require_once __DIR__ . "/ReportExporter.php";

function saveReport(ReportExporter $exporter, array $data): string
{
    $content = $exporter->export($data);

    $filePath = __DIR__ . "/" . $exporter->getFileName();

    $result = file_put_contents($filePath, $content);

    if ($result === false) {
        throw new RuntimeException("Could not save report.");
    }

    return $filePath;
}
