<div>
  <div class="mb-4">
    <div class="flex items-center gap-2">
      <span class="text-sm font-medium text-gray-600 dark:text-gray-300">Período:</span>
      <button wire:click="$set('period', '7d')"
        class="px-3 py-1.5 text-sm rounded-lg transition-all duration-200 {{ $period === '7d' ? 'bg-indigo-600 text-white shadow-md' : 'bg-gray-100 dark:bg-gray-600 text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-500' }}">
        7 dias
      </button>
      <button wire:click="$set('period', '1m')"
        class="px-3 py-1.5 text-sm rounded-lg transition-all duration-200 {{ $period === '1m' ? 'bg-indigo-600 text-white shadow-md' : 'bg-gray-100 dark:bg-gray-600 text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-500' }}">
        Último mês
      </button>
      <button wire:click="$set('period', '3m')"
        class="px-3 py-1.5 text-sm rounded-lg transition-all duration-200 {{ $period === '3m' ? 'bg-indigo-600 text-white shadow-md' : 'bg-gray-100 dark:bg-gray-600 text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-500' }}">
        Últimos 3 meses
      </button>
    </div>
  </div>

  {{-- Loading Skeleton --}}
  <div wire:loading.delay class="animate-pulse">
    <div class="h-64 bg-gray-200 dark:bg-gray-600 rounded-xl"></div>
  </div>

  {{-- wire:key força o Alpine a destruir e recriar quando $period muda --}}
  <div wire:loading.delay.remove wire:key="sales-chart-{{ $period }}">
    <div x-data="{
              chart: null,
              init() {
                  this.renderChart();
              },
              renderChart() {
                  const ctx = this.$refs.salesCanvas.getContext('2d');
                  const chartData = @js($chartDataJson);

                  if (this.chart) {
                      this.chart.destroy();
                  }

                  this.chart = new Chart(ctx, {
                      type: 'line',
                      data: {
                          labels: chartData.labels,
                          datasets: [{
                              label: 'Pedidos',
                              data: chartData.data,
                              borderColor: '#6366f1',
                              backgroundColor: 'rgba(99, 102, 241, 0.1)',
                              borderWidth: 2,
                              fill: true,
                              tension: 0.4,
                              pointBackgroundColor: '#6366f1',
                              pointBorderColor: '#fff',
                              pointBorderWidth: 2,
                              pointRadius: 3,
                              pointHoverRadius: 6,
                          }]
                      },
                      options: {
                          responsive: true,
                          maintainAspectRatio: false,
                          plugins: {
                              legend: { display: false },
                              tooltip: {
                                  backgroundColor: 'rgba(0,0,0,0.8)',
                                  padding: 12,
                                  titleFont: { size: 13 },
                                  bodyFont: { size: 12 },
                                  cornerRadius: 8,
                              }
                          },
                          scales: {
                              x: {
                                  grid: { display: false },
                                  ticks: { maxTicksLimit: 15, font: { size: 11 } }
                              },
                              y: {
                                  beginAtZero: true,
                                  grid: { color: 'rgba(0,0,0,0.06)' },
                                  ticks: { font: { size: 11 } }
                              }
                          }
                      }
                  });
              },
              destroy() {
                  if (this.chart) {
                      this.chart.destroy();
                      this.chart = null;
                  }
              }
          }">
      <div class="h-64">
        <canvas x-ref="salesCanvas"></canvas>
      </div>
    </div>
  </div>
</div>
