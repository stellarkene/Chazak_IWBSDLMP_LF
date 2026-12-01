<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit order {{ $order->tracking_no }}</h2>
    </x-slot>

    <div class="py-8 max-w-3xl mx-auto sm:px-6 lg:px-8 space-y-4">
        <x-flash />

        <form method="POST" action="{{ route('manager.orders.update', $order) }}"
              class="bg-white p-6 rounded shadow space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm text-gray-700">Product name</label>
                    <input name="product_name" value="{{ old('product_name', $order->product_name) }}"
                           class="border-gray-300 rounded w-full" required>
                </div>
                <div>
                    <label class="block text-sm text-gray-700">Product code</label>
                    <input name="product_code" value="{{ old('product_code', $order->product_code) }}"
                           class="border-gray-300 rounded w-full" required>
                </div>
                <div>
                    <label class="block text-sm text-gray-700">Receiver name</label>
                    <input name="receiver_name" value="{{ old('receiver_name', $order->receiver_name) }}"
                           class="border-gray-300 rounded w-full" required>
                </div>
                <div>
                    <label class="block text-sm text-gray-700">City</label>
                    <input name="receiver_city" value="{{ old('receiver_city', $order->receiver_city) }}"
                           class="border-gray-300 rounded w-full" required>
                </div>
                <div>
                    <label class="block text-sm text-gray-700">Municipality</label>
                    <input name="receiver_municipality"
                           value="{{ old('receiver_municipality', $order->receiver_municipality) }}"
                           class="border-gray-300 rounded w-full" required>
                </div>
            </div>

            <p class="text-sm text-gray-500">
                Changing the product or area changes the QR content, so reprint the QR afterwards.
            </p>

            <div class="flex gap-3">
                <button class="bg-indigo-600 hover:bg-indigo-700 text-white rounded px-4 py-2">Save</button>
                <a href="{{ route('manager.orders.index') }}" class="px-4 py-2 text-gray-600">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>