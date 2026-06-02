<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Register New User
 * @bodyParam name string required Examble : Nour
 * @bodyParam email string required user email Example: nour@gmail.com
 * @bodyParam password string required كلمة المرور (حد أدنى 8 أحرف). Example: Secret123!
 * @bodyParam password_confirmation string required تأكيد كلمة المرور. Example: Secret123!
 */
class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'], // password_confirmation
        ];
    }
}
