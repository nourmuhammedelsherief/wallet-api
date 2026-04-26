<?php

namespace App\Listeners;

use App\Events\TransferProcessed;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

// استخدام ShouldQueue يخلي الليسنر يشتغل في الخلفية عبر Horizon
class SendTransferNotificationsListener implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * عدد مرات إعادة المحاولة في حال فشل الليسنر
     */
    public int $tries = 3;

    /**
     * الزمن (بالثواني) الذي ننتظره قبل إعادة المحاولة
     */
    public int $backoff = 60;

    public function __construct()
    {
        //
    }

    /**
     * معالجة الحدث
     */
    public function handle(TransferProcessed $event): void
    {
        // هنا بننفذ المهام التقيلة (إرسال إشعارات، إيميلات، تحديث إحصائيات)
        
        // مثال: تسجيل العملية في الـ Log (مؤقتاً للتأكد من عمله)
        Log::info('Notification Logic Started', [
            'sender_id' => $event->sender->id,
            'receiver_id' => $event->receiver->id,
            'amount' => $event->amount,
        ]);

        // هنا ممكن تنادي Notification class مثلاً:
        // $event->receiver->notify(new \App\Notifications\TransferReceived($event->amount));
    }

    /**
     * معالجة حالة الفشل النهائي
     */
    public function failed(TransferProcessed $event, \Throwable $exception): void
    {
        Log::error('Transfer Notification Failed!', [
            'error' => $exception->getMessage()
        ]);
    }
}
