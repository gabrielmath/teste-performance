<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\BrandMonthlySalesSummary;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;
class BrandSales extends Component
{
    use WithPagination;

    /**
     * Retorna o HTML do placeholder de carregamento.
     * @return string
     */
    public function placeholder(): string
    {
        return <<<'HTML'
        <div class="animate-pulse space-y-3">
            <div class="h-10 bg-gray-200 dark:bg-gray-700 rounded-t-xl"></div>
            <div class="h-8 bg-gray-100 dark:bg-gray-800 rounded"></div>
            <div class="h-8 bg-gray-100 dark:bg-gray-800 rounded"></div>
            <div class="h-8 bg-gray-100 dark:bg-gray-800 rounded"></div>
            <div class="h-8 bg-gray-100 dark:bg-gray-800 rounded"></div>
        </div>
        HTML;
    }


    public ?int $quantity = 20;

    /**
     * Retorna os meses disponíveis para exibição.
     * @return array
     */
    #[Computed(cache: true)]
    public function months(): array
    {
        return BrandMonthlySalesSummary::query()
            ->select('year_month')
            ->distinct()
            ->orderByDesc('year_month')
            ->limit(6)
            ->pluck('year_month')
            ->sort()
            ->values()
            ->toArray();
    }

    /**
     * Renderiza a view do componente com os dados pivotados.
     * @return \Illuminate\Contracts\View\View
     */
    public function render(): \Illuminate\Contracts\View\View
    {
        $months = $this->months;

        $query = BrandMonthlySalesSummary::query()
            ->select('brand_monthly_sales_summary.marca_id', 'marcas.name as marca_name')
            ->selectRaw('SUM(total_sales) as grand_total')
            ->join('marcas', 'marcas.id', '=', 'brand_monthly_sales_summary.marca_id');

        foreach ($months as $month) {
            $query->selectRaw(
                "SUM(CASE WHEN year_month = ? THEN total_sales ELSE 0 END) as \"{$month}\"",
                [$month]
            );
        }

        $rows = $query
            ->groupBy('brand_monthly_sales_summary.marca_id', 'marcas.name')
            ->orderByDesc('grand_total')
            ->paginate($this->quantity);

        $rows->getCollection()->transform(function ($row) use ($months) {
            $row->grand_total_formatted = 'R$ ' . number_format($row->grand_total / 100, 2, ',', '.');
            foreach ($months as $month) {
                $value = $row->{$month} ?? 0;
                $row->{"formatted_{$month}"} = $value > 0
                    ? 'R$ ' . number_format($value / 100, 2, ',', '.')
                    : '-';
            }
            return $row;
        });

        return view('livewire.brand-sales', [
            'rows' => $rows,
            'months' => $months,
        ]);
    }
}
