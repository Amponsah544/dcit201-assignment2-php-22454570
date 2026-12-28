<?php
declare(strict_types=1);
// Name: Amponsah Dennis
// Student ID: 22454570
// Question: Q4 - Abstraction


interface Exportable
{
    public function export(array $rows): string;
    public function getFileExtension(): string;
}