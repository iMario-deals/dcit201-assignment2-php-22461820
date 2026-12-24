# DCIT 201 Assignment 2 — Object-Oriented Programming Principles in PHP

**Name:** Mario Elikem Adrah
**Student ID:** 22461820
**Public repository:** https://github.com/iMario-deals/dcit201-assignment2-php-22461820

## Understanding the assignment (in simple words)

The assignment asks you to write small PHP programs that demonstrate the **four principles of object-oriented programming (OOP)**. Each principle has its own folder and its own `index.php` test program that creates objects and shows both what works and what is rejected.

| Principle | Folder | What it means here |
| --- | --- | --- |
| Encapsulation | `q1-encapsulation/` | Keep data (`$scores`, `$name`, `$studentId`) protected inside `StudentRecord` and only change it through checked methods. |
| Inheritance | `q2-inheritance/` | `FoodItem`, `ElectronicItem` and `SmartPhone` reuse the `Product` parent class and add their own details. |
| Polymorphism | `q3-polymorphism/` | One `checkout()` function works with any `PaymentMethod` object without checking its type. |
| Abstraction | `q4-abstraction/` | `ReportExporter` fixes the export steps; subclasses only provide the CSV or Markdown formatting. |

Every PHP file starts with `declare(strict_types=1);` so PHP is strict about the types of values passed to methods. Every file also has a short comment at the top with my name, student ID and question number.

## How to run each question

Open a terminal in this folder and run:

```bash
cd q1-encapsulation && php index.php
cd q2-inheritance && php index.php
cd q3-polymorphism && php index.php
cd q4-abstraction && php index.php
```

(Run each `cd` from the repository root, or run `php index.php` inside the question folder.)

## Question 1: Encapsulation (Student Academic Record)

### Output of `php index.php`

```text
=== Question 1: Encapsulation (Student Academic Record) ===

Student ID: 22461820
Name (trimmed): Mario Elikem Adrah

Adding valid scores:
DCIT 201 = 85.5 -> added
DCIT 202 = 78.0 -> added
MATH 101 = 62.0 -> added

Testing invalid scores:
DCIT 203 = 105.0 (above 100) -> rejected
DCIT 201 = 90.0 (duplicate) -> rejected
dcit 204 = 70.0 (bad format) -> rejected

Courses stored: 3
Average: 75.17

Grades:
DCIT 201: score = 85.5, grade = A
DCIT 202: score = 78, grade = B+
MATH 101: score = 62, grade = C
DCIT 203: score = N/A, grade = N/A

Testing errors with try/catch:
Empty name rejected: Name cannot be empty.
$scores cannot be accessed from outside: Cannot access private property StudentRecord::$scores
$studentId cannot be changed: Cannot modify readonly property StudentRecord::$studentId
Invalid ID rejected: Student ID must be exactly 8 digits.
Average with no scores: 0.00
```

### In your README: private vs readonly

- **`private`** controls **who can access** a property. A private property can only be read or changed by methods inside its own class. Code outside the class gets an `Error`.
- **`readonly`** controls **whether a property can change after it is set**. A readonly property can be read from outside (if it is public), but it can only be assigned once — in the constructor — and PHP throws an `Error` if you try to change it later.

`$studentId` is **public and readonly** because it is the identity of the record: other code needs to read it directly (so no getter is needed), but it must never change after the record is created. The constructor still checks that it is exactly 8 digits before the object is accepted.

`$scores` is **private** because scores must only be added through `addScore()`. That one method checks the course code format (`DCIT 201`), the range `0` to `100`, and duplicate courses. If `$scores` were public, outside code could write a negative score, overwrite an existing score, or add a made-up course code and break the rules. Making it `readonly` would not help, because we need to add more scores over time; we need to control *how* it changes, not freeze it.

## Question 2: Inheritance (Campus Shop Products)

### Output of `php index.php`

```text
=== Question 2: Inheritance (Campus Shop Products) ===

Summaries:
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2026-12-01
UHT Milk 1L (FD-002) - GHS 18.50 | Expires: 2027-06-30
USB-C Charger (EL-001) - GHS 85.00 | Warranty: 12 months
Campus Phone X (EL-002) - GHS 1,800.00 | Warranty: 24 months | Storage: 128 GB

Checking expiry against today (2026-12-24):
Jasmine Rice 5kg expired? yes
UHT Milk 1L expired? no

Applying a 10% discount to the phone (inherited from Product):
Campus Phone X (EL-002) - GHS 1,620.00 | Warranty: 24 months | Storage: 128 GB
New price: GHS 1,620.00
Inherited getSku(): EL-002

Checking that a SmartPhone is a Product:
phone instanceof SmartPhone: yes
phone instanceof ElectronicItem: yes
phone instanceof Product: yes
get_parent_class($phone): ElectronicItem
get_parent_class(SmartPhone::class): ElectronicItem
```

The date shown after "Checking expiry against today" comes from `date('Y-m-d')`, so it will be the day you run the program.

### In your README: `$this->name` vs `$this->sku`, and overriding `getSku()`

In `Product`, `$name` is declared **`protected`** and `$sku` is declared **`private`**:

- `protected` means the property belongs to `Product` but subclasses can also use it. `SmartPhone` is a subclass of `ElectronicItem`, which is a subclass of `Product`, so `SmartPhone` can use `$this->name` through the inheritance chain.
- `private` means only `Product`'s own methods can use `$sku`. `SmartPhone` cannot use `$this->sku`. Instead it uses the inherited public method `$this->getSku()` to read the SKU safely.

To test overriding `getSku()` in `FoodItem`, I wrote a temporary test file with this class:

