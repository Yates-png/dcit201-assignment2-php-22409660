<?php
declare(strict_types=1);

// Name: Harry Philip Yates
// Student ID: 22409660
// Question 3: Polymorphism

require_once __DIR__ . "/Network.php";
require_once __DIR__ . "/PaymentMethod.php";
require_once __DIR__ . "/MobileMoneyPayment.php";
require_once __DIR__ . "/CardPayment.php";
require_once __DIR__ . "/CashPayment.php";
require_once __DIR__ . "/BankTransferPayment.php";

// One checkout function works with every payment method.
function checkout(PaymentMethod $method, float $amount): void
{
    echo $method->getPaymentDetails() . PHP_EOL;

    if ($method->pay($amount)) {
        echo "Payment successful: GHS " . number_format($amount, 2) . PHP_EOL;
    } else {
        echo "Payment failed." . PHP_EOL;
    }

    echo "-----------------------------" . PHP_EOL;
}

echo "===== PAYMENT CHECKOUT TEST =====" . PHP_EOL;

$mobileMoney = new MobileMoneyPayment("0241234567", Network::MTN);
$card = new CardPayment("Harry Philip Yates", "1234");
$cash = new CashPayment();
$bankTransfer = new BankTransferPayment("Harry Philip Yates", "TRF2026");

echo PHP_EOL . "1. Mobile Money" . PHP_EOL;
checkout($mobileMoney, 150.00);

echo PHP_EOL . "2. Card Payment" . PHP_EOL;
checkout($card, 250.00);

echo PHP_EOL . "3. Cash Payment" . PHP_EOL;
checkout($cash, 100.00);

echo PHP_EOL . "4. Bank Transfer" . PHP_EOL;
checkout($bankTransfer, 500.00);

// Test invalid mobile money number.
echo PHP_EOL . "5. Invalid Mobile Money Number" . PHP_EOL;

try {
    $invalidPayment = new MobileMoneyPayment("12345", Network::MTN);
} catch (InvalidArgumentException $error) {
    echo "Validation successful: " . $error->getMessage() . PHP_EOL;
}

// Test a non-positive payment amount.
echo PHP_EOL . "6. Invalid Payment Amount" . PHP_EOL;
checkout($cash, 0.00);

echo PHP_EOL . "===== END OF TEST =====" . PHP_EOL;
