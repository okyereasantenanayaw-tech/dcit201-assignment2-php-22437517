<?php
// Nana Yaw Okyere-Asante, 22437517 - Question 2
declare(strict_types=1);

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/SmartPhone.php';

$today = '2026-12-29';

$rice = new FoodItem('Jasmine Rice 5kg', 120, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 25, 'FD-002', '2026-12-01');
$kettle = new ElectronicItem('Electric Kettle', 180, 'EL-001', 12);
$phone = new SmartPhone('Galaxy A55', 3500, 'PH-001', 24, 128);

foreach ([$rice, $milk, $kettle, $phone] as $product) {
    echo $product->getSummary() . "\n";
}

echo "\nExpiry check on $today\n";
foreach ([$rice, $milk] as $food) {
    echo $food->getSku() . ': ' . ($food->isExpired($today) ? 'expired' : 'not expired') . "\n";
}

$phone->applyDiscount(10);
echo "\nAfter 10% discount: {$phone->getSummary()}\n";
echo 'New price: GHS ' . number_format($phone->getPrice(), 2) . "\n";

echo "\nSmartPhone instanceof Product: " . ($phone instanceof Product ? 'yes' : 'no') . "\n";
echo 'Parent of SmartPhone: ' . get_parent_class($phone) . "\n";
echo 'Parent of ElectronicItem: ' . get_parent_class(ElectronicItem::class) . "\n";

echo "\nCases that should fail\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $e) {
    echo "Bad discount: {$e->getMessage()}\n";
}

try {
    new FoodItem('Bread', 15, 'FD-003', '2026-02-30');
} catch (InvalidArgumentException $e) {
    echo "Bad date: {$e->getMessage()}\n";
}

try {
    new Product('Pen', -2, 'ST-001');
} catch (InvalidArgumentException $e) {
    echo "Bad price: {$e->getMessage()}\n";
}
