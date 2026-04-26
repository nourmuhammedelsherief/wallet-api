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
        Schema::create('transactions', function (Blueprint $table) {
        $table->id();
            $table->foreignId('wallet_id')->constrained()->onDelete('cascade');
            $table->string('type'); 
            
            $table->decimal('amount', 15, 4);
            $table->decimal('balance_after', 15, 4);
            $table->string('status')->default('pending');

            // استخدام الـ Reference برضه كـ Index للبحث السريع
            $table->string('reference')->unique()->nullable();

            // هنا التعديل لـ jsonb
            $table->jsonb('meta')->nullable();

            // إضافة حقل للوصف (Description) عشان واجهة المستخدم
            $table->string('description')->nullable();

            $table->timestamps();

            // Index احترافي للـ jsonb (لو حبيت تبحث جوه البيانات)
            // $table->rawIndex("meta->'payment_method'", 'index_meta_payment_method');
            
            $table->index(['wallet_id', 'status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
