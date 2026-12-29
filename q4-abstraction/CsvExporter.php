<?php
// Nana Yaw Okyere-Asante, 22437517 - Question 4
declare(strict_types=1);

require_once __DIR__ . '/ReportExporter.php';

class CsvExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'csv';
    }

    protected function formatHeader(array $columns): string
    {
        return "# {$this->title}\n" . $this->formatRow($columns);
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(
            fn (mixed $value): string => $this->escapeCsv((string) $value),
            $row,
        );

        return implode(',', $cells);
    }

    private function escapeCsv(string $value): string
    {
        if (strpbrk($value, ",\"\r\n") !== false) {
            return '"' . str_replace('"', '""', $value) . '"';
        }

        return $value;
    }
}
