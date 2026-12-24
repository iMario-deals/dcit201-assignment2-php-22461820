<?php
// Name: Mario Elikem Adrah | Student ID: 22461820 | Question 2: Inheritance
declare(strict_types=1);

require_once __DIR__ . '/ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    private int $storageGb;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        int $storageGb,
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
        $this->storageGb = $storageGb;
    }

    public function getSummary(): string
    {
        // Builds on the summary from ElectronicItem (which builds on Product).
        return parent::getSummary() . ' | Storage: ' . $this->storageGb . ' GB';
    }
}
