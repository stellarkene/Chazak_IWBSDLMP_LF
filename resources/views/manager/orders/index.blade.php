<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Orders</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

        <x-flash />

        @can('orders.create')
            <form method="POST" action="{{ route('manager.orders.store') }}"
                  class="bg-white p-6 rounded shadow grid grid-cols-1 md:grid-cols-3 gap-4">
                @csrf
                <input name="product_name" value="{{ old('product_name') }}" placeholder="Product name"
                       class="border-gray-300 rounded" required>
                <input name="product_code" value="{{ old('product_code') }}" placeholder="Product code"
                       class="border-gray-300 rounded" required>
                <input name="receiver_name" value="{{ old('receiver_name') }}" placeholder="Receiver name"
                       class="border-gray-300 rounded" required>
                <input name="receiver_city" value="{{ old('receiver_city') }}" placeholder="City"
                       class="border-gray-300 rounded" required>
                <input name="receiver_municipality" value="{{ old('receiver_municipality') }}"
                       placeholder="Municipality" class="border-gray-300 rounded" required>
                <button class="bg-indigo-600 hover:bg-indigo-700 text-white rounded px-4 py-2">
                    Create order
                </button>
            </form>
        @endcan

        @php
            $colors = [
                'pending'    => 'bg-gray-100 text-gray-700',
                'assigned'   => 'bg-blue-100 text-blue-700',
                'in_transit' => 'bg-yellow-100 text-yellow-800',
                'delivered'  => 'bg-green-100 text-green-700',
            ];
        @endphp

        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-600">
                    <tr>
                        <th class="p-3">Tracking no.</th>
                        <th class="p-3">Product</th>
                        <th class="p-3">Receiver</th>
                        <th class="p-3">Area</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Rider</th>
                        <th class="p-3">QR</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="p-3 font-mono">{{ $order->tracking_no }}</td>
                            <td class="p-3">
                                {{ $order->product_name }}<br>
                                <span class="text-gray-500">{{ $order->product_code }}</span>
                            </td>
                            <td class="p-3">{{ $order->receiver_name }}</td>
                            <td class="p-3">{{ $order->receiver_municipality }}, {{ $order->receiver_city }}</td>
                            <td class="p-3">
                                <span class="px-2 py-1 rounded text-xs {{ $colors[$order->status] }}">
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </span>
                            </td>
                            <td class="p-3">
                                @can('orders.assign')
                                    @if ($order->status !== 'delivered')
                                        <form method="POST" action="{{ route('manager.orders.assign', $order) }}"
                                              class="flex gap-1">
                                            @csrf
                                            @method('PATCH')
                                            <select name="rider_id" class="border-gray-300 rounded text-sm" required>
                                                <option value="">Select rider</option>
                                                @foreach ($riders as $rider)
                                                    <option value="{{ $rider->id }}"
                                                        @selected($order->rider_id === $rider->id)>
                                                        {{ $rider->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button class="bg-gray-800 text-white rounded px-3 text-sm">Assign</button>
                                        </form>
                                    @else
                                        {{ $order->rider?->name }}
                                    @endif
                                @else
                                    {{ $order->rider?->name ?? '—' }}
                                @endcan
                            </td>
                            <td class="p-3">
                                @can('orders.qr')
                                    <a href="{{ route('manager.orders.qr', $order) }}" target="_blank">
                                        <img src="{{ route('manager.orders.qr', $order) }}" alt="QR"
                                             class="w-16 h-16 border">
                                    </a>
                                @endcan
                            </td>

                            <td class="p-3 whitespace-nowrap">
                                @can('orders.update')
                                    @if ($order->status !== 'delivered')
                                        <a href="{{ route('manager.orders.edit', $order) }}" class="text-indigo-600 hover:underline">Edit</a>
                                    @endif
                                @endcan

                                @can('orders.delete')
                                    @if (in_array($order->status, ['pending', 'assigned']))
                                        <form method="POST" action="{{ route('manager.orders.destroy', $order) }}" class="inline"
                                            onsubmit="return confirm('Delete this order?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="text-red-600 hover:underline ml-2">Delete</button>
                                        </form>
                                    @endif
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="p-6 text-center text-gray-500">No orders yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $orders->links() }}
    </div>
</x-app-layout>