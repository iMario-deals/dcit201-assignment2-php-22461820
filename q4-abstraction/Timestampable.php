<?php
// Name: Mario Elikem Adrah | Student ID: 22461820 | Question 4: Abstraction
declare(strict_types=1);

// A trait holds a reusable method that classes can "use" without inheriting.
trait Timestampable
{
    public function stamp(string $date): string
    {
        return 'Generated on ' . $date;
    }
}
