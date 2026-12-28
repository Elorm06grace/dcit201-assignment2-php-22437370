<?php
// Priscilla Adzoa Yeboah, 22437370, Question 2
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-12-31');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-01-15');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Tecno Spark', 1500, 'PH-001', 12, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . PHP_EOL;
}

$today = date('Y-m-d');
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ' expired: ' . ($food->isExpired($today) ? 'Yes' : 'No') . PHP_EOL;
}

$phone->applyDiscount(10);
echo 'After discount: ' . $phone->getSummary() . PHP_EOL;

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . PHP_EOL;
}

echo 'SmartPhone is a Product: ' . ($phone instanceof Product ? 'Yes' : 'No') . PHP_EOL;
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . PHP_EOL;
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . PHP_EOL;
