<?php
declare(strict_types=1);
namespace App\Strategies;
final class PlatinumDiscount extends AbstractPercentageDiscount
{
    public function __construct() { parent::__construct(0.20); }
    public function getTierName(): string { return 'Platinum'; }
}
