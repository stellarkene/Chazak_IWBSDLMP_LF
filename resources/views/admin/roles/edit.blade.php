<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit role: {{ $role->name }}</h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">
        <x-flash />

        <form method="POST" action="{{ route('admin.roles.update', $role) }}"
              class="bg-white p-6 rounded shadow space-y-6">
            @csrf
            @method('PUT')
            @include('admin.roles._form')
            <div class="flex gap-3">
                <button class="bg-gray-800 hover:bg-gray-700 text-white rounded px-4 py-2">Save</button>
                <a href="{{ route('admin.roles.index') }}" class="px-4 py-2 text-gray-600">Cancel</a>
            </div>
        </form>
    </div>
</x-app-layout>