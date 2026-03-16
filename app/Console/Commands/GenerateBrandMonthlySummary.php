<?php

declare(strict_types=1);

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateBrandMonthlySummary extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'app:generate-brand-monthly-summary';

    /**
     * The console command description.
     */
    protected $description = 'Gera/atualiza a tabela de resumo mensal de vendas por marca a partir dos dados de carrinho e vendas.';

    /**
     * Executa o comando para gerar o resumo mensal de vendas.
     * @return int
     */
    public function handle(): int
    {
        $this->info('Limpando tabela de resumo existente...');
        DB::table('brand_monthly_sales_summary')->truncate();

        $this->info('Gerando resumo mensal de vendas por marca...');

        $query = "
            INSERT INTO brand_monthly_sales_summary (marca_id, year_month, total_sales, total_quantity, order_count, created_at, updated_at)
            SELECT
                p.marca_id,
                TO_CHAR(s.created_at, 'YYYY-MM') AS year_month,
                SUM(c.price_at_purchase * c.quantity) AS total_sales,
                SUM(c.quantity) AS total_quantity,
                COUNT(DISTINCT c.sale_id) AS order_count,
                NOW() AS created_at,
                NOW() AS updated_at
            FROM carrinho c
            INNER JOIN sales s ON c.sale_id = s.id
            INNER JOIN produtos p ON c.product_id = p.id
            GROUP BY p.marca_id, TO_CHAR(s.created_at, 'YYYY-MM')
            ORDER BY year_month, p.marca_id
        ";

        DB::statement($query);

        $totalRecords = DB::table('brand_monthly_sales_summary')->count();
        $this->info("Resumo gerado com sucesso! Total de registros: {$totalRecords}");

        return Command::SUCCESS;
    }
}
