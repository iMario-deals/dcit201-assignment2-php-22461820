<?php
// Name: Mario Elikem Adrah | Student ID: 22461820 | Question 4: Abstraction
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        // Write the title as a heading, then the table header and separator row.
        $header = '# ' . $this->title . PHP_EOL . PHP_EOL;
        $header .= '| ' . implode(' | ', $columns) . ' |' . PHP_EOL;
        $header .= '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return $header;
    }

    protected function formatRow(array $row): string
    {
        return '| ' . implode(' | ', array_values($row)) . ' |';
    }

    public function formatFooter(int $count): string
    {
        // A blank line separates the footer from the Markdown table.
        return PHP_EOL . parent::formatFooter($count);
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
