<?php
declare(strict_types=1);
namespace App\Services\Fees;
use App\Contracts\FeeStrategyInterface;

class PercentageFeeStrategy implements FeeStrategyInterface {
    public function __construct(private float $percentage = 0.01) {} // 1% default

    public function calculate(float $amount, int $walletId): float {
        return $amount * $this->percentage;
    }
}
