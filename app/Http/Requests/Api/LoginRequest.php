<?php

namespace App\Http\Requests\Api;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @bodyParam email string required الإيميل الخاص بالمستخدم. Example: admin@example.com
     * @bodyParam password string required كلمة السر. Example: password123
     */
    public function rules(): array
    {
        return [
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    /**
     * ميثود سنيور: تنفيذ عملية التحقق وإرجاع التوكن
     */
    public function authenticate(): string
    {
        $user = User::where('email', $this->email)->first();

        if (!$user || !Hash::check($this->password, $user->password)) {
            // رمي Exception بنفس طريقة لارافيل الرسمية عشان يرجع 422
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        // مسح التوكينات القديمة (اختياري لزيادة الأمان: جهاز واحد في المرة)
        $user->tokens()->delete();

        return $user->createToken('auth_token')->plainTextToken;
    }
}
