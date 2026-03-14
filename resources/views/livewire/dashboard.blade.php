<div class="space-y-6">
  <div class="flex items-center justify-between">
    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
      📊 Dashboard de BI
    </h1>
  </div>

  <x-tab selected="Inventário e Pedidos" scroll-on-mobile>
    {{-- Aba 1: Visão de Inventário e Pedidos --}}
    <x-tab.items tab="Inventário e Pedidos">
      <div class="space-y-8 py-4">
        {{-- Gráfico de Vendas --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
          <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
            📈 Pedidos ao Longo do Tempo
          </h2>
          <livewire:sales-chart lazy />
        </div>

        {{-- Tabela de Produtos --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
          <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
            📦 Produtos
          </h2>
          <livewire:products-table lazy />
        </div>
      </div>
    </x-tab.items>

    {{-- Aba 2: Performance de Marcas --}}
    <x-tab.items tab="Performance de Marcas">
      <div class="space-y-8 py-4">
        {{-- Tabela Pivot de Vendas por Marca --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
          <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
            💰 Vendas por Marca (Mensal)
          </h2>
          <livewire:brand-sales-table lazy />
        </div>

        {{-- Gráfico Empilhado 100% --}}
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 p-6">
          <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">
            📊 Participação de Vendas (Últimos 3 Meses)
          </h2>
          <livewire:brand-stacked-chart lazy />
        </div>
      </div>
    </x-tab.items>
  </x-tab>
</div>
