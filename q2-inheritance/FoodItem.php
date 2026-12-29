<?php
// Nana Yaw Okyere-Asante, 22437517 - Question 2
declare(strict_types=1);

require_once __DIR__ . '/Product.php';

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(string $name, float $price, string $sku, string $expiryDate)
    {
        parent::__construct($name, $price, $sku);
        $this->expiryDate = $this->checkDate($expiryDate);
    }

    // An item is still good on its expiry date and expired from the next day.
    public function isExpired(string $today): bool
    {
        return $this->checkDate($today) > $this->expiryDate;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . ", expires {$this->expiryDate}";
    }

    private function checkDate(string $date): string
    {
        $parsed = DateTimeImmutable::createFromFormat('!Y-m-d', $date);

        if ($parsed === false || $parsed->format('Y-m-d') !== $date) {
            throw new InvalidArgumentException("Invalid date '$date'. Use Y-m-d.");
        }

        return $date;
    }
}
