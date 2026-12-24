<?php
declare(strict_types=1);

// Name: Benjamin Bennin
// Student ID: 22484744
// Question 2: Inheritance

require_once "ElectronicItem.php";

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGB
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    protected function getAdditionalSummary(): string
    {
        return parent::getAdditionalSummary()
            . " | Storage: " . $this->storageGB . " GB";
    }
}