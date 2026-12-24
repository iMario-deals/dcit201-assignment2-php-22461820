<?php
// Name: Mario Elikem Adrah | Student ID: 22461820 | Question 3: Polymorphism
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0; // No fee.
    }
}
