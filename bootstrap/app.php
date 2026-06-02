<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->statefulApi(); // 🛑 التكة السحرية اللي بتخلي الـ API يقبل الـ Cookies تلقائياً
        $middleware->encryptCookies(except: ['auth_token']);

    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (\Illuminate\Validation\ValidationException $e) {
        return response()->json([
            'status'  => 'error',
            'message' => 'البيانات المرسلة غير صالحة.',
            'errors'  => $e->errors(), // هنا رسايل الفاليديشن الحقيقية (مثل الـ amount مطلوب)
            'code'    => 422
        ], 422);
    });
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\NotFoundHttpException $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'عذراً، الرابط أو العنصر المطلوب غير موجود بالسيستم.',
                'code'    => 404
            ], 404);
        });

        // 2. هندسة خطأ الـ 500 (حماية السيرفر من الكراش وظهور أكواد غريبة لليوزر)
        $exceptions->render(function (\Throwable $e) {
            return response()->json([
                'status'  => 'error',
                'message' => 'حدث خطأ داخلي في السيرفر، جاري العمل على حله.',
                'code'    => 500,
                // 'debug'   => $e->getMessage() // فك الكومنت عن السطر ده لو عاوز تشوف الإيرور الحقيقي وقت التيست بس
            ], 500);
        });
    })->create();

