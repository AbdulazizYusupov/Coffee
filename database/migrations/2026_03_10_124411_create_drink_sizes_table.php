<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('drink_sizes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('drink_id')->constrained()->cascadeOnDelete();
            $table->enum('label', ['S', 'M', 'L']);
            $table->unsignedSmallInteger('ml'); // 200, 300, 400
            $table->unsignedInteger('price');
            $table->timestamps();
            $table->unique(['drink_id', 'label']);
        });

        // drinks jadvaldan size va price ustunlarini olib tashlash
        Schema::table('drinks', function (Blueprint $table) {
            $table->dropColumn(['size', 'price']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drink_sizes');
        Schema::table('drinks', function (Blueprint $table) {
            $table->float('size')->nullable();
            $table->unsignedInteger('price')->default(0);
        });
    }
};