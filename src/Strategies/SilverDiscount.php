<?php
declare(strict_types=1);
namespace App\Strategies;
final class SilverDiscount extends AbstractPercentageDiscount
{
    public function __construct() { parent::__construct(0.10); }
    public function getTierName(): string { return 'Silver'; }
}
