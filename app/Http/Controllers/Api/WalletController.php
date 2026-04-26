<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Contracts\WalletServiceInterface;
use App\Http\Requests\Api\WithdrawRequest;
use App\Http\Resources\TransactionResource;
use App\DTOs\TransactionData;
use Illuminate\Http\JsonResponse;
use Exception;
use App\Http\Requests\Api\DepositRequest;
use App\Http\Requests\Api\TransferRequest;
use App\Enums\TransactionType;
use App\Traits\ApiResponse;

class WalletController extends Controller
{
    use ApiResponse;
    // حقن الـ Interface في الـ Constructor
    public function __construct(
        private readonly WalletServiceInterface $walletService
    ) {}

    /**
     * تنفيذ عملية إيداع في المحفظة
     */
    public function deposit(DepositRequest $request): JsonResponse
    {
        // تحويل البيانات لـ DTO مع تحديد النوع DEPOSIT
        $dto = TransactionData::fromRequest(array_merge($request->validated(), [
            'type' => TransactionType::DEPOSIT->value
        ]));

        $wallet = $this->walletService->deposit($dto);

        return $this->success(
            data: ['new_balance' => (float) $wallet->balance],
            message: 'تم الإيداع بنجاح'
        );
    }


    /**
     * تنفيذ عملية سحب من المحفظة
     */
    public function withdraw(WithdrawRequest $request): JsonResponse
    {
        try {
            // 1. تحويل الـ Request لـ DTO
            $dto = TransactionData::fromRequest($request->validatedWithDefaults());

            // 2. مناداة الـ Service (التي تحتوي على الـ Logic والـ Transactions)
            $wallet = $this->walletService->withdraw($dto);

            // 3. إرجاع رد ناجح
            return response()->json([
                'status' => 'success',
                'message' => 'تمت عملية السحب بنجاح.',
                'data' => [
                    'current_balance' => (float) $wallet->balance,
                    'last_transaction' => new TransactionResource($wallet->transactions()->latest()->first())
                ]
            ], 200);

        } catch (Exception $e) {
            // هندسة الأخطاء: بنرجع رسالة الـ Exception المخصص (مثل InsufficientBalance)
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], $e->getCode() ?: 400);
        }
    }
    // app/Http/Controllers/Api/WalletController.php

    /**
     * تنفيذ عملية تحويل بين محفظتين
     */
    public function transfer(TransferRequest $request): JsonResponse
    {
        try {
            $sender_id = $request->user()->wallet->id; // نفترض أن كل مستخدم يملك محفظة واحدة
            // تنفيذ التحويل من خلال الـ Service
            $this->walletService->transfer(
                $sender_id,
                $request->receiver_id,
                $request->amount
            );

            return response()->json([
                'status' => 'success',
                'message' => 'تم التحويل بنجاح'
            ]);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        }
    }

}
