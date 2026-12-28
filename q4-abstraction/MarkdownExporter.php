<?php
declare(strict_types=1);

// Name: Harry Philip Yates
// Student ID: 22409660
// Question 4: Abstraction

require_once __DIR__ . "/ReportExporter.php";

class MarkdownExporter extends ReportExporter
{
    protected function getFileExtension(): string
    {
        return "md";
    }

    public function export(array $data): string
    {
        if (empty($data)) {
            return "";
        }

        $columns = array_keys($data[0]);

        $markdown = "# " . $this->getReportTitle() . PHP_EOL . PHP_EOL;

        $markdown .= "| " . implode(" | ", $columns) . " |" . PHP_EOL;
        $markdown .= "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |" . PHP_EOL;

        foreach ($data as $row) {
            $markdown .= "| " . implode(" | ", array_map(
                fn($value) => str_replace("|", "\\|", (string) $value),
                array_values($row)
            )) . " |" . PHP_EOL;
        }

        return $markdown;
    }
}
