# DCIT 201 Assignment 2 – PHP OOP

## Student Information
- Name: Benjamin Bennin
- Student ID: 22484744
- GitHub Repository: https://github.com/Ben-nin06/dcit201-assignment2-php-22484744

## Introduction

This assignment demonstrates the four main principles of Object-Oriented Programming using PHP: Encapsulation, Inheritance, Polymorphism and Abstraction.

## How to Run the Programs

1. Open the project in PhpStorm.
2. Open the folder of the question you want to run.
3. Open its index.php file.
4. Click the Run button at the top.
5. The output will appear in the Run window.

---

## Question 1: Encapsulation

I created a StudentRecord class to manage student information and scores. I used private and readonly properties to protect the data. The program also validates student details, calculates the average score and assigns grades.

### Program Output

STUDENT ACADEMIC RECORD

Student ID: 22484744
Student Name: Benjamin Bennin

ADDING COURSE SCORES
bool(true)
bool(true)
bool(true)

TESTING INVALID SCORES
bool(false)
bool(false)
bool(false)

ACADEMIC RESULTS
Number of Courses: 3
DCIT 201 Score: 85
Average Score: 76.33
DCIT 201 Grade: A
MATH 223 Grade: B+
DCIT 203 Grade: C+
Unknown Course Grade: N/A

TESTING EMPTY NAME
Error: Student name cannot be empty.

TESTING PRIVATE PROPERTY
Error: Cannot access private scores.

TESTING READONLY PROPERTY
Error: Student ID cannot be changed.

Process finished with exit code 0

---

## Question 2: Inheritance

I created a Product parent class and child classes called FoodItem and ElectronicItem. The SmartPhone class inherits from ElectronicItem. This demonstrates how child classes can reuse properties and methods from parent classes.

### Program Output

PRODUCT SUMMARIES

Kenkey (FD-001) - GHS 10.00 | Expiry Date: 2026-07-26
choco milo (FD-002) - GHS 5.00 | Expiry Date: 2029-12-04
rice cooker (EL-001) - GHS 320.00 | Warranty: 24 months
iphone 12 pro max (PH-001) - GHS 3,600.00 | Warranty: 36 months | Storage: 128 GB

FOOD EXPIRY CHECK

Kenkey expired: bool(true)
Choco milo expired: bool(false)

APPLYING 20% DISCOUNT TO SMARTPHONE

iphone 12 pro max (PH-001) - GHS 2,880.00 | Warranty: 36 months | Storage: 128 GB

INHERITANCE CHECK

Is SmartPhone an ElectronicItem? bool(true)
Is SmartPhone a Product? bool(true)
SmartPhone parent class: ElectronicItem
ElectronicItem parent class: Product

Process finished with exit code 0

---

## Question 3: Polymorphism

I created a checkout system that supports Mobile Money, Card Payment, Cash and Bank Transfer. Each payment class implements the PaymentMethod interface. The same checkout() function handles all the payment methods.

### Program Output

ONLINE CHECKOUT SYSTEM

Payment Method: MTN Mobile Money (0534778243)
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00

Payment Method: Card ending in 5678
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00

Payment Method: Cash
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00

Payment Method: Bank Transfer (CalBank)
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50

TOTAL FEES: GHS 10.50

TESTING INVALID MOBILE MONEY NUMBER

Error: Phone number must contain 10 digits and start with 0.

Process finished with exit code 0

---

## Question 4: Abstraction

I created an abstract ReportExporter class with two child classes: CsvExporter and MarkdownExporter. The program generates student score reports in CSV and Markdown formats and saves them in an output folder. I also used an interface and a trait.

### Program Output

STUDENT SCORE REPORT SYSTEM

CSV REPORT

Student Score Report
Student,Course,Score
Benjamin,DCIT 201,85
Michael,MATH 223,76
Daniel,DCIT 203,68
Total Records: 3

Generated on 2026-12-24

MARKDOWN REPORT

# Student Score Report

| Student | Course | Score |
| --- | --- | --- |
| Benjamin | DCIT 201 | 85 |
| Michael | MATH 223 | 76 |
| Daniel | DCIT 203 | 68 |

Total Records: 3

Generated on 2026-12-24

SAVING REPORTS

CSV saved to: q4-abstraction/output/student_scores.csv
Markdown saved to: q4-abstraction/output/student_scores.md

TESTING ABSTRACT CLASS

Error: Cannot create an object of an abstract class.

Process finished with exit code 0

### Generated Files

- output/student_scores.csv
- output/student_scores.md



## AI Usage Statement
I used AI (Claude and ChatGpt) to identify why some errors ocuured and helped me understnad some php concept that I did not understand fullty in the assignment