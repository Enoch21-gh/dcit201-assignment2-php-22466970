<?php
declare(strict_types=1);
// Enoch Owusu Bekoe - 22466970 - Question 3

require_once __DIR__ . '/PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone
    ) {
        if (!preg_match('/^0\d{9}$/', $phone)) {
            throw new InvalidArgumentException("Phone must be 10 digits starting with 0.");
        }
    }

    public function getName(): string
    {
        return "Mobile Money ({$this->network->value} {$this->phone})";
    }

    public function getFee(float $amount): float
    {
        return $amount * 0.01;
    }
}