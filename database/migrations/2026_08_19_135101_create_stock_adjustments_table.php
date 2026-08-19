<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_adjustments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->decimal('theoretical_stock_kg', 12, 2);
            $table->decimal('physical_stock_kg', 12, 2);
            $table->decimal('difference_kg', 12, 2);
            $table->string('reason')->nullable();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->date('adjustment_date');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_adjustments');
    }
};
