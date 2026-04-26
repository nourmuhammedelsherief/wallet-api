<?php
declare(strict_types=1);

class FixedFeeStrategy implements FeeStrategyInterface {
    public function calculate(float $amount, int $walletId): float {
        return 1.00; // عمولة ثابتة 1 جنيه مثلاً
    }
}
