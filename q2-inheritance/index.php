<?php
declare(strict_types=1);

// Name: Harry Philip Yates
// Student ID: 22409660
// Question 2: Inheritance

require_once "Product.php";
require_once "FoodItem.php";
require_once "ElectronicItem.php";
require_once "SmartPhone.php";

echo "===== PRODUCT INHERITANCE TEST =====\n\n";

// 1. Create a normal product
$product = new Product("Office Chair", 850.00, "PRD001");
echo "NORMAL PRODUCT:\n";
echo $product->getSummary() . "\n\n";

// 2. Create food items and test expiry dates
$food = new FoodItem("Milk", 25.00, "FOD001", "2025-12-01");
$freshFood = new FoodItem("Rice", 120.00, "FOD002", "2027-12-31");

echo "FOOD ITEM:\n";
echo $food->getSummary() . "\n\n";

echo "FRESH FOOD:\n";
echo $freshFood->getSummary() . "\n\n";

// 3. Create an electronic item
$electronic = new ElectronicItem("Laptop", 5500.00, "ELC001", 24);

echo "ELECTRONIC ITEM:\n";
echo $electronic->getSummary() . "\n\n";

// 4. Create a smartphone
$phone = new SmartPhone(
    "Smartphone",
    4200.00,
    "PHN001",
    24,
    "Samsung",
    "Galaxy S25",
    256
);

echo "SMARTPHONE:\n";
echo $phone->getSummary() . "\n\n";

// 5. Demonstrate inherited discount method
echo "INHERITED DISCOUNT:\n";
echo "Phone price before discount: GHS "
    . number_format($phone->getPrice(), 2) . "\n";

$phone->applyDiscount(10);

echo "Phone price after 10% discount: GHS "
    . number_format($phone->getPrice(), 2) . "\n\n";

// 6. Demonstrate inheritance relationships
echo "INHERITANCE CHECKS:\n";
echo "SmartPhone is an ElectronicItem: "
    . ($phone instanceof ElectronicItem ? "Yes" : "No") . "\n";

echo "SmartPhone is a Product: "
    . ($phone instanceof Product ? "Yes" : "No") . "\n";

echo "Parent of SmartPhone: "
    . get_parent_class($phone) . "\n";

echo "Parent of ElectronicItem: "
    . get_parent_class($electronic) . "\n\n";

// 7. Test invalid discount
echo "INVALID DISCOUNT TEST:\n";

try {
    $phone->applyDiscount(150);
} catch (InvalidArgumentException $error) {
    echo "Error: " . $error->getMessage() . "\n";
}

echo "\n";
// 8. Demonstrate that a final method cannot be overridden
echo "FINAL METHOD TEST:\n";

$output = [];
$status = 0;

exec(
    PHP_BINARY . ' ' . escapeshellarg(__DIR__ . '/final-method-violation.php') . ' 2>&1',
    $output,
    $status
);

if ($status !== 0) {
    echo "PHP correctly rejected the attempt to override final getSku().\n";
    echo $output[0] . "\n";
} else {
    echo "Unexpected result: final method was overridden.\n";
}

echo "\n===== END OF TEST =====\n";
