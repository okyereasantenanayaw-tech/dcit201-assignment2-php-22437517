<?php
// Nana Yaw Okyere-Asante, 22437517 - Question 3
declare(strict_types=1);

require_once __DIR__ . '/checkout.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

$methods = [
    new MobileMoney(Network::MTN, '0241234567'),
    new CardPayment('4111 1111 1111 1234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.0;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

printf("\nTotal fees: GHS %.2f\n", $totalFees);

echo "\nCases that should fail\n";

foreach (['12345', '1241234567', '02412345678'] as $phone) {
    try {
        new MobileMoney(Network::Telecel, $phone);
    } catch (InvalidArgumentException $e) {
        echo "$phone rejected: {$e->getMessage()}\n";
    }
}
