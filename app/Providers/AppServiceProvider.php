<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Contracts\WalletServiceInterface;
use App\Contracts\FeeStrategyInterface;
use App\Services\WalletService;
use App\Events\TransferProcessed;
use App\Listeners\SendTransferNotificationsListener;
use Illuminate\Support\Facades\Event;
use App\Services\Fees\PercentageFeeStrategy;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // 1. ربط الـ Strategy (هنستخدم النسبة المئوية 1%)
        $this->app->singleton(FeeStrategyInterface::class, function ($app) {
            return new PercentageFeeStrategy(0.01); 
        });

        // 2. ربط الـ Service بالـ Interface
        $this->app->singleton(WalletServiceInterface::class, WalletService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Event::listen(
            TransferProcessed::class,
            SendTransferNotificationsListener::class,
        );
    }
}
