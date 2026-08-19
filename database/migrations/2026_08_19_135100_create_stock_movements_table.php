<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->enum('type', [
                'purchase',
                'sale',
                'loss',
                'damage',
                'internal_consumption',
                'donation',
                'adjustment',
                'other',
            ]);
            // Quantité signée en kg : positive pour une entrée, négative pour une sortie.
            $table->decimal('quantity_kg', 12, 2);
            $table->decimal('stock_after_kg', 12, 2);
            $table->nullableMorphs('reference');
            $table->string('reason')->nullable();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
    }
};
