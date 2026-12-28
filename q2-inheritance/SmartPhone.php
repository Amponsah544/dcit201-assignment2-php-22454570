<?php
declare(strict_types=1);

require_once 'ElectronicItem.php';
// Name: Amponsah Dennis
// Student ID: 22454570
// Question: Q2 - Inheritance
class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . sprintf(' | Storage: %dGB', $this->storageGb);
    }
}