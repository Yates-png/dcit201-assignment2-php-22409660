<?php
declare(strict_types=1);

// Name: Harry Philip Yates
// Student ID: 22409660
// Question 2: Final method test

require_once "Product.php";

class SpecialProduct extends Product
{
    public function getSku(): string
    {
        return "SPECIAL001";
    }
}
