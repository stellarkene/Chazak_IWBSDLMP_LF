@if (session('success'))
    <div x-data="{ show: true }" x-init="setTimeout(() => show = false, 4000)" x-show="show" x-transition
         class="flex items-start justify-between gap-3 p-3 rounded-lg bg-green-50 border border-green-200 text-green-800 text-sm">
        <span>✅ {{ session('success') }}</span>
        <button type="button" @click="show = false" class="text-green-700 hover:text-green-900">✕</button>
    </div>
@endif

@if ($errors->any())
    <div class="p-3 rounded-lg bg-red-50 border border-red-200 text-red-800 text-sm">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif