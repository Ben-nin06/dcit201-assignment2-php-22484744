<?php
declare(strict_types=1);

// Name: Benjamin Bennin
// Student ID: 22484744
// Question 3: Polymorphism

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}