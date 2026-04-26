<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\RegisterRequest;
use App\Http\Resources\UserResource;
use App\Services\AuthService;
use App\DTOs\RegisterData;
use Illuminate\Http\JsonResponse;
use App\Http\Requests\Api\LoginRequest;
use App\Traits\ApiResponse; // استدعاء الـ Trait

class AuthController extends Controller
{
    use ApiResponse; // تفعيل الـ Trait

    public function __construct(
        private readonly AuthService $authService
    ) {}

    public function register(RegisterRequest $request)
    {
        $dto = RegisterData::fromRequest($request->validated());
        $user = $this->authService->register($dto);

        // استخدام الـ Trait والـ Resource معاً
        return $this->success(
            data: [
                'user'  => new UserResource($user),
                'token' => $user->createToken('auth_token')->plainTextToken,
            ],
            message: 'User registered successfully',
            code: 201
        );
    }
    public function login(LoginRequest $request): JsonResponse {
        // الـ LoginRequest هيكون جواه الـ Logic بتاع التأكد من كلمة السر
        $token = $request->authenticate();

        return $this->success(
            data: [
                'token' => $token
            ],
            message: 'Welcome back!'
        );
    }
}
