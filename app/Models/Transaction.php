<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\TransactionType;
use App\Enums\TransactionStatus;

class Transaction extends Model
{
    protected $fillable = ['wallet_id', 'type', 'amount' , 'description', 'status', 'fee' , 'balance_after', 'reference', 'meta'];

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }

    /**
     * خاصية الـ Casts لتحويل البيانات تلقائياً
     */
    protected $casts = [
        'meta' => 'array', // أو 'json' الاتنين شغالين
        'type' => TransactionType::class,
        'status' => TransactionStatus::class,
    ];
}
