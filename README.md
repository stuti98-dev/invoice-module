# PHP + MySQL Invoice Module

A framework-independent PHP 8.1+ example demonstrating OOP, Strategy Pattern, Factory Pattern, PDO, MySQL persistence, and HTML invoice rendering.

## Requirements

- PHP 8.1+
- MySQL 8+
- Composer
- PHP PDO MySQL extension

## Setup

1. Create the database and tables:

   ```bash
   mysql -u root -p < database/schema.sql
   ```

2. Configure database credentials using environment variables:

   ```bash
   export DB_HOST=127.0.0.1
   export DB_NAME=invoice_app
   export DB_USER=root
   export DB_PASS=your_password
   ```

   On Windows PowerShell, use `$env:DB_HOST="127.0.0.1"` and equivalent commands for the other variables.

3. Install the Composer autoloader:

   ```bash
   composer install
   ```

4. Start the PHP development server from the project root:

   ```bash
   php -S localhost:8000 -t public
   ```

5. Open http://localhost:8000. The demo creates an invoice for customer ID 1.

## Discount calculation example

The demo items are:

- 2 × 2,500.00 = 5,000.00
- 1 × 1,800.00 = 1,800.00
- 1 × 1,200.00 = 1,200.00

Subtotal = 8,000.00. The seeded customer is Gold, so the discount is 15% (1,200.00), and the invoice total is 6,800.00.

## Design patterns

- **Strategy:** `DiscountStrategy` defines the discount contract. Each tier implements its own strategy.
- **Factory:** `DiscountFactory` chooses and instantiates the strategy based on the customer's tier.
- **OOP / separation of concerns:** calculation, persistence, data models, and rendering are separate classes.
- **Repository:** customer and invoice retrieval are isolated from business logic.

## Adding a new tier

Create a new class extending `AbstractPercentageDiscount`, implement `getTierName()`, then add the new tier to `DiscountFactory::create()` and the MySQL customer tier definition.

## Production notes

- For high-precision financial applications, use integer minor units (paise/cents) or a decimal-money value object rather than binary floating-point arithmetic.
- Validate product IDs, quantities, customer authorization, and prices on the server. Never trust prices submitted by a browser.
- In production, load product prices from the database and build `InvoiceItem` instances from those trusted records.
- Add authentication, CSRF protection, request validation, invoice access controls, and tax handling as required.
- The example stores the tier and discount rate on the invoice so historical invoices retain the applied discount even if tier rules change later.
- Do not expose raw exception details to end users; log them server-side.
