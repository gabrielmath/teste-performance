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
        Schema::table('carrinho', function (Blueprint $table) {
            $table->index(['sale_id', 'product_id'], 'idx_carrinho_sale_product');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('carrinho', function (Blueprint $table) {
            $table->dropIndex('idx_carrinho_sale_product');
        });
    }
};
