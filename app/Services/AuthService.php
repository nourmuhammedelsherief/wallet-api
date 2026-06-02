<?php

namespace App\Services;

use App\Models\User;
use App\DTOs\RegisterData;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Cookie;
use Exception;

class AuthService
{
    /**
     * تسجيل مستخدم جديد وصناعة محفظته والكوكيز الآمنة
     */
    public function register(RegisterData $data): array
    {
        return DB::transaction(function () use ($data) {
            // 1. إنشاء المستخدم
            $user = User::create([
                'name'     => $data->name,
                'email'    => $data->email,
                'password' => Hash::make($data->password),
            ]);

            // 2. إنشاء المحفظة (Atomicity)
            $user->wallet()->create([
                'balance'  => 0,
                'currency' => 'USD',
            ]);

            // 3. توليد الكوكيز الآمنة باستخدام التوكن
            $cookie = $this->generateHttpOnlyCookie($user);

            return [$user, $cookie];
        });
    }

    /**
     * التحقق من بيانات الدخول وتوليد الكوكيز الآمنة
     */
    public function login(string $email, string $password): array
    {
        $user = User::whereEmail($email)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            throw new Exception("بيانات الدخول غير صحيحة!");
        }

        // مسح التوكنز القديمة لليوزر كـ حماية إضافية (أمان كامل)
        $user->tokens()->delete();

        $cookie = $this->generateHttpOnlyCookie($user);

        return [$user, $cookie];
    }

    /**
     * دالة مساعدة خاصة (Private) لصناعة الـ HttpOnly Cookie الحديدية لحماية الـ React من الـ XSS
     */
    private function generateHttpOnlyCookie(User $user)
    {
        $plainTextToken = $user->createToken('auth_token')->plainTextToken;

        // صنع كوكيز مشفرة ومحمية لا يمكن قراءتها بـ الـ JavaScript نهائياً
        return cookie(
            'auth_token',
            $plainTextToken,
            60 * 24, // صالحة لمدة يوم كامل (1440 دقيقة)
            '/',
            null,
            true,   // Secure: لا تنتقل إلا عبر بروتوكول HTTPS المشفر
            true,   // HttpOnly: تمنع كود الـ React من قراءتها أو سرقتها بثغرات XSS
            false,
            'Strict' // SameSite: حماية خارقة ضد هجمات الـ CSRF
        );
    }

    /**
     * تسجيل الخروج: تدمير التوكن في الداتابيز وصناعة كوكيز منتهية الصلاحية لحذفها من المتصفح
     */
    public function logout($user): Cookie
    {
        $user->currentAccessToken()->delete();

        // 2. صناعة كوكيز "منتهية الصلاحية" (Expired Cookie)
        // بنخلي الوقت بالسالب (-1) وقيمتها فارغة، وده بيجبر المتصفح على حذفها فوراً
        return cookie(
            'auth_token',
            '', // قيمة فارغة
            -1, // وقت منتهي في الماضي
            '/',
            null,
            true,  // Secure
            true,  // HttpOnly
            false,
            'Strict'
        );
    }

}
