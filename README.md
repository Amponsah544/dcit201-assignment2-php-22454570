
# DCIT 201 - Assignment 2 (PHP OOP)

## Student Information
- Full Name: AMPONSAH DENNIS
- Student ID: 22454570
- GitHub Repository: https://github.com/Amponsah544/dcit201-assignment2-php-22454570.git

## Question 1: Encapsulation
Description
This question demonstrates encapsulation in PHP using a StudentRecord class. The class protects student information and academic scores through access modifiers, validation methods and a readonly student ID.

Files
StudentRecord.php
index.php

How to Run
Open the terminal and execute:

cd q1-encapsulation
php index.php
Program Output
Student ID: 22454570
Name: Dennis Amponsah

Adding DCIT 201 (85): Accepted
Adding DCIT 203 (76): Accepted
Adding MATH 221 (68): Accepted
Adding STAT 223 (42): Accepted

Adding score above 100 (DCIT 205, 105): Rejected
Adding duplicate course (DCIT 201, 90): Rejected
Adding badly formatted code (dcit201, 70): Rejected

Course Count: 4
Average: 67.75

Grade for DCIT 201: A
Grade for DCIT 203: B+
Grade for MATH 221: C+
Grade for STAT 223: F
Grade for DCIT 299: N/A

Empty name caught: Name cannot be empty.
Private property access caught: Cannot access private property StudentRecord::$scores
Readonly modification caught: Cannot modify readonly property StudentRecord::$studentId
Answers to README Questions
1. Explain the difference between private and readonly.
private is an access modifier that restricts direct access to a property or method from outside its class. A private property can only be accessed directly within the class where it is declared.

readonly prevents a property from being reassigned after it has been initialized. It is useful for values that should remain unchanged after object creation.

2. Why is studentId public and readonly while scores is private?
The studentId property is public and readonly because it needs to be accessible from outside the class, but its value must not change after the student record has been created.

The scores property is private because scores should not be modified directly from outside the class. They must be added through the addScore() method, which validates the course code, checks the score range and prevents duplicate courses.

This protects the integrity of the student's academic record.

## Question 2: Inheritance
Description
This question demonstrates inheritance in PHP using a campus shop product system. A parent class called Product contains common product properties and methods. The child classes inherit these properties and methods while adding their own specific features.

Files
Product.php – Defines the parent Product class.

FoodItem.php – Defines food products and their expiry dates.

ElectronicItem.php – Defines electronic products and their warranty periods.

SmartPhone.php – Defines smartphones and their storage capacity.

index.php – Creates objects and tests the inheritance implementation.

How to Run
cd q2-inheritance
php index.php
Understanding Inheritance and Visibility

1. Why can SmartPhone access $this->name but not $this->sku?

The $name property is declared as protected in the Product class. Protected properties can be accessed inside the parent class and its child classes. Since SmartPhone inherits indirectly from Product through ElectronicItem, it can access $this->name.

However, $sku is declared as private. Private properties can only be accessed directly inside the class where they are declared. Therefore, SmartPhone cannot access $this->sku directly. It can retrieve the SKU using the public getSku() method inherited from Product.

2. What happens when getSku() is overridden in FoodItem?

The PHP interpreter produces a fatal error because getSku() was declared as a final method in Product.

A final method cannot be overridden by a child class. This protects the original implementation from being changed by subclasses.

Error: Paste the actual error message obtained when testing this in your PHP environment.

3. Why is the error produced?

The final keyword prevents child classes from overriding a method. Since FoodItem inherits from Product, it must use the inherited getSku() implementation rather than defining another method with the same name.

## Question 3: Polymorphism
Description
This question demonstrates polymorphism using different payment methods in an online checkout system.

The PaymentMethod interface defines two common methods: getName() and getFee(). Four classes implement this interface: MobileMoney, CardPayment, CashPayment and BankTransfer.

Files
Network.php – Defines the mobile money networks.

PaymentMethod.php – Defines the common payment interface.

MobileMoney.php – Implements mobile money payments with a 1% fee.

CardPayment.php – Implements card payments with a 2.5% fee.

CashPayment.php – Implements cash payments without a fee.

BankTransfer.php – Implements bank transfers with a flat GHS 3.50 fee.

index.php – Tests all payment methods.

How to Run
cd q3-polymorphism
php index.php
Understanding Polymorphism
1. How does checkout() give a different result for each object although its code never changes?

The checkout() function accepts an object that implements the PaymentMethod interface. Each payment class provides its own implementation of getName() and getFee().

When checkout() calls these methods, PHP executes the implementation belonging to the actual object supplied. This allows the same function to handle different payment methods without checking their individual class types.

2. What would be needed to support a new payment type such as a gift voucher?

I would create a new GiftVoucher class that implements the PaymentMethod interface and provides its own implementations of getName() and getFee().

I would not need to change the existing checkout() function or rewrite the other payment classes. The new class can work with the existing checkout system because it follows the same interface.

Testing Results
The program tests all four payment methods using GHS 200.

### Actual Testing Output
Amount: GHS 200.00 | Method: Mobile Money (MTN - 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card (**** 1234) | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total Fees: GHS 10.50

Invalid Mobile Money caught: Phone number must be 10 digits starting with 0.

## Question 4: Abstraction

### Files
- `Exportable.php` – Defines the `Exportable` interface.
- `Timestampable.php` – Defines the reusable timestamp trait.
- `ReportExporter.php` – Abstract class containing shared properties and the export process.
- `CsvExporter.php` – Exports reports in CSV format.
- `MarkdownExporter.php` – Exports reports in Markdown format.
- `index.php` – Tests both exporters and saves the reports.
- `output/` – Contains the generated CSV and Markdown files.

### How to Run
```bash
cd q4-abstraction
php index.php
```

### Explanation

**1. Why is `export()` final while `formatHeader()` and `formatRow()` are abstract?**

The `export()` method is final because all exporters should follow the same export process. The abstract methods allow each subclass to provide its own formatting.

**2. Difference between an interface, abstract class and trait**

- An interface defines methods that implementing classes must provide.
- An abstract class provides shared properties and methods while requiring subclasses to implement certain methods.
- A trait allows reusable methods to be shared across different classes.

### Output
Both `output/lab_scores.csv` and `output/lab_scores.md` are generated successfully. The test also confirms that the abstract `ReportExporter` class cannot be instantiated.

## AI Tool Declaration
I used ChatGPT to explain PHP concepts and assist with understanding
error messages. I wrote and tested my assignment code myself.
