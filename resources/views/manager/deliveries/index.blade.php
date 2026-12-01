<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Deliveries</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-600">
                    <tr>
                        <th class="p-3">Tracking no.</th>
                        <th class="p-3">Product</th>
                        <th class="p-3">Area</th>
                        <th class="p-3">Rider</th>
                        <th class="p-3">Scanned at</th>
                        <th class="p-3">Signed at</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Signature</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($deliveries as $d)
                        <tr>
                            <td class="p-3 font-mono">{{ $d->order->tracking_no }}</td>
                            <td class="p-3">
                                {{ $d->order->product_name }}<br>
                                <span class="text-gray-500">{{ $d->order->product_code }}</span>
                            </td>
                            <td class="p-3">
                                {{ $d->scanned_payload['municipality'] ?? '' }}, {{ $d->scanned_payload['city'] ?? '' }}
                            </td>
                            <td class="p-3">{{ $d->rider->name }}</td>
                            <td class="p-3">{{ $d->scanned_at->format('M d, Y h:i A') }}</td>
                            <td class="p-3">{{ $d->signed_at?->format('M d, Y h:i A') ?? '—' }}</td>
                            <td class="p-3">
                                <span class="px-2 py-1 rounded text-xs
                                    {{ $d->status === 'signed' ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ ucfirst($d->status) }}
                                </span>
                            </td>
                            <td class="p-3">
                                @if ($d->signature_path)
                                    <a href="{{ route('manager.deliveries.signature', $d) }}" target="_blank">
                                        <img src="{{ route('manager.deliveries.signature', $d) }}" alt="Signature"
                                             class="h-12 border bg-white">
                                    </a>
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="p-6 text-center text-gray-500">No deliveries yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $deliveries->links() }}
    </div>
</x-app-layout>