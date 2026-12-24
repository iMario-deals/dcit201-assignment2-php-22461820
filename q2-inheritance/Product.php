<?php
// Name: Mario Elikem Adrah | Student ID: 22461820 | Question 2: Inheritance
declare(strict_types=1);

class Product
{
    // Constructor property promotion:
    // protected = this class and its subclasses can use these properties.
    // private = only Product can use $sku, not any subclass.
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku,
    ) {
    }

    // final means subclasses cannot override this method.
    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    // Defined only here. Every subclass inherits this method as it is.
    public function applyDiscount(float $percent): void
    {
        if ($percent < 0 || $percent > 100) {
            throw new InvalidArgumentException('Discount must be between 0 and 100.');
        }

        $this->price = $this->price - ($this->price * $percent / 100);
    }

    public function getSummary(): string
    {
        return $this->name . ' (' . $this->sku . ') - GHS ' . number_format($this->price, 2);
    }
}
