<?php
declare(strict_types=1);

// Name: Harry Philip Yates
// Student ID: 22409660
// Question 3: Polymorphism

require_once "PaymentMethod.php";
require_once "Network.php";

class MobileMoneyPayment implements PaymentMethod
{
    private string $phoneNumber;
    private Network $network;

    public function __construct(string $phoneNumber, Network $network)
    {
        if (!preg_match('/^0[0-9]{9}$/', $phoneNumber)) {
            throw new InvalidArgumentException(
                "Invalid mobile money number. Enter a 10-digit number starting with 0."
            );
        }

        $this->phoneNumber = $phoneNumber;
        $this->network = $network;
    }

    public function pay(float $amount): bool
    {
        return $amount > 0;
    }

    public function getPaymentDetails(): string
    {
        return "Mobile Money (" . $this->network->value
            . ") - " . $this->phoneNumber;
    }
}
