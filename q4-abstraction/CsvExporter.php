<?php
declare(strict_types=1);

// Name: Benjamin Bennin
// Student ID: 22484744
// Question 4: Abstraction

require_once __DIR__ . "/ReportExporter.php";

class CsvExporter extends ReportExporter{
    protected function formatHeader(array $columns): string{
        return $this->title . "\n"
            . implode(",", $columns) . "\n";
    }

    protected function formatRow(array $row): string{
        return implode(",", $row) . "\n";
    }

    protected function formatFooter(int $count): string{
        return "Total Records: " . $count . "\n";
    }

    public function getFileExtension(): string{
        return "csv";
    }
}