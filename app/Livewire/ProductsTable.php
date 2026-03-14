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

class ProductsTable extends Component
{
    use WithPagination;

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
     * Lista de fabricantes para o select.
     *
     * @return Collection<int, array{id: int, name: string}>
     */
    #[Computed(cache: true)]
    public function fabricantes(): Collection
    {
        return Fabricante::query()
            ->select('id', 'name')
            ->orderBy('name')
            ->get()
            ->map(fn (Fabricante $f) => ['id' => $f->id, 'name' => $f->name]);
    }

    /**
     * Lista de marcas filtradas pelo fabricante selecionado.
     *
     * @return Collection<int, array{id: int, name: string}>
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
            ->orderBy('name')
            ->get()
            ->map(fn (Marca $m) => ['id' => $m->id, 'name' => $m->name]);
    }

    /**
     * Quando Fabricante muda, reseta a Marca.
     */
    public function updatedFabricanteId(): void
    {
        $this->marcaId = null;
        $this->resetPage();
    }

    /**
     * Quando Marca muda, reseta a página.
     */
    public function updatedMarcaId(): void
    {
        $this->resetPage();
    }

    /**
     * Quando busca muda, reseta a página.
     */
    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    /**
     * Headers da tabela TallStack UI.
     */
    public function getHeadersProperty(): array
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
     * Rows paginados da tabela.
     */
    public function getRowsProperty(): LengthAwarePaginator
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

    public function render(): \Illuminate\Contracts\View\View
    {
        $rows = $this->rows;

        // Adiciona campo de preço formatado sem query extra
        $rows->getCollection()->transform(function (Produto $produto) {
            $produto->formatted_price = 'R$ ' . number_format($produto->sales_price / 100, 2, ',', '.');
            return $produto;
        });

        return view('livewire.products-table', [
            'headers' => $this->headers,
            'rows' => $rows,
        ]);
    }
}
