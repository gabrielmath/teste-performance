<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\BrandMonthlySalesSummary;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Component;

class BrandStackedChart extends Component
{
    /**
     * Retorna o HTML do placeholder de carregamento.
     * @return string
     */
    public function placeholder(): string
    {
        return <<<'HTML'
        <div class="animate-pulse">
            <div class="h-72 bg-gray-200 dark:bg-gray-700 rounded-xl"></div>
        </div>
        HTML;
    }

    /**
     * Retorna os dados para o gráfico de barras empilhadas 100%.
     * @return array
     */
    #[Computed]
    public function chartData(): array
    {
        $months = BrandMonthlySalesSummary::query()
            ->select('year_month')
            ->distinct()
            ->orderByDesc('year_month')
            ->limit(3)
            ->pluck('year_month')
            ->sort()
            ->values()
            ->toArray();

        if (empty($months)) {
            return ['months' => [], 'datasets' => []];
        }

        $topBrands = BrandMonthlySalesSummary::query()
            ->select('marca_id', DB::raw('SUM(total_sales) as total'))
            ->whereIn('year_month', $months)
            ->groupBy('marca_id')
            ->orderByDesc('total')
            ->limit(10)
            ->pluck('marca_id')
            ->toArray();

        $allData = BrandMonthlySalesSummary::query()
            ->select('marca_id', 'year_month', 'total_sales')
            ->whereIn('year_month', $months)
            ->get();

        $brandNames = DB::table('marcas')
            ->whereIn('id', $topBrands)
            ->pluck('name', 'id')
            ->toArray();

        $monthTotals = [];
        foreach ($months as $month) {
            $monthTotals[$month] = $allData->where('year_month', $month)->sum('total_sales');
        }

        $colors = [
            '#6366f1', '#f43f5e', '#10b981', '#f59e0b', '#8b5cf6',
            '#06b6d4', '#ec4899', '#84cc16', '#f97316', '#14b8a6',
            '#94a3b8',
        ];

        $datasets = [];

        foreach ($topBrands as $idx => $brandId) {
            $data = [];
            foreach ($months as $month) {
                $brandTotal = $allData
                    ->where('marca_id', $brandId)
                    ->where('year_month', $month)
                    ->sum('total_sales');

                $percentage = $monthTotals[$month] > 0
                    ? round(($brandTotal / $monthTotals[$month]) * 100, 2)
                    : 0;

                $data[] = $percentage;
            }

            $datasets[] = [
                'label' => $brandNames[$brandId] ?? "Marca {$brandId}",
                'data' => $data,
                'backgroundColor' => $colors[$idx] ?? '#94a3b8',
            ];
        }

        $outrosData = [];
        foreach ($months as $mIdx => $month) {
            $topSum = 0;
            foreach ($datasets as $ds) {
                $topSum += $ds['data'][$mIdx];
            }
            $outrosData[] = round(max(0, 100 - $topSum), 2);
        }

        if (array_sum($outrosData) > 0) {
            $datasets[] = [
                'label' => 'Outros',
                'data' => $outrosData,
                'backgroundColor' => $colors[10],
            ];
        }

        $formattedMonths = array_map(function (string $ym) {
            $parts = explode('-', $ym);
            $monthNames = [
                '01' => 'Jan', '02' => 'Fev', '03' => 'Mar', '04' => 'Abr',
                '05' => 'Mai', '06' => 'Jun', '07' => 'Jul', '08' => 'Ago',
                '09' => 'Set', '10' => 'Out', '11' => 'Nov', '12' => 'Dez',
            ];
            return ($monthNames[$parts[1]] ?? $parts[1]) . '/' . $parts[0];
        }, $months);

        return [
            'months' => $formattedMonths,
            'datasets' => $datasets,
        ];
    }

    /**
     * Renderiza a view do componente com os dados do gráfico.
     * @return \Illuminate\Contracts\View\View
     */
    public function render(): \Illuminate\Contracts\View\View
    {
        return view('livewire.brand-stacked-chart', [
            'chartDataJson' => $this->chartData,
        ]);
    }
}
