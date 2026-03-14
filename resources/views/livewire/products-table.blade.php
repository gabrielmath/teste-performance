<div>
    {{-- Filtros --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div>
            <label class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-1">Fabricante</label>
            <select wire:model.live="fabricanteId"
                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm">
                <option value="">Todos os fabricantes</option>
                @foreach ($this->fabricantes as $fab)
                    <option value="{{ $fab['id'] }}">{{ $fab['name'] }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-1">Marca</label>
            <select wire:model.live="marcaId"
                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm"
                @if(!$fabricanteId) disabled @endif>
                <option value="">{{ $fabricanteId ? 'Todas as marcas' : 'Selecione um fabricante' }}</option>
                @foreach ($this->marcas as $marca)
                    <option value="{{ $marca['id'] }}">{{ $marca['name'] }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-600 dark:text-gray-300 mb-1">Buscar produto</label>
            <input wire:model.live.debounce.500ms="search" type="text" placeholder="Nome do produto..."
                class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-sm" />
        </div>
    </div>

    {{-- Tabela --}}
    <x-table :$headers :$rows :$sort loading paginate :quantity="[15,30,50]" />
</div>
