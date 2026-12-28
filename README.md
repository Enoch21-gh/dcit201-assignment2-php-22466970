# DCIT 201 Assignment 2 - PHP OOP

**Name:** Enoch Owusu Bekoe
**Student ID:** 22466970
**Repository:** https://github.com/Enoch21-gh/dcit201-assignment2-php-22466970

## How to run

```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Question 1: Encapsulation

### Output
```
Student: Enoch Owusu Bekoe (22466970)

bool(true)
bool(true)
bool(true)
bool(false)
bool(false)
bool(false)

Courses: 3
Average: 71.67
DCIT 201 score: 85, grade: A
DCIT 203 grade: B
MATH 101 grade: D+
DCIT 999 grade: N/A

Empty name rejected: Name cannot be empty.
Private access blocked: Cannot access private property StudentRecord::$scores
Readonly change blocked: Cannot modify readonly property StudentRecord::$studentId
```

### Explanation
Private controls visibility: only code inside the class can access it. Readonly controls mutability: it can be read from outside if public, but can only be written once during construction. $studentId is public readonly because other code needs to read the ID but it must never change. $scores is private because scores must only be added through addScore(), which validates the course code, range, and duplicates. If it were public, anyone could bypass those checks.

## Question 2: Inheritance

### Output
```
Jasmine Rice 5kg (FD-001) - GHS 120.00, expires 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00, expires 2026-12-01
Samsung TV 43in (EL-001) - GHS 3500.00, warranty 24 months
iPhone 15 (EL-002) - GHS 9000.00, warranty 12 months, 256GB storage

Rice expired? No
Milk expired? Yes

After 10% discount:
iPhone 15 (EL-002) - GHS 8100.00, warranty 12 months, 256GB storage

bool(true)
bool(true)
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Explanation
SmartPhone can use $this->name because $name is protected in Product, and protected properties are inherited by subclasses. It cannot use $this->sku because $sku is private to Product, so only Product itself can access it directly. Subclasses must use getSku().

When I tried to override getSku() in FoodItem, I got this error:

```
Fatal error: Cannot override final method Product::getSku()
```

This happens because getSku() is declared final in Product, which means subclasses are not allowed to override it.

## Question 3: Polymorphism

### Output
```
Amount: GHS 200.00 | Method: Mobile Money (MTN 0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (Stanbic Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total fees: GHS 10.50

Invalid mobile money rejected: Phone must be 10 digits starting with 0.
```

### Explanation
checkout() only calls getName() and getFee() on the PaymentMethod interface. PHP decides at runtime which class the object actually is, and runs that class's version of the methods. That is why the same checkout() code gives different names and fees.

To support a new payment type such as a gift voucher, I would add a new GiftVoucher class that implements PaymentMethod with its own getName() and getFee(). I would not need to change checkout() at all.

## Question 4: Abstraction

### Output
```
=== CSV ===
studentId,name,course,score
22466970,Enoch Owusu Bekoe,DCIT 201,85
22466971,Ama Mensah,DCIT 201,72
22466972,Kwame Boateng,DCIT 201,58
3 record(s) - Generated on 2026-12-28

=== Markdown ===
# Lab Scores

| studentId | name | course | score |
| --- | --- | --- | --- |
| 22466970 | Enoch Owusu Bekoe | DCIT 201 | 85 |
| 22466971 | Ama Mensah | DCIT 201 | 72 |
| 22466972 | Kwame Boateng | DCIT 201 | 58 |
3 record(s) - Generated on 2026-12-28

Saved: C:\Users\HP\dcit201-assignment2-php-22466970\q4-abstraction\output\lab-scores.csv
Saved: C:\Users\HP\dcit201-assignment2-php-22466970\q4-abstraction\output\lab-scores.md

Abstract instantiation blocked: Cannot instantiate abstract class ReportExporter
```

### Explanation
export() is final because the overall steps (header, rows, footer) must always be the same and should not be changed by subclasses. formatHeader() and formatRow() are abstract because each format is different, so each subclass must provide its own version.

The interface Exportable defines what an exporter must be able to do: export() and getFileExtension(). The abstract class ReportExporter provides the shared implementation of export() and the footer, while leaving the formatting details abstract. The trait Timestampable provides reusable stamp() code that can be shared without inheritance.

## AI Use
I used Meta AI to help me understand the requirements, install PHP, structure the four questions, and helped me  draft the README explanations. I ran and tested every question myself and I am confident I can explain the code.