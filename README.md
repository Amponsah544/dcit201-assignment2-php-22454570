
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
- Folder: q3-polymorphism
- How to run: php index.php
- Output:
- Explanation:

## Question 4: Abstraction
- Folder: q4-abstraction
- How to run: php index.php
- Output:
- Explanation:

## AI Tool Declaration
I used ChatGPT to explain PHP concepts and assist with understanding
error messages. I wrote and tested my assignment code myself.
