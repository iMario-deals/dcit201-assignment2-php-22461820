<?php
// Name: Mario Elikem Adrah | Student ID: 22461820 | Question 2: Inheritance
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(string $name, float $price, string $sku, string $expiryDate)
    {
        // Call the parent constructor to set $name, $price and $sku.
        parent::__construct($name, $price, $sku);

        if (!self::isValidDate($expiryDate)) {
            throw new InvalidArgumentException('Expiry date must be in Y-m-d format.');
        }

        $this->expiryDate = $expiryDate;
    }

    // Checks the Y-m-d shape and that the calendar date really exists.
    private static function isValidDate(string $date): bool
    {
        if (preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $parts) !== 1) {
            return false;
        }

        return checkdate((int) $parts[2], (int) $parts[3], (int) $parts[1]);
    }

    public function isExpired(string $today): bool
    {
        if (!self::isValidDate($today)) {
            throw new InvalidArgumentException('Today must be in Y-m-d format.');
        }

        // Dates in Y-m-d format compare correctly as strings.
        return $today > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ' | Expires: ' . $this->expiryDate;
    }
}
