<?php
declare(strict_types=1);

namespace App\Models;

use InvalidArgumentException;

final class InvoiceItem
{
    public readonly float $subtotal;

    public function __construct(
        public readonly int $productId,
        public readonly string $description,
        public readonly int $quantity,
        public readonly float $unitPrice
    ) {
        if ($quantity < 1) {
            throw new InvalidArgumentException('Quantity must be at least 1.');
        }
        if ($unitPrice < 0) {
            throw new InvalidArgumentException('Unit price cannot be negative.');
        }
        $this->subtotal = round($quantity * $unitPrice, 2);
    }
}
