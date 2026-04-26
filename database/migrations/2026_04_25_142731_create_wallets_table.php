<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->decimal('balance', 15, 4)->default(0);
            $table->string('currency', 3)->default('USD'); // ISO currency code
            $table->timestamps();

            // Postgres Check Constraint: يمنع الرصيد يبقى سالب تحت أي ظرف
        });
        DB::statement('ALTER TABLE wallets ADD CONSTRAINT balance_not_negative CHECK (balance >= 0)');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wallets');
    }
};
