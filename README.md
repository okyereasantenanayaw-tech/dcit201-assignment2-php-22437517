# dcit201-assignment2-php-22437517
Object-Oriented Programming Principles in PHP
Nana Yaw Okyere-Asante, 22437517

## How to run

Requires PHP 8.1 or later. From the top level of the repository:

| Question | Command |
| --- | --- |
| 1. Encapsulation | `php q1-encapsulation/index.php` |
| 2. Inheritance | `php q2-inheritance/index.php` |
| 3. Polymorphism | `php q3-polymorphism/index.php` |
| 4. Abstraction | `php q4-abstraction/index.php` |

You can also `cd` into a folder and run `php index.php`.

To refresh the output copied below, run `php update-readme.php`.

## Question 1: Encapsulation

### Output

<!-- output:q1 -->
```text
Student: Nana Yaw Okyere-Asante (22437517)
Average with no scores: 0

Valid scores
addScore('DCIT 201', 85): added
addScore('DCIT 203', 72.5): added
addScore('MATH 223', 64): added
addScore('UGBS 303', 78): added

Invalid scores
addScore('DCIT 205', 105): rejected
addScore('DCIT 207', -1): rejected
addScore('DCIT 201', 90): rejected
addScore('dcit201', 70): rejected

Courses: 4
Average: 74.88
Score for DCIT 201: 85

Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: C
Grade for UGBS 303: B+
Grade for DCIT 205: N/A

Cases that should fail
Bad ID: Student ID must be exactly 8 digits.
Empty name: Name cannot be empty.
Private access: Cannot access private property StudentRecord::$scores
Readonly change: Cannot modify readonly property StudentRecord::$studentId
```
<!-- /output:q1 -->

### In your README

`private` controls **who** can access a property: only code inside the class that declares it. The class can still change the value as often as it needs to.

`readonly` controls **how often** a property can be written: it is set once and cannot be changed afterwards, even by the class itself. It does not by itself hide the value.

`$studentId` is `public readonly` because other code needs to read it, but a record's ID must never change. `$scores` is `private` because it must change as courses are added, but only through `addScore()`, which checks the course code, the range and duplicates. A public array would let anyone skip those checks. A `readonly` array would not work either, because no scores could be added after it was first set.

Assumption: decimal scores fall in the band whose lower limit they have reached, so 79.5 is B+.

## Question 2: Inheritance

### Output

<!-- output:q2 -->
```text
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-12-01
Electric Kettle (EL-001) - GHS 180.00, 12-month warranty
Galaxy A55 (PH-001) - GHS 3,500.00, 24-month warranty, 128 GB storage

Expiry check on 2026-12-29
FD-001: not expired
FD-002: expired

After 10% discount: Galaxy A55 (PH-001) - GHS 3,150.00, 24-month warranty, 128 GB storage
New price: GHS 3,150.00

SmartPhone instanceof Product: yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

Cases that should fail
Bad discount: Discount must be between 0 and 100.
Bad date: Invalid date '2026-02-30'. Use Y-m-d.
Bad price: Price cannot be negative.
```
<!-- /output:q2 -->

### In your README

`$name` is `protected`, so it is visible in `Product` and in every class that extends it, including `SmartPhone`, two levels down. `$sku` is `private`, so only code written in `Product` can use it. In `SmartPhone`, `$this->sku` does not refer to the parent's property (PHP warns that the property is undefined). Subclasses read it through the public `getSku()` method.

Overriding `getSku()` in `FoodItem`:

```php
public function getSku(): string
{
    return 'X';
}
```

Error:

```text
Fatal error: Cannot override final method Product::getSku() in C:\dcit201\q2-inheritance\FoodItem.php on line 23
Stack trace:
#0 C:\dcit201\q2-inheritance\index.php(5): require_once()
#1 {main}
```

This is a fatal error because `getSku()` is declared `final` in `Product`, which forbids any subclass from overriding it. This guarantees that every product reports its SKU in the same way.

Design note: `getSku()`, `getPrice()` and `applyDiscount()` are `final`. `getSummary()` is not, because the subclasses must extend it. An item counts as expired from the day after its expiry date.

## Question 3: Polymorphism

### Output

<!-- output:q3 -->
```text
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50

Cases that should fail
12345 rejected: Phone number must be 10 digits starting with 0.
1241234567 rejected: Phone number must be 10 digits starting with 0.
02412345678 rejected: Phone number must be 10 digits starting with 0.
```
<!-- /output:q3 -->

### In your README

`checkout()` depends only on the `PaymentMethod` interface. When it calls `getName()` or `getFee()`, PHP runs the method belonging to the class of the object that was actually passed in. The same line of code therefore charges 1% for mobile money, 2.5% for a card, nothing for cash and GHS 3.50 for a bank transfer.

To support a gift voucher, I would add a `GiftVoucher` class that implements `PaymentMethod` with its own `getName()` and `getFee()`, load its file, and create an object where it is needed. I would not change `checkout()`, the interface or any existing payment class.

## Question 4: Abstraction

### Output

<!-- output:q4 -->
```text
ID,Name,Score
22437517,Nana Yaw Okyere-Asante,85
10000001,"Mensah, Ama",78
10000002,Kofi Boateng,64
Number of records: 3. Generated on 2026-12-29

Saved to output/lab-scores.csv

# DCIT 201 Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 22437517 | Nana Yaw Okyere-Asante | 85 |
| 10000001 | Mensah, Ama | 78 |
| 10000002 | Kofi Boateng | 64 |

Number of records: 3. Generated on 2026-12-29

Saved to output/lab-scores.md

Cases that should fail
Abstract class: Cannot instantiate abstract class ReportExporter
Empty report: There are no rows to export.
```
<!-- /output:q4 -->

### In your README

`export()` is `final` because the order of a report (header, rows, footer) is the same for every format and no subclass should change it. `formatHeader()` and `formatRow()` are `abstract` because they are the parts that differ, so every concrete exporter must supply them. This is the Template Method pattern.

- The **interface** `Exportable` is the contract: it says what an exporter can do, without saying how. `saveReport()` depends only on this, so it accepts any exporter.
- The **abstract class** `ReportExporter` is the shared base: it holds the title, date, footer and export steps, and leaves the formatting to subclasses. It cannot be instantiated.
- The **trait** `Timestampable` is reusable code: it adds `stamp()` to any class that uses it, without requiring a parent class.


  AI was to create my roadmap so I dont get confused but not to write codes and used to identify a lot of errors I made through vs code copilot
