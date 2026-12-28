<?php
declare(strict_types=1);
// Name: Amponsah Dennis
// Student ID: 22454570
// Question: Q2 - Inheritance

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$expiredFood = new FoodItem('Evaporated Milk', 18.50, 'FD-001', '2025-10-15');
$freshFood = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-002', '2027-06-30');
$laptop = new ElectronicItem('HP Pavilion Laptop', 6500.00, 'EL-001', 24);
$phone = new SmartPhone('Samsung Galaxy A54', 3200.00, 'SP-001', 12, 128);

echo $expiredFood->getSummary() . PHP_EOL;
echo $freshFood->getSummary() . PHP_EOL;
echo $laptop->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL . PHP_EOL;

$today = '2026-12-28';
echo "Evaporated Milk expired on {$today}: " . ($expiredFood->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
echo "Jasmine Rice expired on {$today}: " . ($freshFood->isExpired($today) ? 'Yes' : 'No') . PHP_EOL . PHP_EOL;

$phone->applyDiscount(10);
echo "SmartPhone after 10% discount: " . $phone->getSummary() . PHP_EOL . PHP_EOL;

echo "phone instanceof SmartPhone: " . ($phone instanceof SmartPhone ? 'true' : 'false') . PHP_EOL;
echo "phone instanceof ElectronicItem: " . ($phone instanceof ElectronicItem ? 'true' : 'false') . PHP_EOL;
echo "phone instanceof Product: " . ($phone instanceof Product ? 'true' : 'false') . PHP_EOL;
echo "Parent of SmartPhone: " . get_parent_class($phone) . PHP_EOL;
echo "Parent of ElectronicItem: " . get_parent_class(ElectronicItem::class) . PHP_EOL;