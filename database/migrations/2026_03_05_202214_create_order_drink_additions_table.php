<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('order_drink_additions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_drink_id')->constrained('order_drinks')->cascadeOnDelete();
            $table->foreignId('addition_id')->constrained()->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_drink_additions');
    }
};