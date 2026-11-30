<?php
declare(strict_types=1);

namespace App\Factories;

use App\Contracts\DiscountStrategy;
use App\Strategies\BronzeDiscount;
use App\Strategies\SilverDiscount;
use App\Strategies\GoldDiscount;
use App\Strategies\PlatinumDiscount;
use InvalidArgumentException;

final class DiscountFactory
{
    public static function create(string $tier): DiscountStrategy
    {
        return match (strtolower(trim($tier))) {
            'bronze' => new BronzeDiscount(),
            'silver' => new SilverDiscount(),
            'gold' => new GoldDiscount(),
            'platinum' => new PlatinumDiscount(),
            default => throw new InvalidArgumentException('Unsupported customer tier: ' . $tier),
        };
    }
}
