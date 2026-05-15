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
        Schema::table('products', function (Blueprint $table) {

            // Relación con el vendedor (admins)
            $table->unsignedInteger('seller_id')
                  ->nullable()
                  ->after('attribute_family_id');

            $table->foreign('seller_id')
                  ->references('id')
                  ->on('admins')
                  ->onDelete('set null');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {

            $table->dropForeign(['seller_id']);

            $table->dropColumn('seller_id');

        });
    }
};
