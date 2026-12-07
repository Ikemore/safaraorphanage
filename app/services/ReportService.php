<?php

declare(strict_types=1);

class ReportService
{
    public function exportCsv(array $rows, string $filename): string
    {
        $path = app_root() . '/storage/receipts/' . $filename . '.csv';
        $fp = fopen($path, 'wb');
        if ($fp === false) {
            throw new RuntimeException('Unable to create CSV report.');
        }

        foreach ($rows as $row) {
            fputcsv($fp, $row);
        }

        fclose($fp);
        return $path;
    }
}
