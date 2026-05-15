<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('marketplace_sellers', function (Blueprint $table) {
            $table->id();

            // Relación con el usuario de Bagisto
            $table->unsignedBigInteger('customer_id')->unique();
            $table->foreign('customer_id')
                  ->references('id')->on('customers')
                  ->onDelete('cascade');

            // Datos del negocio
            $table->string('shop_name');
            $table->string('shop_slug')->unique();
            $table->text('shop_description')->nullable();
            $table->string('shop_logo')->nullable();
            $table->string('shop_banner')->nullable();

            // Contacto
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('country', 2)->nullable();

            // Cuenta bancaria / pago
            $table->string('payout_method')->default('bank_transfer');
            $table->json('payout_details')->nullable();   // IBAN, PayPal email, etc.

            // Comisión personalizada (null = usa la global del config)
            $table->decimal('commission_rate', 5, 2)->nullable();

            // Estado
            $table->enum('status', ['pending', 'approved', 'suspended'])->default('pending');

            // Estadísticas rápidas (se actualizan en eventos)
            $table->unsignedInteger('total_products')->default(0);
            $table->unsignedInteger('total_orders')->default(0);
            $table->decimal('total_revenue', 12, 2)->default(0);
            $table->decimal('pending_payout', 12, 2)->default(0);

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketplace_sellers');
    }
};
