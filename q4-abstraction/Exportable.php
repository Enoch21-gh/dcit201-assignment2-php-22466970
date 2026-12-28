<?php
declare(strict_types=1);
// Enoch Owusu Bekoe - 22466970 - Question 4

interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}