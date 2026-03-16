<?php

declare(strict_types=1);

namespace App\Livewire;

use App\Models\Fabricante;
use App\Models\Marca;
use App\Models\Produto;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;
use Livewire\WithPagination;
class Products extends Component
{
    use WithPagination;

    /**
     * Retorna o HTML do placeholder de carregamento.
     * @return string
     */
    public function placeholder(): string
    {
        return <<<'HTML'
        <div class="animate-pulse space-y-4">
            <div class="grid grid-cols-3 gap-4">
                <div class="h-10 bg-gray-200 dark:bg-gray-700 rounded-lg"></div>
                <div class="h-10 bg-gray-200 dark:bg-gray-700 rounded-lg"></div>
                <div class="h-10 bg-gray-200 dark:bg-gray-700 rounded-lg"></div>
            </div>
            <div class="h-64 bg-gray-100 dark:bg-gray-800 rounded-xl"></div>
        </div>
        HTML;
    }


    public ?int $fabricanteId = null;
    public ?int $marcaId = null;
    public ?string $search = null;
    public ?int $quantity = 15;

    public array $sort = [
        'column' => 'id',
        'direction' => 'asc',
    ];

    /**
     * Retorna a lista de fabricantes para o select.
     * @return Collection
     */
    #[Computed(cache: true)]
    public function fabricantes(): Collection
    {
        return Fabricante::query()
            ->select('id', 'name')
            ->get()
            ->sortBy(fn($f) => $f->name, SORT_NATURAL | SORT_FLAG_CASE)
            ->values()
            ->map(fn (Fabricante $f) => ['id' => $f->id, 'name' => $f->name]);
    }

    /**
     * Retorna a lista de marcas filtradas por fabricante.
     * @return Collection
     */
    #[Computed]
    public function marcas(): Collection
    {
        if (! $this->fabricanteId) {
            return collect();
        }

        return Marca::query()
            ->select('id', 'name')
            ->where('fabricante_id', $this->fabricanteId)
            ->get()
            ->sortBy(fn($m) => $m->name, SORT_NATURAL | SORT_FLAG_CASE)
            ->values()
            ->map(fn (Marca $m) => ['id' => $m->id, 'name' => $m->name]);
    }

    /**
     * Reseta a marca e a página quando o fabricante muda.
     * @return void
     */
    public function updatedFabricanteId(): void
    {
        $this->marcaId = null;
        $this->resetPage();
    }

    /**
     * Reseta a página quando a marca muda.
     * @return void
     */
    public function updatedMarcaId(): void
    {
        $this->resetPage();
    }

    /**
     * Reseta a página quando a busca muda.
     * @return void
     */
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Retorna os headers da tabela.
     * @return array
     */
    #[Computed]
    public function headers(): array
    {
        return [
            ['index' => 'id', 'label' => '#'],
            ['index' => 'name', 'label' => 'Produto'],
            ['index' => 'marca_name', 'label' => 'Marca', 'sortable' => false],
            ['index' => 'qtd', 'label' => 'Estoque'],
            ['index' => 'formatted_price', 'label' => 'Preço', 'sortable' => false],
            ['index' => 'status', 'label' => 'Status'],
        ];
    }

    /**
     * Retorna os produtos paginados.
     * @return LengthAwarePaginator
     */
    #[Computed]
    public function rows(): LengthAwarePaginator
    {
        return Produto::query()
            ->select(
                'produtos.id',
                'produtos.name',
                'produtos.marca_id',
                'produtos.qtd',
                'produtos.sales_price',
                'produtos.status',
                'marcas.name as marca_name'
            )
            ->join('marcas', 'produtos.marca_id', '=', 'marcas.id')
            ->when($this->fabricanteId, function (Builder $query) {
                $query->where('marcas.fabricante_id', $this->fabricanteId);
            })
            ->when($this->marcaId, function (Builder $query) {
                $query->where('produtos.marca_id', $this->marcaId);
            })
            ->when($this->search, function (Builder $query) {
                $query->where('produtos.name', 'ilike', "%{$this->search}%");
            })
            ->orderBy($this->sort['column'] === 'id' ? 'produtos.id' : $this->sort['column'], $this->sort['direction'])
            ->paginate($this->quantity);
    }

    /**
     * Renderiza a view do componente.
     * @return \Illuminate\Contracts\View\View
     */
    public function render(): \Illuminate\Contracts\View\View
    {
        $rows = $this->rows;

        $rows->getCollection()->transform(function (Produto $produto) {
            $produto->formatted_price = 'R$ ' . number_format($produto->sales_price / 100, 2, ',', '.');
            return $produto;
        });

        return view('livewire.products', [
            'headers' => $this->headers,
            'rows' => $rows,
        ]);
    }
}
