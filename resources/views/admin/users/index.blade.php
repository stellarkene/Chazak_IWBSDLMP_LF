<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Accounts</h2>
            <a href="{{ route('admin.users.create') }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white rounded px-4 py-2 text-sm">New account</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
        <x-flash />

        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-600">
                    <tr>
                        <th class="p-3">Name</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">Role</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($users as $user)
                        <tr>
                            <td class="p-3">{{ $user->name }}</td>
                            <td class="p-3">{{ $user->email }}</td>
                            <td class="p-3">
                            <div class="flex flex-wrap gap-1">
                                @forelse ($user->roles as $role)
                                    <span class="px-2 py-1 rounded text-xs bg-gray-100 text-gray-700">{{ ucfirst($role->name) }}</span>
                                @empty
                                    <span class="text-gray-400">—</span>
                                @endforelse

                                @if ($user->permissions->isNotEmpty())
                                    <span class="px-2 py-1 rounded text-xs bg-indigo-100 text-indigo-700"
                                        title="{{ $user->permissions->pluck('name')->implode(', ') }}">
                                        +{{ $user->permissions->count() }} extra
                                    </span>
                                @endif
                            </div>
                        </td>
                            <td class="p-3 whitespace-nowrap">
                                @php $isSuper = $user->hasRole('super-admin'); @endphp

                                @if (! $isSuper || auth()->user()->hasRole('super-admin'))
                                    <a href="{{ route('admin.users.edit', $user) }}" class="text-indigo-600 hover:underline">Edit</a>
                                @endif

                                @if ($isSuper)
                                    <span class="text-xs text-gray-400 ml-2">🔒 Protected</span>
                                @elseif ($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                        class="inline" onsubmit="return confirm('Delete this account?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:underline ml-2">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{ $users->links() }}
    </div>
</x-app-layout>