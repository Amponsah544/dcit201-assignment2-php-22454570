<?php
declare(strict_types=1);
// Name: Amponsah Dennis
// Student ID: 22454570
// Question: Q4 - Abstraction


require_once 'Exportable.php';
require_once 'Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date
    ) {
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $count): string
    {
        return sprintf('Total records: %d | %s', $count, $this->stamp($this->date));
    }

    final public function export(array $rows): string
    {
        $output = [];

        if (!empty($rows)) {
            $columns = array_keys($rows[0]);
            $output[] = $this->formatHeader($columns);

            foreach ($rows as $row) {
                $output[] = $this->formatRow($row);
            }
        }

        $output[] = $this->formatFooter(count($rows));

        return implode(PHP_EOL, $output);
    }
}