<?php
declare(strict_types=1);

// Name: Benjamin Bennin
// Student ID: 22484744
// Question 2: Inheritance

require_once "Product.php";

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);

        $date = DateTime::createFromFormat('!Y-m-d', $expiryDate);

        if (!$date || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException(
                "Expiry date must be in Y-m-d format."
            );
        }
    }

    public function isExpired(string $today): bool
    {
        return $this->expiryDate < $today;
    }

    protected function getAdditionalSummary(): string
    {
        return " | Expiry Date: " . $this->expiryDate;
    }
}