<?php
// Name: Mario Elikem Adrah | Student ID: 22461820 | Question 4: Abstraction
declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';

// Abstract: we cannot create a ReportExporter object directly.
// Concrete subclasses (CsvExporter, MarkdownExporter) fill in the missing formatting.
abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date,
    ) {
    }

    // Each subclass decides how to write the header and a single row.
    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    public function formatFooter(int $count): string
    {
        return $this->stamp($this->date) . ' | Records: ' . $count;
    }

    // final: the export steps are fixed for every exporter.
    // Header -> each row -> footer. Subclasses cannot change these steps.
    final public function export(array $rows): string
    {
        if ($rows === []) {
            return $this->formatFooter(0);
        }

        // The column names come from the keys of the first row.
        $columns = array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode(PHP_EOL, $lines);
    }
}
