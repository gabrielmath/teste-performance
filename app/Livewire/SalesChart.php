<?php

declare(strict_types=1);

namespace App\Livewire;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Component;

class SalesChart extends Component
{
    /**
     * Retorna o HTML do placeholder de carregamento.
     * @return string
     */
    public function placeholder(): string
    {
        return <<<'HTML'
        <div class="animate-pulse">
            <div class="h-64 bg-gray-200 dark:bg-gray-700 rounded-xl"></div>
        </div>
        HTML;
    }

    public string $period = '7d';

    /**
     * Retorna os dados do gráfico de vendas agrupados por dia.
     * @return array
     */
    #[Computed]
    public function chartData(): array
    {
        $startDate = match ($this->period) {
            '1m' => Carbon::now()->subMonth(),
            '3m' => Carbon::now()->subMonths(3),
            default => Carbon::now()->subDays(7),
        };

        $results = DB::table('sales')
            ->select(DB::raw("DATE(created_at) as date"), DB::raw("COUNT(*) as total"))
            ->where('created_at', '>=', $startDate)
            ->where('status', 'completed')
            ->groupBy(DB::raw("DATE(created_at)"))
            ->orderBy('date')
            ->get();

        return [
            'labels' => $results->pluck('date')->map(fn($d) => Carbon::parse($d)->format('d/m'))->toArray(),
            'data' => $results->pluck('total')->map(fn($v) => (int) $v)->toArray(),
        ];
    }

    /**
     * Renderiza a view do componente com os dados do gráfico.
     * @return \Illuminate\Contracts\View\View
     */
    public function render(): \Illuminate\Contracts\View\View
    {
        return view('livewire.sales-chart', [
            'chartDataJson' => $this->chartData,
        ]);
    }
}
