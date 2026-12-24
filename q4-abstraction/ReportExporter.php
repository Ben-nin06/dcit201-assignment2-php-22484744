<?php
declare(strict_types=1);

// Name: Benjamin Bennin
// Student ID: 22484744
// Question 4: Abstraction

require_once __DIR__ . "/Exportable.php";
require_once __DIR__ . "/Timestampable.php";

abstract class ReportExporter implements Exportable{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    abstract protected function formatFooter(int $count): string;

    final public function export(array $rows): string{
        $columns = array_keys($rows[0] ?? []);

        $report = $this->formatHeader($columns);

        foreach ($rows as $row) {
            $report .= $this->formatRow($row);
        }

        $report .= $this->formatFooter(count($rows));

        $report .= "\n" . $this->stamp($this->date);

        return $report;
    }
}