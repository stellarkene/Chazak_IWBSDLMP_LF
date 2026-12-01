<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard</h2>
    </x-slot>

    @php
        $colors = [
            'pending'    => 'bg-gray-100 text-gray-700',
            'assigned'   => 'bg-blue-100 text-blue-700',
            'in_transit' => 'bg-yellow-100 text-yellow-800',
            'delivered'  => 'bg-green-100 text-green-700',
        ];
    @endphp

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <x-flash />

        <p class="text-gray-600">Hello, <span class="font-medium">{{ auth()->user()->name }}</span>.
            Here's how things look today.</p>

        {{-- Cards --}}
        <div class="grid grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-white p-4 rounded shadow">
                <div class="text-xs text-gray-500">Orders today</div>
                <div class="text-2xl font-bold">{{ $ordersToday }}</div>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <div class="text-xs text-gray-500">Waiting for a rider</div>
                <div class="text-2xl font-bold text-gray-700">{{ $waiting }}</div>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <div class="text-xs text-gray-500">On the road</div>
                <div class="text-2xl font-bold text-yellow-600">{{ $onTheRoad }}</div>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <div class="text-xs text-gray-500">Delivered today</div>
                <div class="text-2xl font-bold text-green-600">{{ $deliveredToday }}</div>
            </div>
            <div class="bg-white p-4 rounded shadow">
                <div class="text-xs text-gray-500">Open more than 3 days</div>
                <div class="text-2xl font-bold {{ $overdue ? 'text-red-600' : '' }}">{{ $overdue }}</div>
            </div>
        </div>

        {{-- Charts --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            <div class="bg-white p-4 rounded shadow lg:col-span-2">
                <h3 class="font-semibold text-gray-700 mb-2">Orders, last 7 days</h3>
                <div id="chart-week"></div>
            </div>

            <div class="bg-white p-4 rounded shadow">
                <h3 class="font-semibold text-gray-700 mb-2">Orders by status (30 days)</h3>
                @if ($statusTotal)
                    <div id="chart-status"></div>
                @else
                    <p class="text-sm text-gray-500 py-12 text-center">No orders yet.</p>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
            <div class="bg-white p-4 rounded shadow">
                <h3 class="font-semibold text-gray-700 mb-2">Top riders (30 days)</h3>
                @if ($topRiders->isNotEmpty())
                    <div id="chart-riders"></div>
                @else
                    <p class="text-sm text-gray-500 py-12 text-center">No completed deliveries yet.</p>
                @endif
            </div>

            @can('orders.view')
                <div class="bg-white rounded shadow overflow-x-auto">
                    <div class="flex justify-between items-center p-4 pb-2">
                        <h3 class="font-semibold text-gray-700">Latest orders</h3>
                        <a href="{{ route('manager.orders.index') }}" class="text-sm text-indigo-600 hover:underline">View all</a>
                    </div>
                    <table class="min-w-full text-sm">
                        <tbody class="divide-y">
                            @forelse ($recent as $o)
                                <tr>
                                    <td class="p-3 font-mono">{{ $o->tracking_no }}</td>
                                    <td class="p-3">{{ $o->product_name }}</td>
                                    <td class="p-3">{{ $o->receiver_municipality }}, {{ $o->receiver_city }}</td>
                                    <td class="p-3">
                                        <span class="px-2 py-1 rounded text-xs {{ $colors[$o->status] }}">
                                            {{ ucfirst(str_replace('_', ' ', $o->status)) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td class="p-6 text-center text-gray-500">No orders yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endcan
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.54.1"></script>
    <script>
        new ApexCharts(document.querySelector('#chart-week'), {
            chart: { type: 'bar', height: 260, toolbar: { show: false } },
            plotOptions: { bar: { borderRadius: 4, columnWidth: '50%' } },
            series: [{ name: 'Orders', data: @json($week->values()) }],
            xaxis: { categories: @json($week->keys()) },
            yaxis: { min: 0, forceNiceScale: true, decimalsInFloat: 0 },
            dataLabels: { enabled: false },
            colors: ['#4f46e5'],
        }).render();

        @if ($statusTotal)
        new ApexCharts(document.querySelector('#chart-status'), {
            chart: { type: 'donut', height: 260 },
            series: @json($statusCounts),
            labels: @json($statusLabels),
            colors: ['#9ca3af', '#3b82f6', '#eab308', '#22c55e'],
            legend: { position: 'bottom' },
        }).render();
        @endif

        @if ($topRiders->isNotEmpty())
        new ApexCharts(document.querySelector('#chart-riders'), {
            chart: { type: 'bar', height: 260, toolbar: { show: false } },
            plotOptions: { bar: { horizontal: true, borderRadius: 4 } },
            series: [{ name: 'Delivered', data: @json($topRiders->pluck('c')->values()) }],
            xaxis: { categories: @json($topRiders->pluck('name')->values()) },
            dataLabels: { enabled: false },
            colors: ['#22c55e'],
        }).render();
        @endif
    </script>
</x-app-layout>