# DCIT 201 Assignment 2: OOP Principles in PHP

**Name:** Hafiz Abdul Rahman
**Student ID:** 22478400
**Repository:** https://github.com/Poundsterling1/dcit201-assignment2-php-22478400

## How to run
From the top folder (PHP 8.1 or newer):

```
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## q1-encapsulation

### Output

```
Record: 22478400 - Hafiz Abdul Rahman
Average with no scores: 0
addScore(DCIT 201, 85): added
addScore(MATH 121, 72.5): added
addScore(CBAS 210, 64): added
addScore(STAT 111, 105): rejected
addScore(DCIT 201, 90): rejected
addScore(dcit201, 50): rejected
Courses: 3
Average: 73.83
DCIT 201 score: 85
Grade for DCIT 201: A
Grade for MATH 121: B
Grade for CBAS 210: C
Grade for UGRC 110: N/A
Caught: Student ID must be exactly 8 digits.
Caught: Name cannot be empty.
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### Explanation

`private` controls **who** can access a property: only code inside the class. It can still be changed there as often as the class likes. `readonly` controls **how often** it can be written: once, and then never again, not even inside the class.

`$studentId` is `public readonly` because other code needs to read it, but it must never change after the record is created. `$scores` is `private` because it does change (scores get added), but only through `addScore()`, which checks each one. It cannot be `readonly`, since adding a score modifies the array.

## q2-inheritance

### Output

```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-08-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-11-15
Electric Kettle (EL-001) - GHS 180.00, 12-month warranty
Galaxy A15 (PH-001) - GHS 2000.00, 24-month warranty, 128GB storage
FD-001 expired on 2026-12-27? No
FD-002 expired on 2026-12-27? Yes
After 10% discount: Galaxy A15 (PH-001) - GHS 1800.00, 24-month warranty, 128GB storage
New price: 1800
Caught: Discount must be between 0 and 100.
Phone instanceof Product? Yes
Parent of SmartPhone is ElectronicItem
Parent of ElectronicItem is Product
```

### Explanation

`$name` is `protected`, so `Product` and all its subclasses, including `SmartPhone`, can use it. `$sku` is `private`, so only code written in `Product` can use it. `SmartPhone` still has a SKU, but has to read it through `getSku()`.

Adding a `getSku()` method to `FoodItem` gives:

```
Fatal error: Cannot override final method Product::getSku()
```

This happens because `getSku()` is declared `final`, which stops any subclass from replacing it. PHP reports it when it compiles the class, before the program runs, so it cannot be caught with try/catch.

## q3-polymorphism

### Output

```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0.
```

### Explanation

`checkout()` only knows it has a `PaymentMethod`, so it calls `getName()` and `getFee()`. PHP runs the version belonging to the actual object passed in, so each class gives its own name and fee.

To add a gift voucher, I would write a new class, for example `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`. `checkout()`, the interface and the other payment classes would not change.

## q4-abstraction

### Output

```
Student ID,Name,Score
22478400,Hafiz Abdul Rahman,85
10000001,Ama Mensah,78
10000002,"Boateng, Kofi",66
Records: 3. Generated on 2026-12-27
Saved to output/lab-scores.csv

# Lab Scores

| Student ID | Name | Score |
| --- | --- | --- |
| 22478400 | Hafiz Abdul Rahman | 85 |
| 10000001 | Ama Mensah | 78 |
| 10000002 | Boateng, Kofi | 66 |

Records: 3. Generated on 2026-12-27
Saved to output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter
```

### Explanation

`export()` is `final` because the order (header, rows, footer) must be the same for every report, so no subclass may change it. `formatHeader()` and `formatRow()` are `abstract` because each format writes them differently, so each subclass must supply its own.

- **Interface (`Exportable`)**: a contract saying what an exporter can do. `saveReport()` depends only on this.
- **Abstract class (`ReportExporter`)**: holds the shared data and steps, and leaves the formatting to subclasses. It cannot be instantiated.
- **Trait (`Timestampable`)**: a reusable method that can be added to any class, whether or not it is an exporter.

## AI use statement

I used an AI tool (Claude, by Anthropic). It wrote the code, the test programs and the explanations in this README from the assignment sheet.
