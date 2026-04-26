<?php
namespace App\Services;

use App\Models\User;
use App\DTOs\RegisterData;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class AuthService {
    public function register(RegisterData $data): User {
        return DB::transaction(function () use ($data) {
            // 1. إنشاء المستخدم
            $user = User::create([
                'name' => $data->name,
                'email' => $data->email,
                'password' => Hash::make($data->password),
            ]);

            // 2. إنشاء المحفظة (مبدأ الـ Atomicity)
            $user->wallet()->create([
                'balance' => 0,
                'currency' => 'USD'
            ]);

            return $user;
        });
    }
}
