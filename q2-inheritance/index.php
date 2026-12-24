<?php
// Name: Mario Elikem Adrah | Student ID: 22461820 | Question 2: Inheritance
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "=== Question 2: Inheritance (Campus Shop Products) ===\n\n";

// One expiry date is in the past and the other is in the future.
$today = date('Y-m-d');
$expiredDate = '2026-12-01';
$freshDate = '2027-06-30';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', $expiredDate);
$milk = new FoodItem('UHT Milk 1L', 18.50, 'FD-002', $freshDate);
$charger = new ElectronicItem('USB-C Charger', 85.00, 'EL-001', 12);
$phone = new SmartPhone('Campus Phone X', 1800.00, 'EL-002', 24, 128);

echo "Summaries:\n";
echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $charger->getSummary() . "\n";
echo $phone->getSummary() . "\n";

echo "\nChecking expiry against today ($today):\n";
echo "Jasmine Rice 5kg expired? " . ($rice->isExpired($today) ? 'yes' : 'no') . "\n";
echo "UHT Milk 1L expired? " . ($milk->isExpired($today) ? 'yes' : 'no') . "\n";

// applyDiscount() is written only in Product, and the phone inherits it.
echo "\nApplying a 10% discount to the phone (inherited from Product):\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n";
echo "New price: GHS " . number_format($phone->getPrice(), 2) . "\n";
echo "Inherited getSku(): " . $phone->getSku() . "\n";

echo "\nChecking that a SmartPhone is a Product:\n";
echo "phone instanceof SmartPhone: " . ($phone instanceof SmartPhone ? 'yes' : 'no') . "\n";
echo "phone instanceof ElectronicItem: " . ($phone instanceof ElectronicItem ? 'yes' : 'no') . "\n";
echo "phone instanceof Product: " . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo "get_parent_class(\$phone): " . get_parent_class($phone) . "\n";
echo "get_parent_class(SmartPhone::class): " . get_parent_class(SmartPhone::class) . "\n";
