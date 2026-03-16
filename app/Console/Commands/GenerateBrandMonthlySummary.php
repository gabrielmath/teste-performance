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
     * Executa o comando para atualizar a Materialized View.
     * @return int
     */
    public function handle(): int
    {
        $this->info('Iniciando atualização da Materialized View de vendas por marca...');

        try {
            DB::statement("REFRESH MATERIALIZED VIEW CONCURRENTLY brand_monthly_sales_summary");
            $this->info("Materialized View atualizada com sucesso via REFRESH CONCURRENTLY!");
        } catch (\Exception $e) {
            $this->warn("Falha no refresh concorrente: " . $e->getMessage());
            $this->info("Tentando refresh simples...");

            DB::statement("REFRESH MATERIALIZED VIEW brand_monthly_sales_summary");
            $this->info("Materialized View atualizada com sucesso via REFRESH simples.");
        }

        $totalRecords = DB::table('brand_monthly_sales_summary')->count();
        $this->info("Total de registros na View: {$totalRecords}");

        return Command::SUCCESS;
    }
}
