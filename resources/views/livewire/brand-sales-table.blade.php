<div>
    {{-- Loading Skeleton --}}
    <div wire:loading.delay class="animate-pulse space-y-3">
        @for ($i = 0; $i < 8; $i++)
            <div class="h-8 bg-gray-200 dark:bg-gray-600 rounded"></div>
        @endfor
    </div>

    <div wire:loading.delay.remove>
        <div class="overflow-x-auto rounded-xl border border-gray-200 dark:border-gray-600">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                <thead class="bg-gray-50 dark:bg-gray-700">
                    <tr>
                        <th
                            class="px-4 py-3 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                            Marca
                        </th>
                        @foreach ($months as $month)
                            @php
                                $parts = explode('-', $month);
                                $monthNames = ['01' => 'Jan', '02' => 'Fev', '03' => 'Mar', '04' => 'Abr', '05' => 'Mai', '06' => 'Jun', '07' => 'Jul', '08' => 'Ago', '09' => 'Set', '10' => 'Out', '11' => 'Nov', '12' => 'Dez'];
                                $label = ($monthNames[$parts[1]] ?? $parts[1]) . '/' . $parts[0];
                            @endphp
                            <th
                                class="px-4 py-3 text-right text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">
                                {{ $label }}
                            </th>
                        @endforeach
                        <th
                            class="px-4 py-3 text-right text-xs font-semibold text-indigo-600 dark:text-indigo-400 uppercase tracking-wider">
                            Total
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-100 dark:divide-gray-700">
                    @forelse ($rows as $row)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="px-4 py-2.5 text-sm font-medium text-gray-900 dark:text-gray-100 whitespace-nowrap">
                                {{ $row->marca_name }}
                            </td>
                            @foreach ($months as $month)
                                <td class="px-4 py-2.5 text-sm text-right text-gray-600 dark:text-gray-300 whitespace-nowrap">
                                    {{ $row->{"formatted_{$month}"} }}
                                </td>
                            @endforeach
                            <td
                                class="px-4 py-2.5 text-sm text-right font-bold text-indigo-600 dark:text-indigo-400 whitespace-nowrap">
                                {{ $row->grand_total_formatted }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ count($months) + 2 }}"
                                class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                                Nenhum dado encontrado. Execute o comando <code
                                    class="bg-gray-100 dark:bg-gray-700 px-1 rounded">php artisan app:generate-brand-monthly-summary</code>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Paginação --}}
        <div class="mt-4">
            {{ $rows->links() }}
        </div>
    </div>
</div>
