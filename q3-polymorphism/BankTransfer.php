<?php
declare(strict_types=1);

// Name: Benjamin Bennin
// Student ID: 22484744
// Question 3: Polymorphism

require_once "PaymentMethod.php";

class BankTransfer implements PaymentMethod
{
    public function __construct(
        private string $bankName
    ) {
    }

    public function getName(): string
    {
        return "Bank Transfer (" . $this->bankName . ")";
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}