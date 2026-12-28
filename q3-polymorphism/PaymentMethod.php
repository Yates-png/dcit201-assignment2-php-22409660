<?php
declare(strict_types=1);

// Name: Harry Philip Yates
// Student ID: 22409660
// Question 3: Polymorphism

interface PaymentMethod
{
    public function pay(float $amount): bool;

    public function getPaymentDetails(): string;
}
