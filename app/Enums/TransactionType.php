<?php
declare(strict_types=1);

namespace App\Enums;

enum TransactionType: string
{
    case DEPOSIT = 'deposit';
    case WITHDRAW = 'withdraw';
    case TRANSFER = 'transfer';

    /**
     * هل العملية دي بتزود الرصيد؟
     */
    public function isCredit(): bool
    {
        return $this === self::DEPOSIT;
    }

    /**
     * هل العملية دي بتنقص الرصيد؟
     */
    public function isDebit(): bool
    {
        return in_array($this, [self::WITHDRAW, self::TRANSFER]);
    }
}
