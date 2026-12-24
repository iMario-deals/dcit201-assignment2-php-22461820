<?php
// Name: Mario Elikem Adrah | Student ID: 22461820 | Question 3: Polymorphism
declare(strict_types=1);

// Every payment class must provide both of these methods.
interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}
