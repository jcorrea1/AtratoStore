<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pedidos asignados al vendedor
        Schema::create('marketplace_seller_orders', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('seller_id');
            $table->foreign('seller_id')
                  ->references('id')->on('marketplace_sellers')
                  ->onDelete('cascade');

            // Pedido de Bagisto
            $table->unsignedBigInteger('order_id');
            $table->foreign('order_id')
                  ->references('id')->on('orders')
                  ->onDelete('cascade');

            $table->decimal('seller_total', 12, 2);        // Total que le corresponde al vendedor
            $table->decimal('commission_amount', 12, 2);   // Lo que se queda la plataforma
            $table->decimal('payout_amount', 12, 2);       // seller_total - commission_amount

            $table->enum('status', [
                'pending', 'processing', 'shipped', 'completed', 'cancelled', 'refunded'
            ])->default('pending');

            $table->timestamps();
        });

        // Registro de comisiones y retiros
        Schema::create('marketplace_commissions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('seller_id');
            $table->foreign('seller_id')
                  ->references('id')->on('marketplace_sellers')
                  ->onDelete('cascade');

            $table->unsignedBigInteger('seller_order_id')->nullable();
            $table->foreign('seller_order_id')
                  ->references('id')->on('marketplace_seller_orders')
                  ->onDelete('set null');

            $table->enum('type', ['sale', 'withdrawal', 'adjustment'])->default('sale');

            $table->decimal('gross_amount', 12, 2);        // Venta bruta
            $table->decimal('commission_rate', 5, 2);      // % aplicado
            $table->decimal('commission_amount', 12, 2);   // Monto cobrado
            $table->decimal('net_amount', 12, 2);          // Lo que queda para el vendedor

            $table->enum('status', ['pending', 'approved', 'paid', 'cancelled'])
                  ->default('pending');

            $table->string('transaction_reference')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });

        // Solicitudes de retiro
        Schema::create('marketplace_withdrawals', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('seller_id');
            $table->foreign('seller_id')
                  ->references('id')->on('marketplace_sellers')
                  ->onDelete('cascade');

            $table->decimal('amount', 12, 2);
            $table->string('payout_method');
            $table->json('payout_details');

            $table->enum('status', ['requested', 'processing', 'completed', 'rejected'])
                  ->default('requested');

            $table->text('admin_notes')->nullable();
            $table->timestamp('processed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('marketplace_withdrawals');
        Schema::dropIfExists('marketplace_commissions');
        Schema::dropIfExists('marketplace_seller_orders');
    }
};
