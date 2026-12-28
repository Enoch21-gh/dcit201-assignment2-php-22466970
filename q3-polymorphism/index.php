<?php
declare(strict_types=1);
// Enoch Owusu Bekoe - 22466970 - Question 3

require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;
    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4111111111111234"),
    new CashPayment(),
    new BankTransfer("Stanbic Bank"),
];

$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, 200) . "\n";
    $totalFees += $method->getFee(200);
}

echo sprintf("\nTotal fees: GHS %.2f\n\n", $totalFees);

try {
    $bad = new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Invalid mobile money rejected: {$e->getMessage()}\n";
}