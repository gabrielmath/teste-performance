<?php

declare(strict_types=1);

namespace App\Livewire;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Component;

class SalesChart extends Component
{
    public string $period = '7d';

    /**
     * Retorna os dados do gráfico de vendas agrupados por dia.
     *
     * @return array{labels: list<string>, data: list<int>}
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

    public function render(): \Illuminate\Contracts\View\View
    {
        return view('livewire.sales-chart', [
            'chartDataJson' => $this->chartData,
        ]);
    }
}
