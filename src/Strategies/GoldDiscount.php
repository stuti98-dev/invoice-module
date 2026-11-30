<?php
declare(strict_types=1);
namespace App\Strategies;
final class GoldDiscount extends AbstractPercentageDiscount
{
    public function __construct() { parent::__construct(0.15); }
    public function getTierName(): string { return 'Gold'; }
}
