# DCIT 201 Assignment 2: Object-Oriented Programming in PHP

**Name:** Priscilla Adzoa Yeboah
**Student ID:** 22437370
**Repository:** https://github.com/Elorm06grace/dcit201-assignment2-php-22437370

## Question 1: Encapsulation

### How to run

```
cd q1-encapsulation
php index.php
```

### Output

```
Name: Ama Mensah
Average with no scores: 0
Add DCIT 201: true
Add MATH 121: true
Add CBAS 210: true
Score above 100: false
Score below 0: false
Duplicate course: false
Bad course code: false
Courses: 3
Average: 73.83
DCIT 201 score: 85
DCIT 201 grade: A
MATH 121 grade: B
CBAS 210 grade: C
DCIT 207 grade: N/A
Empty name: Name cannot be empty
Bad ID: Student ID must be exactly 8 digits
Outside access: Cannot access private property StudentRecord::$scores
Change ID: Cannot modify readonly property StudentRecord::$studentId
```

### Answer

private controls who can use a property: only code inside the class can read or change it. readonly controls how often it can be written: it is set once and never changed. $studentId is public so other code can read it, and readonly so nobody can change it. $scores is private because it does change, but only through addScore(), which checks each score first.

## Question 2: Inheritance

### How to run

```
cd q2-inheritance
php index.php
```

### Output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-12-31
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-01-15
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Tecno Spark (PH-001) - GHS 1500.00 | Warranty: 12 months | Storage: 128GB
FD-001 expired: No
FD-002 expired: Yes
After discount: Tecno Spark (PH-001) - GHS 1350.00 | Warranty: 12 months | Storage: 128GB
Discount must be between 0 and 100
SmartPhone is a Product: Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Answer

SmartPhone can use $this->name because it is protected, so subclasses can access it. $sku is private to Product, so SmartPhone cannot access it directly and must call getSku().

Error after trying to override getSku() in FoodItem:

```
PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php on line 24
```

getSku() is declared final in Product, so no subclass can override it. The override was removed afterwards.

## Question 3: Polymorphism

### How to run

```
cd q3-polymorphism
php index.php
```

### Output

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Rejected: Phone number must be 10 digits starting with 0
```

### Answer

checkout() accepts any object that implements PaymentMethod and calls getName() and getFee(). PHP runs the version that belongs to the actual object, so the result differs while checkout() stays the same.

To support a gift voucher, I would add a new class, such as GiftVoucher, that implements PaymentMethod. I would not need to change checkout(), the interface or the other payment classes.

## Question 4: Abstraction

### How to run

```
cd q4-abstraction
php index.php
```

### Output

```
ID,Name,Score
22000001,Ama Mensah,85
22000002,Kofi Boateng,72
22000003,Efua Asante,91
Records: 3 | Generated on 2026-12-28

Saved: output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 22000001 | Ama Mensah | 85 |
| 22000002 | Kofi Boateng | 72 |
| 22000003 | Efua Asante | 91 |

Records: 3 | Generated on 2026-12-28

Saved: output/lab-scores.md

Cannot instantiate abstract class ReportExporter
```

### Answer

export() is final because the steps (header, rows, footer) must be the same for every report. formatHeader() and formatRow() are abstract because each format writes them differently, so every subclass has to provide its own.

The interface Exportable states what an exporter can do, which lets saveReport() accept any exporter. The abstract class ReportExporter holds the shared data and steps. The trait Timestampable is a reusable piece of code that could be added to any class.

## Use of AI

I used Claude, an AI tool, for this assignment. Claude wrote the PHP code, drafted the README answers and guided me through VS Code and GitHub. The outputs and error message shown here came from Claude's testing. I committed and pushed the work to GitHub.
 I ran all four test programs myself in GitHub Codespaces.