<?php
// Name: Mario Elikem Adrah | Student ID: 22461820 | Question 3: Polymorphism
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

// This function only knows the PaymentMethod interface.
// It asks the object for its name and fee, so it works for every payment type.
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return 'Amount: GHS ' . number_format($amount, 2)
        . ' | Method: ' . $method->getName()
        . ' | Fee: GHS ' . number_format($fee, 2)
        . ' | Total: GHS ' . number_format($total, 2);
}
