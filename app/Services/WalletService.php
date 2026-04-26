<?php

declare(strict_types=1);

namespace App\Services;

use App\Contracts\WalletServiceInterface;
use App\Contracts\FeeStrategyInterface;
use App\DTOs\TransactionData;
use App\Enums\TransactionStatus;
use App\Enums\TransactionType;
use App\Exceptions\InsufficientBalanceException;
use App\Models\Wallet;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;


class WalletService implements WalletServiceInterface
{
    public function __construct(
        private FeeStrategyInterface $feeStrategy // حقن استراتيجية العمولة
    ) {}

    public function deposit(TransactionData $data): Wallet
    {
        return DB::transaction(function () use ($data) {
            $wallet = Wallet::where('id', $data->walletId)->lockForUpdate()->firstOrFail();
            
            $wallet->increment('balance', $data->amount);
            
            $this->createTransactionRecord($wallet, $data, TransactionStatus::COMPLETED);
            
            return $wallet;
        });
    }

    public function withdraw(TransactionData $data): Wallet
    {
        return DB::transaction(function () use ($data) {
            // 1. القفل المتشائم لمنع الـ Race Condition
            $wallet = Wallet::where('id', $data->walletId)->lockForUpdate()->firstOrFail();

            // 2. حساب العمولة ديناميكياً
            $fee = $this->feeStrategy->calculate($data->amount, $wallet->id);
            $totalRequired = $data->amount + $fee;

            // 3. التحقق من الرصيد (Business Rule)
            if ($wallet->balance < $totalRequired) {
                throw new InsufficientBalanceException();
            }

            // 4. تنفيذ الخصم
            $wallet->decrement('balance', $totalRequired);

            // 5. تسجيل العملية مع الـ JSONB Meta
            $this->createTransactionRecord($wallet, $data, TransactionStatus::COMPLETED, $fee);

            return $wallet;
        });
    }

    private function createTransactionRecord(Wallet $wallet, TransactionData $data, TransactionStatus $status, float $fee = 0): void
    {
        Transaction::create([
            'wallet_id' => $wallet->id,
            'type' => $data->type,
            'amount' => $data->amount,
            'balance_after' => $wallet->balance,
            'status' => $status,
            // 'fee' => $fee, // ضيفنا عمود العمولة
            'reference' => $data->reference ?? str()->uuid(),
            'meta' => array_merge($data->meta, ['fee_strategy' => $this->feeStrategy::class]),
            'description' => $data->description,
        ]);
    }

    public function transfer(int $senderId, int $receiverId, float $amount): bool
    {
        return DB::transaction(function () use ($senderId, $receiverId, $amount) {
            // ترتيب الـ IDs تصاعدياً لمنع الـ Deadlock (قاعدة بنكية 💡)
            $ids = [$senderId, $receiverId];
            sort($ids);

            // عمل Lock للمحفظتين في خطوة واحدة
            $wallets = Wallet::whereIn('id', $ids)->lockForUpdate()->get()->keyBy('id');
            
            $sender = $wallets[$senderId];
            $receiver = $wallets[$receiverId];

            // 1. حساب العمولة (باستخدام الـ Strategy)
            $fee = $this->feeStrategy->calculate($amount, $sender->id);
            $totalDebit = $amount + $fee;

            // 2. التحقق من الرصيد
            if ($sender->balance < $totalDebit) {
                throw new \App\Exceptions\InsufficientBalanceException();
            }

            // 3. الخصم والإضافة (Atomic Operations)
            $sender->decrement('balance', $totalDebit);
            $receiver->increment('balance', $amount);

            // 4. تسجيل العمليات
            $this->recordTransfer($sender, $receiver, $amount, $fee);

            // 5. إطلاق الـ Event (سيتم معالجته في الخلفية)
            event(new \App\Events\TransferProcessed($sender, $receiver, $amount));

            return true;
        });
    }

    private function recordTransfer($sender, $receiver, $amount, $fee): void
    {
        $ref1 = str()->uuid();
        $ref2 = str()->uuid();
        $signature = hash_hmac('sha256', $amount . $sender->id . $ref1, config('app.key'));
        // سجل السحب للمرسل
        $sender->transactions()->create([
            'type' => TransactionType::TRANSFER,
            'amount' => $amount,
            // 'fee' => $fee,
            'balance_after' => $sender->balance,
            'status' => TransactionStatus::COMPLETED,
            'reference' => $ref1,
            'description' => "Transfer to wallet #{$receiver->id}",
            'meta' => ['signature' => $signature] 
        ]);

        // سجل الإيداع للمستقبل
        $receiver->transactions()->create([
            'type' => TransactionType::DEPOSIT,
            'amount' => $amount,
            'balance_after' => $receiver->balance,
            'status' => TransactionStatus::COMPLETED,
            'reference' => $ref2,
            'description' => "Transfer from wallet #{$sender->id}"
        ]);
    }

}
