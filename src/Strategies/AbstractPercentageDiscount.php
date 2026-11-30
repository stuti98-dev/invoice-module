<?php
declare(strict_types=1);

namespace App\Strategies;

use App\Contracts\DiscountStrategy;
use InvalidArgumentException;

abstract class AbstractPercentageDiscount implements DiscountStrategy
{
    public function __construct(private readonly float $rate)
    {
        if ($rate < 0 || $rate > 1) {
            throw new InvalidArgumentException('Discount rate must be between 0 and 1.');
        }
    }

    public function calculate(float $subtotal): float
    {
        if ($subtotal < 0) {
            throw new InvalidArgumentException('Subtotal cannot be negative.');
        }
        return round($subtotal * $this->rate, 2);
    }

    public function getRate(): float
    {
        return $this->rate;
    }
}
