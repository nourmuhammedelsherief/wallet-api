<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\RegisterRequest;
use App\Http\Requests\Api\LoginRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use App\DTOs\RegisterData;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Exception;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    use ApiResponse;

    public function __construct(
        private readonly AuthService $authService
    ) {}

    /**
     * روت الـ Register
     */
    public function register(RegisterRequest $request): JsonResponse
    {
        $dto = RegisterData::fromRequest($request->validated());

        [$user, $cookie] = $this->authService->register($dto);

        return $this->success(
            data: [
                'user' => new UserResource($user),
            ],
            message: 'User registered successfully.',
            code: 211
        )->withCookie($cookie);
    }

    /**
     * روت الـ Login
     */
    public function login(LoginRequest $request): JsonResponse
    {
        try {
            // 1. مناداة السيرفس عادي جداً واستقبال اليوزر والكوكيز
            [$user, $cookie] = $this->authService->login(
                $request->email,
                $request->password
            );

            // 2. السطر السحري: توليد التوكن الصريح هنا فوراً عشان يتبعت للـ Postman
            $token = $user->createToken('auth_token')->plainTextToken;

            // 3. إرجاع الـ Response النظيف ومعه التوكن
            return $this->success(
                data: [
                    'user' => new UserResource($user),
                    'token' => $token, // 🛑 التوكن هينزل في الجيسون هنا فوراً!
                ],
                message: 'Welcome back!',
                code: 200
            )->withCookie($cookie);

        } catch (Exception $e) {
            return $this->error(
                message: $e->getMessage(),
                code: 401
            );
        }
    }

    /**
     * روت تسجيل الخروج (مؤمن بـ الـ auth:sanctum middleware)
     */
    public function logout(Request $request): JsonResponse
    {
        try {
            // نداء السيرفس وتمرير اليوزر الحالي اللي عامل Login
            $expiredCookie = $this->authService->logout($request->user());

            return $this->success(
                data: null,
                message: 'Logged out successfully and cookie destroyed.',
                code: 200
            )->withCookie($expiredCookie); // إرسال الكوكيز المنتهية للمتصفح ليقوم بحذفها فوراً

        } catch (Exception $e) {
            return $this->error(
                message: $e->getMessage(),
                code: 500
            );
        }
    }

}
