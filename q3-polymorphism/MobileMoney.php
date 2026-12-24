<?php
// Name: Mario Elikem Adrah | Student ID: 22461820 | Question 3: Polymorphism
declare(strict_types=1);

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    private string $phone;

    public function __construct(private Network $network, string $phone)
    {
        // Must be 10 digits and start with 0, e.g. "0241234567".
        if (preg_match('/^0\d{9}$/', $phone) !== 1) {
            throw new InvalidArgumentException('Phone number must be 10 digits starting with 0.');
        }

        $this->phone = $phone;
    }

    public function getName(): string
    {
        return $this->network->value . ' Mobile Money (' . $this->phone . ')';
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01; // 1%
    }
}
