<?php

declare(strict_types=1);

namespace App\Contracts;

interface FeeStrategyInterface
{
    // بنمرر المبلغ والمحفظة عشان لو الحسبة معتمدة على نوع العميل
    public function calculate(float $amount, int $walletId): float;
}
