<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Config\Database;
use App\Models\InvoiceItem;
use App\Renderers\InvoiceRenderer;
use App\Repositories\CustomerRepository;
use App\Repositories\ProductRepository;
use App\Repositories\InvoiceRepository;
use App\Services\InvoiceService;
use App\Services\SubtotalCalculator;

$e = static fn($value): string => htmlspecialchars(
    (string)$value,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

$money = static fn($value): string => '₹' . number_format((float)$value, 2);

try {
    $pdo = Database::connect();

    $customers = (new CustomerRepository($pdo))->findAll();
    $products = (new ProductRepository($pdo))->findAll();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $customerId = filter_input(INPUT_POST, 'customer_id', FILTER_VALIDATE_INT);

        if (!$customerId) {
            throw new RuntimeException('Please select a valid customer.');
        }

        $customer = (new CustomerRepository($pdo))->findById((int)$customerId);

        $productIds = $_POST['product_id'] ?? [];
        $quantities = $_POST['quantity'] ?? [];

        if (
            !is_array($productIds) ||
            !is_array($quantities) ||
            count($productIds) !== count($quantities)
        ) {
            throw new RuntimeException('Invalid product details submitted.');
        }

        $items = [];
        $productRepository = new ProductRepository($pdo);

        foreach ($productIds as $index => $rawProductId) {

            $productId = filter_var($rawProductId, FILTER_VALIDATE_INT);
            $quantity = filter_var(
                $quantities[$index] ?? null,
                FILTER_VALIDATE_INT
            );

            if (!$productId || !$quantity || $quantity < 1) {
                throw new RuntimeException(
                    'Select a product and enter a quantity of at least 1.'
                );
            }

            // Retrieve trusted product price from MySQL.
            $product = $productRepository->findById((int)$productId);

            $items[] = new InvoiceItem(
                $product->id,
                $product->name,
                (int)$quantity,
                $product->unitPrice
            );
        }

        // Calculate discount and save invoice.
        $service = new InvoiceService(
            $pdo,
            new SubtotalCalculator()
        );

        $invoiceId = $service->create($customer, $items);

        // Retrieve saved invoice.
        $invoiceData = (new InvoiceRepository($pdo))
            ->findWithItems($invoiceId);

        // Render formatted invoice.
        echo (new InvoiceRenderer())->render($invoiceData);

        exit;
    }

} catch (Throwable $exception) {
    $error = $exception->getMessage();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Create Invoice</title>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 32px;
    background: #f2f4f7;
    color: #202938;
    font-family: Arial, sans-serif;
}

.wrap {
    max-width: 850px;
    margin: auto;
    background: white;
    padding: 32px;
    border-radius: 12px;
    box-shadow: 0 8px 30px #0000000d;
}

h1 {
    margin-top: 0;
}

.muted {
    color: #6b7280;
}

.field {
    margin: 20px 0;
}

label {
    display: block;
    font-weight: 600;
    margin-bottom: 8px;
}

select, input {
    width: 100%;
    padding: 11px;
    border: 1px solid #d1d5db;
    border-radius: 7px;
    background: white;
    font-size: 15px;
}

.item {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 14px;
    margin-bottom: 14px;
}

button {
    padding: 12px 18px;
    border: 0;
    border-radius: 7px;
    background: #1f2937;
    color: white;
    font-weight: 600;
    cursor: pointer;
}

.error {
    background: #fee2e2;
    color: #991b1b;
    padding: 12px;
    border-radius: 7px;
    margin-bottom: 18px;
}

.note {
    background: #eff6ff;
    padding: 14px;
    border-radius: 7px;
    color: #1e40af;
    font-size: 14px;
}

@media(max-width:600px) {
    body {
        padding: 12px;
    }

    .wrap {
        padding: 20px;
    }

    .item {
        grid-template-columns: 1fr;
    }
}
</style>

</head>

<body>

<main class="wrap">

<h1>Create an invoice</h1>

<p class="muted">
Choose a customer, add products and generate an invoice
with the customer's tier discount.
</p>

<?php if (isset($error)): ?>

<div class="error">
    <?= $e($error) ?>
</div>

<?php endif; ?>

<?php if (empty($customers) || empty($products)): ?>

<div class="error">
    No customers or products found.
    Please check your database.
</div>

<?php else: ?>

<form method="post">

<div class="field">

<label for="customer">Customer</label>

<select id="customer" name="customer_id" required>

<option value="">-- Select customer --</option>

<?php foreach ($customers as $customer): ?>

<option value="<?= $customer->id ?>">
    <?= $e($customer->name) ?>
    (<?= $e($customer->tier) ?>)
</option>

<?php endforeach; ?>

</select>

</div>

<h3>Invoice Items</h3>

<?php for ($i = 1; $i <= 3; $i++): ?>

<div class="item">

<div>

<label for="product<?= $i ?>">Product</label>

<select
    id="product<?= $i ?>"
    name="product_id[]"
    <?= $i === 1 ? 'required' : '' ?>
>

<option value="">-- Select product --</option>

<?php foreach ($products as $product): ?>

<option value="<?= $product->id ?>">

<?= $e($product->name) ?>
— <?= $money($product->unitPrice) ?>

</option>

<?php endforeach; ?>

</select>

</div>

<div>

<label for="quantity<?= $i ?>">Quantity</label>

<input
    id="quantity<?= $i ?>"
    type="number"
    name="quantity[]"
    min="1"
    value="1"
    <?= $i === 1 ? 'required' : '' ?>
>

</div>

</div>

<?php endfor; ?>

<div class="note">

Discount is applied automatically:

Bronze 5% | Silver 10% | Gold 15% | Platinum 20%.

</div>

<div class="field">

<button type="submit">
    Generate Invoice
</button>

</div>

</form>

<?php endif; ?>

</main>

</body>
</html>
