<?php
// Name: Mario Elikem Adrah | Student ID: 22461820 | Question 2: Inheritance
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class ElectronicItem extends Product
{
    // protected int $warrantyMonths is promoted here so SmartPhone can also use it.
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths,
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Warranty: ' . $this->warrantyMonths . ' months';
    }
}
