<?php
declare(strict_types=1);

// Name: Benjamin Bennin
// Student ID: 22484744
// Question 2: Inheritance

require_once "Product.php";

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
    }

    protected function getAdditionalSummary(): string
    {
        return " | Warranty: " . $this->warrantyMonths . " months";
    }
}