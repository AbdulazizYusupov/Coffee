<?php

// ============================================================
// 1. orders migration ni yangilang (mavjud faylni almashtiring)
// ============================================================
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->integer('product_count')->nullable();
            $table->date('date');
            $table->time('time');
            $table->enum('payment_type', ['cash', 'card']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};