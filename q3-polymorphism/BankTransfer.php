<?php
declare(strict_types=1);
// Name: Amponsah Dennis
// Student ID: 22454570
// Question: Q3 - Polymorphism

require_once 'PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function __construct(
        private string $bankName
    ) {
    }

    public function getName(): string
    {
        return sprintf('Bank Transfer (%s)', $this->bankName);
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}