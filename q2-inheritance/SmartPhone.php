<?php
declare(strict_types=1);

// Name: Harry Philip Yates
// Student ID: 22409660
// Question 2: Inheritance

require_once "ElectronicItem.php";

class SmartPhone extends ElectronicItem
{
    private string $brand;
    private string $model;
    private int $storageGB;

    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        string $brand,
        string $model,
        int $storageGB
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);

        $this->brand = $brand;
        $this->model = $model;
        $this->storageGB = $storageGB;
    }

    public function getSummary(): string
    {
        return parent::getSummary()
            . "\nBrand: " . $this->brand
            . "\nModel: " . $this->model
            . "\nStorage: " . $this->storageGB . "GB";
    }
}
