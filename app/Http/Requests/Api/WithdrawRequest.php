<?php

namespace App\Http\Requests\Api;

use App\Enums\TransactionType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class WithdrawRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // في العادي بنتشيك لو المستخدم يملك المحفظة
    }

    public function rules(): array
    {
        return [
            'wallet_id' => ['required', 'exists:wallets,id'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'description' => ['nullable', 'string', 'max:255'],
            'meta' => ['nullable', 'array'],
        ];
    }

    /**
     * لمسة سنيور: تجهيز البيانات قبل إرسالها للـ Service
     */
    public function validatedWithDefaults(): array
    {
        return array_merge($this->validated(), [
            'type' => TransactionType::WITHDRAW->value,
            'reference' => str()->uuid()->toString(),
        ]);
    }
}
