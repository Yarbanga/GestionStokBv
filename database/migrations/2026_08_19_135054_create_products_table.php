<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->string('code')->unique();
            $table->string('name');
            $table->string('brand')->nullable();
            $table->text('description')->nullable();
            $table->string('image')->nullable();

            // Conditionnement : null si le produit ne se vend qu'au kg.
            $table->decimal('weight_per_bag', 10, 2)->nullable();

            $table->decimal('purchase_price_bag', 12, 2)->nullable();
            $table->decimal('sale_price_bag', 12, 2)->nullable();
            $table->decimal('purchase_price_kg', 12, 2);
            $table->decimal('sale_price_kg', 12, 2);

            // Le kilogramme est l'unité de référence du stock (cf. point 3 du cahier des charges).
            $table->decimal('stock_quantity_kg', 12, 2)->default(0);
            $table->decimal('minimum_stock_kg', 12, 2)->default(0);

            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
