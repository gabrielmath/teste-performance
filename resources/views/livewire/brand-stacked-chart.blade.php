<div>
    {{-- Loading Skeleton --}}
    <div wire:loading.delay class="animate-pulse">
        <div class="h-72 bg-gray-200 dark:bg-gray-600 rounded-xl"></div>
    </div>

    <div wire:loading.delay.remove>
        <div x-data="{
                chart: null,
                rendered: false,
                init() {
                    // Usa IntersectionObserver para detectar quando o canvas fica visível (ex: troca de aba)
                    const observer = new IntersectionObserver((entries) => {
                        entries.forEach(entry => {
                            if (entry.isIntersecting && !this.rendered) {
                                this.renderChart();
                                this.rendered = true;
                                observer.disconnect();
                            }
                        });
                    }, { threshold: 0.1 });
                    observer.observe(this.$refs.stackedCanvas);
                },
                renderChart() {
                    const canvas = this.$refs.stackedCanvas;
                    const ctx = canvas.getContext('2d');
                    const chartData = @js($chartDataJson);

                    if (this.chart) {
                        this.chart.destroy();
                    }

                    if (!chartData.months || chartData.months.length === 0) {
                        return;
                    }

                    this.chart = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: chartData.months,
                            datasets: chartData.datasets.map(ds => ({
                                ...ds,
                                borderWidth: 1,
                                borderColor: '#fff',
                            })),
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            indexAxis: 'x',
                            plugins: {
                                legend: {
                                    position: 'bottom',
                                    labels: {
                                        padding: 12,
                                        usePointStyle: true,
                                        pointStyle: 'rectRounded',
                                        font: { size: 11 }
                                    }
                                },
                                tooltip: {
                                    backgroundColor: 'rgba(0,0,0,0.8)',
                                    padding: 12,
                                    cornerRadius: 8,
                                    callbacks: {
                                        label: function(tooltipItem) {
                                            return tooltipItem.dataset.label + ': ' + tooltipItem.raw.toFixed(1) + '%';
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: {
                                    stacked: true,
                                    grid: { display: false },
                                    ticks: { font: { size: 12, weight: 'bold' } }
                                },
                                y: {
                                    stacked: true,
                                    min: 0,
                                    max: 100,
                                    ticks: {
                                        callback: function(value) { return value + '%'; },
                                        font: { size: 11 }
                                    },
                                    grid: { color: 'rgba(0,0,0,0.06)' }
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
            <div class="h-72">
                <canvas x-ref="stackedCanvas"></canvas>
            </div>
        </div>
    </div>
</div>
