<?php
// Name: Mario Elikem Adrah | Student ID: 22461820 | Question 4: Abstraction
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_values($row));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
