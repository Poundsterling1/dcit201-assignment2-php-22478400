<?php
// Name: Hafiz Abdul Rahman | Student ID: 22478400 | Question 2
declare(strict_types=1);

require_once __DIR__ . '/Products.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-08-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-11-15');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A15', 2000, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

$today = date('Y-m-d');
foreach ([$rice, $milk] as $food) {
    echo "{$food->getSku()} expired on $today? " . ($food->isExpired($today) ? 'Yes' : 'No') . "\n";
}

$phone->applyDiscount(10);
echo "After 10% discount: {$phone->getSummary()}\n";
echo "New price: {$phone->getPrice()}\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Caught: {$e->getMessage()}\n";
}

echo 'Phone instanceof Product? ' . ($phone instanceof Product ? 'Yes' : 'No') . "\n";
$class = get_class($phone);
while ($parent = get_parent_class($class)) {
    echo "Parent of $class is $parent\n";
    $class = $parent;
}
