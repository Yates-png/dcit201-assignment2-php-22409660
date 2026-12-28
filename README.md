# DCIT 201 Assignment 2: Object-Oriented Programming in PHP

## Student Information

- **Name:** Harry Philip Yates
- **Student ID:** 22409660
- **Course:** DCIT 201
- **Assignment:** Assignment 2 – Object-Oriented Programming Principles in PHP

## GitHub Repository

[https://github.com/Yates-png/dcit201-assignment2-php-22409660](https://github.com/Yates-png/dcit201-assignment2-php-22409660)

## Project Description

This project demonstrates four major Object-Oriented Programming (OOP) principles using PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is implemented in its own directory.

## Project Structure

```text
dcit201-assignment2-php-22409660/
│
├── README.md
│
├── q1-encapsulation/
│   ├── StudentRecord.php
│   └── index.php
│
├── q2-inheritance/
│   ├── Product.php
│   ├── FoodItem.php
│   ├── ElectronicItem.php
│   ├── SmartPhone.php
│   ├── final-method-violation.php
│   └── index.php
│
├── q3-polymorphism/
│   ├── Network.php
│   ├── PaymentMethod.php
│   ├── MobileMoneyPayment.php
│   ├── CardPayment.php
│   ├── CashPayment.php
│   ├── BankTransferPayment.php
│   └── index.php
│
└── q4-abstraction/
    ├── Exportable.php
    ├── Timestampable.php
    ├── ReportExporter.php
    ├── CsvExporter.php
    ├── MarkdownExporter.php
    ├── saveReport.php
    ├── abstract-class-violation.php
    ├── index.php
    ├── student_report.csv
    └── student_report.md
```

## Requirements

- PHP 8.1 or later
- Terminal or command-line interface
- Git

## How to Run the Project

Clone the repository:

```bash
git clone https://github.com/Yates-png/dcit201-assignment2-php-22409660.git
```

Enter the project directory:

```bash
cd dcit201-assignment2-php-22409660
```

Run each question separately:

**Question 1 – Encapsulation**

```bash
php q1-encapsulation/index.php
```

**Question 2 – Inheritance**

```bash
php q2-inheritance/index.php
```

**Question 3 – Polymorphism**

```bash
php q3-polymorphism/index.php
```

**Question 4 – Abstraction**

```bash
php q4-abstraction/index.php
```

## Question 1: Encapsulation

The `StudentRecord` class demonstrates encapsulation by protecting student information and scores using private properties.

The class validates student IDs, student names, course codes and scores. It also calculates average scores and determines grades.

### Concepts demonstrated

- Private properties
- Readonly properties
- Getters and setters
- Input validation
- Data protection

### Private vs Readonly

A private property can only be accessed directly inside the class where it is declared. This protects the data from direct external modification.

A readonly property can be initialized once and cannot be reassigned after initialization. In this project, the student ID is readonly to prevent it from being changed after the student record is created.

### Testing

The program tests valid student records, invalid scores, duplicate courses, invalid student IDs, empty names, private property access and readonly property modification.

The sample student record produces an average score of 76.33.

## Question 2: Inheritance

The inheritance question implements a product management hierarchy.

The `Product` class acts as the parent class, while `FoodItem` and `ElectronicItem` inherit from it. `SmartPhone` extends `ElectronicItem`.

### Concepts demonstrated

- Parent and child classes
- Inheritance
- Method overriding
- Protected and private properties
- Final methods
- `instanceof`
- `get_parent_class()`

### Protected vs Private

A protected property can be accessed inside its class and its child classes.

A private property can only be accessed directly inside the class where it is declared.

Protected properties are useful when child classes need access to inherited information, while private properties provide stronger data protection.

### Final Methods

A final method cannot be overridden by a child class.

The project uses a final `getSku()` method to prevent subclasses from changing how the product SKU is retrieved.

A separate test demonstrates PHP rejecting an attempt to override this method.

### Testing

The program tests product summaries, food expiry dates, electronic warranties, smartphone inheritance, discounts and class relationships. It also tests invalid discount values and the final method restriction.

## Question 3: Polymorphism

The polymorphism question implements a payment system using a common `PaymentMethod` interface.

The payment classes are:

- `MobileMoneyPayment`
- `CardPayment`
- `CashPayment`
- `BankTransferPayment`

Each class implements the same interface methods:

- `pay()`
- `getPaymentDetails()`

The `checkout()` function accepts any object implementing the `PaymentMethod` interface.

### What is Polymorphism?

Polymorphism allows different classes to provide their own implementations of the same interface or method.

In this project, the checkout function works with all four payment methods without needing to check the specific class of each payment object.

### Adding a New Payment Method

A new payment method can be added by creating a class that implements the `PaymentMethod` interface and providing implementations for `pay()` and `getPaymentDetails()`.

The existing checkout function can then use the new payment class without needing to be rewritten.

### Testing

The program tests all four payment methods, successful payments, invalid mobile money numbers and zero payment amounts.

## Question 4: Abstraction

The abstraction question implements a report exporting system that supports CSV and Markdown formats.

The project contains:

- `Exportable` interface
- `Timestampable` trait
- Abstract `ReportExporter` class
- `CsvExporter` class
- `MarkdownExporter` class
- `saveReport()` function

### Concepts demonstrated

**Abstract Classes**

An abstract class provides a common structure for related child classes. It cannot be instantiated directly.

The `ReportExporter` class defines shared functionality for the CSV and Markdown exporters.

**Abstract Methods**

An abstract method declares a method that child classes must implement.

The `getFileExtension()` method requires each exporter to provide its own file extension.

**Interfaces**

An interface defines methods that implementing classes must provide.

The `Exportable` interface requires an `export()` method.

**Traits**

A trait allows reusable methods and properties to be shared across different classes.

The `Timestampable` trait provides timestamp functionality to the report exporter.

**Final Methods**

A final method cannot be overridden by child classes. The `getFileName()` method is final to protect the filename generation logic.

### Testing

The program generates a CSV report and a Markdown report containing three student records.

It also tests timestamps, file creation and abstract-class instantiation.

The generated files are:

- `student_report.csv`
- `student_report.md`

A separate test confirms that PHP rejects direct instantiation of the abstract `ReportExporter` class.

## Test Summary

| Question | Tests performed | Result |
|---|---|---|
| Q1 | Student records, score validation, average and grades, private and readonly properties | Passed |
| Q2 | Inheritance, discounts, expiry, class relationships and final method restriction | Passed |
| Q3 | Four payment methods, invalid mobile money number and zero payment | Passed |
| Q4 | CSV export, Markdown export, timestamps, file creation and abstract class restriction | Passed |

All PHP files were checked using PHP's syntax checker, and no syntax errors were reported.

## Git and Version Control

The project was managed using Git and pushed to GitHub.

The main commits include:

| Question | Commit message | Commit ID |
|---|---|---|
| Q1 | Q1: implement student academic record | `675cf74` |
| Q2 | Q2: implement product inheritance hierarchy | `440b400` |
| Q3 | Q3: implement payment polymorphism | `2d53310` |
| Q4 | Q4: implement report export abstraction | `667de63` |
