<?php
declare(strict_types=1);
// Name: Amponsah Dennis
// Student ID: 22454570
// Question: Q4 - Abstraction


trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on {$date}";
    }
}