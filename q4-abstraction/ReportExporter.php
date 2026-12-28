<?php
declare(strict_types=1);

// Name: Harry Philip Yates
// Student ID: 22409660
// Question 4: Abstraction

require_once __DIR__ . "/Exportable.php";
require_once __DIR__ . "/Timestampable.php";

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    protected string $reportTitle;

    public function __construct(string $reportTitle)
    {
        if (trim($reportTitle) === "") {
            throw new InvalidArgumentException("Report title cannot be empty.");
        }

        $this->reportTitle = $reportTitle;
        $this->setCreatedAt();
    }

    abstract protected function getFileExtension(): string;

    public function getReportTitle(): string
    {
        return $this->reportTitle;
    }

    final public function getFileName(): string
    {
        return strtolower(str_replace(" ", "_", $this->reportTitle))
            . "." . $this->getFileExtension();
    }
}
