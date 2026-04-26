<?php

declare(strict_types=1);

namespace App\DTOs;

use App\Enums\TransactionType;

readonly class TransactionData
{
    public function __construct(
        public int $walletId,
        public float $amount,
        public TransactionType $type,
        public float $fee = 0.0,
        public ?string $description = null,
        public array $meta = [],
        public ?string $reference = null
    ) {}

    /**
     * ميزة سنيور: تحويل مصفوفة البيانات لـ Object مضمون النوع
     */
    public static function fromRequest(array $validated): self
    {
        return new self(
            walletId: (int) $validated['wallet_id'],
            amount: (float) $validated['amount'],
            // تحويل النص لـ Enum (مهم جداً للـ Type Safety)
            type: TransactionType::from($validated['type'] ?? 'withdraw'),
            description: $validated['description'] ?? null,
            meta: $validated['meta'] ?? [],
            reference: $validated['reference'] ?? str()->uuid()->toString()
        );
    }

    /**
     * حساب المبلغ الإجمالي (المبلغ + العمولة)
     */
    public function totalAmount(): float
    {
        return $this->amount + $this->fee;
    }
}
