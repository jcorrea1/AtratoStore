<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marketplace_seller_products', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('seller_id');
            $table->foreign('seller_id')
                  ->references('id')->on('marketplace_sellers')
                  ->onDelete('cascade');

            // Relación con producto de Bagisto
            $table->unsignedBigInteger('product_id');
            $table->foreign('product_id')
                  ->references('id')->on('products')
                  ->onDelete('cascade');

            // Estado del producto en el marketplace
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('rejection_reason')->nullable();

            // Precio del vendedor (puede diferir del catálogo base)
            $table->decimal('seller_price', 12, 2)->nullable();
            $table->unsignedInteger('seller_stock')->default(0);

            $table->timestamps();

            $table->unique(['seller_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketplace_seller_products');
    }
};