```php
class FoodItem extends Product
{
    public function getSku(): string
    {
        return 'OVERRIDDEN';
    }
}
```

Error produced:

```text
PHP Fatal error:  Cannot override final method Product::getSku() in override-test.php on line 7
```

**Explanation:** `getSku()` is marked `final` in `Product`. The `final` keyword stops any subclass from replacing that method. This keeps the SKU rule the same for every product: subclasses cannot change how the SKU is stored or returned, and since `$sku` is private they cannot bypass `getSku()` either. `getSummary()` is *not* final, which is why `FoodItem`, `ElectronicItem` and `SmartPhone` can each extend it with their own details.

Also note `applyDiscount()` is written only once in `Product`. `SmartPhone` inherits it directly and does not rewrite it, which is the point of inheritance: shared behaviour lives in the parent.

## Question 3: Polymorphism (Checkout Payment Methods)

### Output of `php index.php`

```text
=== Question 3: Polymorphism (Checkout Payment Methods) ===

Checkout for GHS 200.00:
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

Testing an invalid mobile money number:
Invalid number rejected: Phone number must be 10 digits starting with 0.
```

### In your README: how `checkout()` works with every object

`checkout(PaymentMethod $method, float $amount)` only knows the **`PaymentMethod` interface**, which promises two methods: `getName()` and `getFee()`. All four classes (`MobileMoney`, `CardPayment`, `CashPayment`, `BankTransfer`) implement that interface, so all four can be passed into `checkout()`.

Inside `checkout()`, the code calls `$method->getName()` and `$method->getFee($amount)`. PHP looks up those methods on the actual object passed in at runtime, so each object runs its **own** version: Mobile Money returns 1%, Card returns 2.5%, Cash returns 0, and Bank Transfer returns GHS 3.50. The code of `checkout()` never changes and has no `if`, `switch` or `instanceof` checks. That is polymorphism: one function, many different behaviours.

**To add a GiftVoucher payment type:**

- **Add:** a new class `GiftVoucher implements PaymentMethod` with its own `getName()` and `getFee()` (for example, returning `0.0` for no fee), plus an instance of it in the `$methods` array in `index.php`.
- **Do not change:** `checkout()`, the `PaymentMethod` interface, or any of the four existing payment classes. Because `checkout()` depends only on the interface, it handles the new class automatically.

## Question 4: Abstraction (Report Exporters)

### Output of `php index.php`

```text
=== Question 4: Abstraction (Report Exporters) ===

--- CSV export ---
student_id,name,course,score
22461820,Mario Elikem Adrah,DCIT 201,85
22461821,Ama Mensah,DCIT 201,78
22461822,Kofi Boateng,DCIT 201,62
Generated on 2026-12-24 | Records: 3

--- Markdown export ---
# DCIT 201 Lab Scores

| student_id | name | course | score |
| --- | --- | --- | --- |
| 22461820 | Mario Elikem Adrah | DCIT 201 | 85 |
| 22461821 | Ama Mensah | DCIT 201 | 78 |
| 22461822 | Kofi Boateng | DCIT 201 | 62 |

Generated on 2026-12-24 | Records: 3

Saving files:
output/lab-scores.csv
output/lab-scores.md

Trying to create a ReportExporter object directly:
Blocked: Cannot instantiate abstract class ReportExporter
```

The timestamp uses `date('Y-m-d')`, so it will show the day you run the program. The saved files are in `q4-abstraction/output/`: `lab-scores.csv` and `lab-scores.md`.

### In your README: why `export()` is final, and the roles of interface, abstract class and trait

`export()` is **`final`** because the *steps* of making a report are always the same: take the keys of the first row as columns, write the header, write one line for each row, then write the footer with the record count and timestamp. Making `export()` final guarantees that `CsvExporter` and `MarkdownExporter` cannot change or skip those steps. They only fill in the parts that differ.

`formatHeader()` and `formatRow()` are **`abstract`** because `ReportExporter` cannot know how each format should look: CSV uses commas, Markdown uses a table with `|`. An abstract method has a name and signature but no body, so every concrete subclass *must* provide its own version. Because the class still has abstract methods, PHP will not let you write `new ReportExporter(...)` — we see `Cannot instantiate abstract class ReportExporter` in the output.

The three building blocks have different jobs:

- **Interface (`Exportable`):** a contract listing what methods an exporter must have (`export()` and `getFileExtension()`). It has no code and no properties. It lets `saveReport()` accept *any* object that satisfies the contract, without caring whether it is CSV, Markdown, or something new.
- **Abstract class (`ReportExporter`):** provides shared code and state (`$title`, `$date`, `formatFooter()`, the `final export()` template) while leaving `formatHeader()` and `formatRow()` for subclasses to fill in. It is the common base for `CsvExporter` and `MarkdownExporter`.
- **Trait (`Timestampable`):** supplies one reusable method, `stamp(string $date)`, that returns `Generated on <date>`. `ReportExporter` uses the trait with `use Timestampable;` to get that method without inheriting from another class. A trait is a small mix-in for sharing a behaviour between classes.

## AI tool statement

Yes — I used an AI assistant to help me understand the assignment requirements and to help me with issues I encountered while working through the four questions.

## Submission checklist (for myself)

1. Create a public GitHub repository named `dcit201-assignment2-php-22461820`.
2. Commit work with clear messages (at least 5 commits) and push to GitHub.
3. Open the repository in a private browser window to confirm it is public.
4. On the repository page click **Code → Download ZIP**, open the ZIP to check that it contains `README.md` and all four question folders (including `q4-abstraction/output/`).
5. Upload the ZIP to Sakai before the deadline.
