<?php
declare(strict_types=1);

// Name: Benjamin Bennin
// Student ID: 22484744
// Question 3: Polymorphism

require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";
require_once "Checkout.php";

echo "ONLINE CHECKOUT SYSTEM\n";

$amount = 200.00;

$payments = [
    new MobileMoney(Network::MTN, "0534778243"),
    new CardPayment("6454564892445678"),
    new CashPayment(),
    new BankTransfer("CalBank")
];

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, $amount) . "\n\n";

    $totalFees += $payment->getFee($amount);
}

echo "TOTAL FEES: GHS " . number_format($totalFees, 2) . "\n";

echo "\nTESTING INVALID MOBILE MONEY NUMBER\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "2468");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}