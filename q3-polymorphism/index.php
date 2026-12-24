<?php
// Name: Mario Elikem Adrah | Student ID: 22461820 | Question 3: Polymorphism
declare(strict_types=1);

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';
require_once __DIR__ . '/checkout.php';

echo "=== Question 3: Polymorphism (Checkout Payment Methods) ===\n\n";

// One of each payment method, all in the same array.
$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111111111111234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.0;
$totalFees = 0.0;

echo "Checkout for GHS " . number_format($amount, 2) . ":\n";
foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo "\nTotal of all fees: GHS " . number_format($totalFees, 2) . "\n";

// Show that an invalid mobile money number is rejected.
echo "\nTesting an invalid mobile money number:\n";
try {
    new MobileMoney(Network::Telecel, '241234567');
    echo "Invalid number accepted (unexpected)\n";
} catch (InvalidArgumentException $e) {
    echo "Invalid number rejected: " . $e->getMessage() . "\n";
}
