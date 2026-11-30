<?php
declare(strict_types=1);
namespace App\Strategies;
final class BronzeDiscount extends AbstractPercentageDiscount
{
    public function __construct() { parent::__construct(0.05); }
    public function getTierName(): string { return 'Bronze'; }
}
