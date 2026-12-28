<?php
declare(strict_types=1);

// Name: Harry Philip Yates
// Student ID: 22409660
// Question 3: Polymorphism

require_once "PaymentMethod.php";

class CardPayment implements PaymentMethod
{
    private string $cardHolder;
    private string $lastFourDigits;

    public function __construct(string $cardHolder, string $lastFourDigits)
    {
        if (trim($cardHolder) === "") {
            throw new InvalidArgumentException("Card holder name cannot be empty.");
        }

        if (!preg_match('/^[0-9]{4}$/', $lastFourDigits)) {
            throw new InvalidArgumentException("Card number must contain exactly 4 digits.");
        }

        $this->cardHolder = $cardHolder;
        $this->lastFourDigits = $lastFourDigits;
    }

    public function pay(float $amount): bool
    {
        return $amount > 0;
    }

    public function getPaymentDetails(): string
    {
        return "Card Payment - " . $this->cardHolder
            . " (**** **** **** " . $this->lastFourDigits . ")";
    }
}
