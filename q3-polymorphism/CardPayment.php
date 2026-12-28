<?php
declare(strict_types=1);
// Name: Amponsah Dennis
// Student ID: 22454570
// Question: Q3 - Polymorphism

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardNumber
    ) {
    }

    public function getName(): string
    {
        $last4 = substr($this->cardNumber, -4);
        return sprintf('Card (**** %s)', $last4);
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}