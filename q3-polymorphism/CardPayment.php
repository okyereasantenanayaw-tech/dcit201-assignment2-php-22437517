<?php
// Nana Yaw Okyere-Asante, 22437517 - Question 3
declare(strict_types=1);

require_once __DIR__ . '/PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    // Only the last 4 digits are kept, so the full number is never stored.
    private string $lastFour;

    public function __construct(string $cardNumber)
    {
        $digits = str_replace(' ', '', $cardNumber);

        if (preg_match('/^\d{4,}$/D', $digits) !== 1) {
            throw new InvalidArgumentException('Card number must contain at least 4 digits and only digits.');
        }

        $this->lastFour = substr($digits, -4);
    }

    public function getName(): string
    {
        return "Card ending {$this->lastFour}";
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}
