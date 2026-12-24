<?php
declare(strict_types=1);

// Name: Benjamin Bennin
// Student ID: 22484744
// Question 2: Inheritance

require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";

echo "CAMPUS SHOP PRODUCT SYSTEM\n\n";

$food1 = new FoodItem("Kenkey", 10.00, "FD-001", "2026-07-26");
$food2 = new FoodItem("choco milo", 5.00, "FD-002", "2029-12-04");

$electronic = new ElectronicItem("rice cooker", 320.00, "EL-001", 24);

$phone = new SmartPhone(
    "iphone 12 pro max",
    3600.00,
    "PH-001",
    36,
    128
);

echo "PRODUCT SUMMARIES\n";

echo $food1->getSummary() . "\n";
echo $food2->getSummary() . "\n";
echo $electronic->getSummary() . "\n";
echo $phone->getSummary() . "\n";

echo "\nFOOD EXPIRY CHECK\n";

$today = "2026-12-24";

echo "Kenkey expired: ";
var_dump($food1->isExpired($today));

echo "Choco milo expired: ";
var_dump($food2->isExpired($today));

echo "\nAPPLYING 20% DISCOUNT TO SMARTPHONE\n";

$phone->applyDiscount(20);

echo $phone->getSummary() . "\n";

echo "\nINHERITANCE CHECK\n";

echo "Is SmartPhone an ElectronicItem? ";
var_dump($phone instanceof ElectronicItem);

echo "Is SmartPhone a Product? ";
var_dump($phone instanceof Product);

echo "SmartPhone parent class: " . get_parent_class($phone) . "\n";

echo "ElectronicItem parent class: " . get_parent_class($electronic) . "\n";