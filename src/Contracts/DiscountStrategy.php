<?php
declare(strict_types=1);

namespace App\Contracts;

interface DiscountStrategy
{
    public function calculate(float $subtotal): float;
    public function getRate(): float;
    public function getTierName(): string;
}
