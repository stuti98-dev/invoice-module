<?php
declare(strict_types=1);

namespace App\Services;

use App\Models\InvoiceItem;

final class SubtotalCalculator
{
    /** @param InvoiceItem[] $items */
    public function calculate(array $items): float
    {
        return round(array_sum(array_map(
            static fn(InvoiceItem $item): float => $item->subtotal,
            $items
        )), 2);
    }
}
