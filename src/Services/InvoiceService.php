<?php
declare(strict_types=1);

namespace App\Services;

use App\Factories\DiscountFactory;
use App\Models\Customer;
use App\Models\InvoiceItem;
use PDO;
use RuntimeException;
use Throwable;

final class InvoiceService
{
    public function __construct(
        private readonly PDO $pdo,
        private readonly SubtotalCalculator $subtotalCalculator
    ) {}

    /** @param InvoiceItem[] $items */
    public function create(Customer $customer, array $items): int
    {
        if ($items === []) {
            throw new RuntimeException('Add at least one product to the invoice.');
        }
        foreach ($items as $item) {
            if (!$item instanceof InvoiceItem) {
                throw new RuntimeException('Invalid invoice item supplied.');
            }
        }

        $subtotal = $this->subtotalCalculator->calculate($items);
        $strategy = DiscountFactory::create($customer->tier);
        $discount = $strategy->calculate($subtotal);
        $total = round($subtotal - $discount, 2);

        try {
            $this->pdo->beginTransaction();

            $stmt = $this->pdo->prepare(
                'INSERT INTO invoices (customer_id, customer_tier, subtotal, discount_rate, discount_amount, total)
                 VALUES (:customer_id, :customer_tier, :subtotal, :discount_rate, :discount_amount, :total)'
            );
            $stmt->execute([
                'customer_id' => $customer->id,
                'customer_tier' => $customer->tier,
                'subtotal' => number_format($subtotal, 2, '.', ''),
                'discount_rate' => number_format($strategy->getRate() * 100, 2, '.', ''),
                'discount_amount' => number_format($discount, 2, '.', ''),
                'total' => number_format($total, 2, '.', ''),
            ]);

            $invoiceId = (int)$this->pdo->lastInsertId();

            $line = $this->pdo->prepare(
                'INSERT INTO invoice_items (invoice_id, product_id, description, quantity, unit_price, line_subtotal)
                 VALUES (:invoice_id, :product_id, :description, :quantity, :unit_price, :line_subtotal)'
            );

            foreach ($items as $item) {
                $line->execute([
                    'invoice_id' => $invoiceId,
                    'product_id' => $item->productId,
                    'description' => $item->description,
                    'quantity' => $item->quantity,
                    'unit_price' => number_format($item->unitPrice, 2, '.', ''),
                    'line_subtotal' => number_format($item->subtotal, 2, '.', ''),
                ]);
            }

            $this->pdo->commit();
            return $invoiceId;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }
}
