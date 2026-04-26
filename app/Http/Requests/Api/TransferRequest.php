<?php

namespace App\Http\Requests\Api;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class TransferRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // 'sender_id' => ['required', 'exists:wallets,id'], // نستخدم الـ Authenticated User بدلاً من هذا الحقل
            'receiver_id' => ['required', 'exists:wallets,id', 'different:sender_id'],
            'amount'      => ['required', 'numeric', 'min:0.5'], // أقل تحويل نص دولار مثلاً
        ];
    }
}
