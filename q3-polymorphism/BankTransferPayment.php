<?php
declare(strict_types=1);

// Name: Harry Philip Yates
// Student ID: 22409660
// Question 3: Polymorphism

require_once "PaymentMethod.php";

class BankTransferPayment implements PaymentMethod
{
    private string $accountName;
    private string $reference;

    public function __construct(string $accountName, string $reference)
    {
        if (trim($accountName) === "") {
            throw new InvalidArgumentException("Account name cannot be empty.");
        }

        if (trim($reference) === "") {
            throw new InvalidArgumentException("Transfer reference cannot be empty.");
        }

        $this->accountName = $accountName;
        $this->reference = $reference;
    }

    public function pay(float $amount): bool
    {
        return $amount > 0;
    }

    public function getPaymentDetails(): string
    {
        return "Bank Transfer - " . $this->accountName
            . " (Reference: " . $this->reference . ")";
    }
}
