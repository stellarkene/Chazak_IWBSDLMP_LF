<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reports</h2>
    </x-slot>

    @php
        $fmt = fn ($m) => $m === null ? '—' : intdiv((int) $m, 60) . 'h ' . ((int) $m % 60) . 'm';
        $rate = $total ? round($delivered / $total * 100) : 0;
        $q = ['from' => $from->toDateString(), 'to' => $to->toDateString()];
    @endphp

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <x-flash />

        {{-- Filters --}}
        <div class="bg-white p-4 rounded shadow flex flex-wrap items-end gap-3">
            <form method="GET" class="flex flex-wrap items-end gap-3">
                <div>
                    <label class="block text-xs text-gray-500">From</label>
                    <input type="date" name="from" value="{{ $from->toDateString() }}" class="border-gray-300 rounded text-sm">
                </div>
                <div>
                    <label class="block text-xs text-gray-500">To</label>
                    <input type="date" name="to" value="{{ $to->toDateString() }}" class="border-gray-300 rounded text-sm">
                </div>
                <button class="bg-gray-800 hover:bg-gray-700 text-white rounded px-4 py-2 text-sm">Apply</button>
            </form>

            <div class="flex gap-3 text-sm text-indigo-600">
                <a class="hover:underline" href="{{ route('manager.reports.index', ['from' => now()->toDateString(), 'to' => now()->toDateString()]) }}">Today</a>
                <a class="hover:underline" href="{{ route('manager.reports.index', ['from' => now()->subDays(6)->toDateString(), 'to' => now()->toDateString()]) }}">7 days</a>
                <a class="hover:underline" href="{{ route('manager.reports.index', ['from' => now()->subDays(29)->toDateString(), 'to' => now()->toDateString()]) }}">30 days</a>
                <a class="hover:underline" href="{{ route('manager.reports.index', ['from' => now()->startOfMonth()->toDateString(), 'to' => now()->toDateString()]) }}">This month</a>
            </div>

            <div class="ml-auto flex gap-2 text-sm">
                <a href="{{ route('manager.reports.export', ['type' => 'orders'] + $q) }}"
                   class="border border-gray-300 rounded px-3 py-2 hover:bg-gray-50">⬇ Orders CSV</a>
                <a href="{{ route('manager.reports.export', ['type' => 'deliveries'] + $q) }}"
                   class="border border-gray-300 rounded px-3 py-2 hover:bg-gray-50">⬇ Deliveries CSV</a>
            </div>
        </div>

        {{-- KPI cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-white p-4 rounded shadow">
                <div class="text-xs text-gray-500">Orders</div>
                <div class="text-2xl font-bold">{{ $total }}</div>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <div class="text-xs text-gray-500">Delivered</div>
                <div class="text-2xl font-bold text-green-600">{{ $delivered }}
                    <span class="text-sm font-medium text-gray-500">({{ $rate }}%)</span>
                </div>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <div class="text-xs text-gray-500">In progress</div>
                <div class="text-2xl font-bold text-yellow-600">{{ $inProgress }}</div>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <div class="text-xs text-gray-500">Avg. order to delivery</div>
                <div class="text-2xl font-bold">{{ $fmt($avgLead) }}</div>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <div class="text-xs text-gray-500">Open more than 3 days</div>
                <div class="text-2xl font-bold {{ $overdue ? 'text-red-600' : '' }}">{{ $overdue }}</div>
            </div>
        </div>

        {{-- Charts --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <div class="bg-white p-4 rounded shadow lg:col-span-2">
                <h3 class="font-semibold text-gray-700 mb-2">Orders per day</h3>
                <div id="chart-days"></div>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <h3 class="font-semibold text-gray-700 mb-2">Orders by status</h3>
                @if ($total)
                    <div id="chart-status"></div>
                @else
                    <p class="text-sm text-gray-500 py-12 text-center">No orders in this range.</p>
                @endif
            </div>
        </div>

        {{-- Tables --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div class="bg-white rounded shadow overflow-x-auto">
                <h3 class="font-semibold text-gray-700 p-4 pb-2">Top areas</h3>
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr><th class="p-3">Municipality</th><th class="p-3">City</th><th class="p-3">Orders</th></tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($areas as $a)
                            <tr>
                                <td class="p-3">{{ $a->receiver_municipality }}</td>
                                <td class="p-3">{{ $a->receiver_city }}</td>
                                <td class="p-3 w-40">
                                    <div class="flex items-center gap-2">
                                        <div class="h-2 bg-indigo-500 rounded"
                                             style="width: {{ round($a->c / $areas->first()->c * 100) }}%"></div>
                                        <span>{{ $a->c }}</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="p-6 text-center text-gray-500">No data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-white rounded shadow overflow-x-auto">
                <h3 class="font-semibold text-gray-700 p-4 pb-2">Rider performance</h3>
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="p-3">Rider</th><th class="p-3">Scanned</th>
                            <th class="p-3">Signed</th><th class="p-3">Avg. scan to signature</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @forelse ($riders as $r)
                            <tr>
                                <td class="p-3">{{ $r->name }}</td>
                                <td class="p-3">{{ $r->scanned }}</td>
                                <td class="p-3">{{ (int) $r->signed }}</td>
                                <td class="p-3">{{ $fmt($r->avg_minutes) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="p-6 text-center text-gray-500">No deliveries in this range.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.54.1"></script>
    <script>
        new ApexCharts(document.querySelector('#chart-days'), {
            chart: { type: 'area', height: 280, toolbar: { show: false } },
            series: [{ name: 'Orders', data: @json($days->values()) }],
            xaxis: { categories: @json($days->keys()), tickAmount: 10, labels: { rotate: -45 } },
            yaxis: { min: 0, forceNiceScale: true, decimalsInFloat: 0 },
            stroke: { curve: 'smooth', width: 2 },
            dataLabels: { enabled: false },
            colors: ['#4f46e5'],
        }).render();

        @if ($total)
        new ApexCharts(document.querySelector('#chart-status'), {
            chart: { type: 'donut', height: 280 },
            series: @json(array_values($statusCounts)),
            labels: @json($statusLabels),
            colors: ['#9ca3af', '#3b82f6', '#eab308', '#22c55e'],
            legend: { position: 'bottom' },
        }).render();
        @endif
    </script>
</x-app-layout>