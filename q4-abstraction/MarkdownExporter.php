<?php
declare(strict_types=1);

// Name: Benjamin Bennin
// Student ID: 22484744
// Question 4: Abstraction

require_once __DIR__ . "/ReportExporter.php";

class MarkdownExporter extends ReportExporter{
    protected function formatHeader(array $columns): string{
        $report = "# " . $this->title . "\n\n";

        $report .= "| " . implode(" | ", $columns) . " |\n";

        $report .= "| " . implode(" | ", array_fill(0, count($columns), "---")) . " |\n";

        return $report;
    }

    protected function formatRow(array $row): string{
        $record = "| " . implode(" | ", $row) . " |\n";

        return $record;
    }

    protected function formatFooter(int $count): string{
        $footer = "\n**Total Records:** " . $count . "\n";

        return $footer;
    }

    public function getFileExtension(): string{
        return "md";
    }
}
