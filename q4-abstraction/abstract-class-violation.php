<?php
declare(strict_types=1);

// Name: Harry Philip Yates
// Student ID: 22409660
// Question 4: Abstraction

require_once __DIR__ . "/ReportExporter.php";

// This should fail because ReportExporter is abstract.
$report = new ReportExporter("Test Report");
