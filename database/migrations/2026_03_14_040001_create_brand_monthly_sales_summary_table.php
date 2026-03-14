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
        Schema::create('brand_monthly_sales_summary', function (Blueprint $table) {
            $table->id();
            $table->foreignId('marca_id')->constrained('marcas')->onDelete('cascade');
            $table->string('year_month', 7); // "YYYY-MM"
            $table->bigInteger('total_sales')->default(0); // valor em centavos
            $table->integer('total_quantity')->default(0);
            $table->integer('order_count')->default(0);
            $table->timestamps();

            $table->unique(['marca_id', 'year_month'], 'uq_brand_month');
            $table->index('year_month', 'idx_summary_year_month');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('brand_monthly_sales_summary');
    }
};
