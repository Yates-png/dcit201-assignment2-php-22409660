<?php
declare(strict_types=1);

// Name: Harry Philip Yates
// Student ID: 22409660
// Question 2: Inheritance

require_once "Product.php";

class FoodItem extends Product
{
    private string $expiryDate;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        string $expiryDate
    ) {
        parent::__construct($name, $price, $sku);
        $this->expiryDate = $expiryDate;
    }

    public function isExpired(): bool
    {
        $today = new DateTime();
        $expiry = new DateTime($this->expiryDate);

        return $expiry < $today;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . "\nExpiry Date: " . $this->expiryDate
            . "\nExpired: " . ($this->isExpired() ? "Yes" : "No");
    }
}
