<?php
declare(strict_types=1);

// Name: Harry Philip Yates
// Student ID: 22409660
// Question 3: Polymorphism

require_once "PaymentMethod.php";

class CashPayment implements PaymentMethod
{
    public function pay(float $amount): bool
    {
        return $amount > 0;
    }

    public function getPaymentDetails(): string
    {
        return "Cash Payment";
    }
}
