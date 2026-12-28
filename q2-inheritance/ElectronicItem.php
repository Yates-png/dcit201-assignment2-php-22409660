<?php
declare(strict_types=1);

// Name: Harry Philip Yates
// Student ID: 22409660
// Question 2: Inheritance

require_once "Product.php";

class ElectronicItem extends Product
{
    protected int $warrantyMonths;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
        $this->warrantyMonths = $warrantyMonths;
    }

    public function getWarrantyMonths(): int
    {
        return $this->warrantyMonths;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . "\nWarranty: " . $this->warrantyMonths . " months";
    }
}
