<?php
declare(strict_types=1);
// Enoch Owusu Bekoe - 22466970 - Question 4

require_once __DIR__ . '/Exportable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {}

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return "{$count} record(s) - " . $this->stamp($this->date);
    }

    final public function export(array $rows): string
    {
        if (empty($rows)) {
            return $this->formatFooter(0);
        }
        $lines = [];
        $lines[] = $this->formatHeader(array_keys($rows[0]));
        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }
        $lines[] = $this->formatFooter(count($rows));
        return implode("\n", $lines);
    }
}