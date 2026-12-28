<?php
declare(strict_types=1);
// Enoch Owusu Bekoe - 22466970 - Question 2

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 25.00, "FD-002", "2026-12-01");
$tv = new ElectronicItem("Samsung TV 43in", 3500.00, "EL-001", 24);
$phone = new SmartPhone("iPhone 15", 9000.00, "EL-002", 12, 256);

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $tv->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

$today = "2026-12-28";
echo "Rice expired? " . ($rice->isExpired($today) ? "Yes" : "No") . "\n";
echo "Milk expired? " . ($milk->isExpired($today) ? "Yes" : "No") . "\n\n";

$phone->applyDiscount(10);
echo "After 10% discount:\n";
echo $phone->getSummary() . "\n\n";

var_dump($phone instanceof Product);
var_dump($phone instanceof ElectronicItem);
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class($tv) . "\n";