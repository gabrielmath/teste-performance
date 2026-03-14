<?php

declare(strict_types=1);

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Otimização para grandes volumes
        DB::connection()->disableQueryLog();
        
        $this->command->info('Iniciando criacao de Fabricantes, Marcas e Produtos (Volume Massivo)...');

        for ($i = 1; $i <= 3000; $i++) {
            $fabricanteId = DB::table('fabricantes')->insertGetId([
                'name' => "Fabricante {$i}",
                'description' => "Descricao detalhada do fabricante {$i}",
                'uri' => "fabricante-{$i}-" . Str::random(6),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $qtdMarcas = rand(3, 5);
            for ($j = 1; $j <= $qtdMarcas; $j++) {
                $marcaId = DB::table('marcas')->insertGetId([
                    'name' => "Marca {$j} do Fab {$i}",
                    'description' => "Descricao da marca {$j}",
                    'uri' => "marca-f{$i}-m{$j}-" . Str::random(6),
                    'fabricante_id' => $fabricanteId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $qtdProdutos = rand(200, 2000);
                $batchProdutos = [];
                
                for ($k = 1; $k <= $qtdProdutos; $k++) {
                    $cost = rand(500, 100000); // R$ 5,00 a R$ 1.000,00
                    $batchProdutos[] = [
                        'name' => "Produto {$k} M{$marcaId}",
                        'description' => "Descricao do produto {$k}",
                        'marca_id' => $marcaId,
                        'qtd' => rand(0, 500),
                        'cost_price' => $cost,
                        'sales_price' => $cost + rand(100, 50000),
                        'status' => 'active',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    if (count($batchProdutos) >= 1000) {
                        DB::table('produtos')->insert($batchProdutos);
                        $batchProdutos = [];
                    }
                }
                if (!empty($batchProdutos)) {
                    DB::table('produtos')->insert($batchProdutos);
                }
            }

            if ($i % 100 === 0) {
                $this->command->info("Fabricantes processados: {$i}/3000");
            }
        }

        $this->command->info('Iniciando criacao de Pedidos de Venda (Ultimos 25 meses com variacao de preco)...');

        $startDate = Carbon::now()->subMonths(25)->startOfDay();
        $endDate = Carbon::now();
        $currentMonthYear = '';
        $monthFactor = 1.0;

        // Amostra de IDs de produtos para preencher as vendas de forma performática
        $produtosPool = DB::table('produtos')->select('id', 'sales_price')->limit(10000)->get();

        while ($startDate <= $endDate) {
            // Verifica se mudou o mês para recalcular o fator de variação
            $checkMonthYear = $startDate->format('m/Y');
            if ($checkMonthYear !== $currentMonthYear) {
                $currentMonthYear = $checkMonthYear;
                
                // Se for o mês atual, fator é 1.0. Caso contrário, variação de -5% a +10%
                if ($startDate->isCurrentMonth() && $startDate->isCurrentYear()) {
                    $monthFactor = 1.0;
                } else {
                    $monthFactor = 1 + (rand(-5, 10) / 100);
                }
                
                $this->command->info("Processando mes: {$currentMonthYear} | Fator de preco: " . number_format($monthFactor, 2));
            }

            $vendasNoDia = rand(50, 100);
            
            for ($v = 0; $v < $vendasNoDia; $v++) {
                $saleId = DB::table('sales')->insertGetId([
                    'total_amount' => 0,
                    'status' => 'completed',
                    'created_at' => $startDate->copy()->addMinutes(rand(0, 1439)),
                    'updated_at' => $startDate,
                ]);

                $itensNoPedido = rand(10, 50);
                $batchItens = [];
                $totalPedido = 0;

                $randomProducts = $produtosPool->random($itensNoPedido);

                foreach ($randomProducts as $prod) {
                    $qty = rand(1, 10);
                    // Preço de venda com variação do mês (arredondado para inteiro/centavos)
                    $priceAtPurchase = (int) round($prod->sales_price * $monthFactor);
                    
                    $batchItens[] = [
                        'sale_id' => $saleId,
                        'product_id' => $prod->id,
                        'quantity' => $qty,
                        'price_at_purchase' => $priceAtPurchase,
                        'created_at' => $startDate,
                        'updated_at' => $startDate,
                    ];
                    
                    $totalPedido += ($priceAtPurchase * $qty);
                }

                DB::table('carrinho')->insert($batchItens);
                DB::table('sales')->where('id', $saleId)->update(['total_amount' => $totalPedido]);
            }
            
            $startDate->addDay();
        }
        
        $this->command->info('Seed concluida com sucesso!');
    }
}
