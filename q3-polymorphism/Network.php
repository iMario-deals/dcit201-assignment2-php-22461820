<?php
// Name: Mario Elikem Adrah | Student ID: 22461820 | Question 3: Polymorphism
declare(strict_types=1);

// A backed enum: each case has a string value we can read with ->value.
enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}
