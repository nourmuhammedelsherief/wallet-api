<?php

declare(strict_types=1);

namespace App\Contracts;

use App\DTOs\TransactionData;
use App\Models\Wallet;

interface WalletServiceInterface
{
    public function deposit(TransactionData $data): Wallet;
    public function withdraw(TransactionData $data): Wallet;
    public function transfer(int $senderWalletId, int $receiverWalletId, float $amount): bool;
}
