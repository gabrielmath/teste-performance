<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Criamos a Materialized View (MV)
        // A MV armazena fisicamente o resultado da query abaixo no disco.
        DB::statement("
            CREATE MATERIALIZED VIEW brand_monthly_sales_summary AS
            SELECT
                -- Geramos um ID único baseado na linha para manter compatibilidade com o Eloquent do Laravel
                (ROW_NUMBER() OVER ())::INT AS id,

                -- Agrupamos por marca
                p.marca_id,

                -- Formatamos a data da venda para o formato Ano-Mês (ex: 2026-03)
                TO_CHAR(s.created_at, 'YYYY-MM') AS year_month,

                -- Calculamos o total vendido (multiplicando preço unitário pela quantidade no momento da compra)
                SUM(c.price_at_purchase * c.quantity) AS total_sales,

                -- Somamos a quantidade total de itens vendidos
                SUM(c.quantity) AS total_quantity,

                -- Contamos quantos pedidos diferentes (Sales) compuseram esse volume
                COUNT(DISTINCT c.sale_id) AS order_count
            FROM carrinho c
            INNER JOIN sales s ON c.sale_id = s.id
            INNER JOIN produtos p ON c.product_id = p.id
            GROUP BY p.marca_id, TO_CHAR(s.created_at, 'YYYY-MM')
        ");

        // 2. Criamos um Índice Único (Obrigatório para REFRESH CONCURRENTLY)
        // Sem um índice único, o Postgres não consegue atualizar a view em background sem travar as leituras.
        DB::statement("CREATE UNIQUE INDEX uq_brand_month_mv ON brand_monthly_sales_summary (marca_id, year_month)");

        // 3. Índice adicional para buscas rápidas por data
        DB::statement("CREATE INDEX idx_summary_year_month_mv ON brand_monthly_sales_summary (year_month)");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP MATERIALIZED VIEW IF EXISTS brand_monthly_sales_summary");
    }
};
