<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Roles</h2>
            <a href="{{ route('admin.roles.create') }}"
               class="bg-gray-800 hover:bg-gray-700 text-white rounded px-4 py-2 text-sm">New role</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
        <x-flash />

        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-600">
                    <tr>
                        <th class="p-3">Role</th>
                        <th class="p-3">Accounts</th>
                        <th class="p-3">Permissions</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @foreach ($roles as $role)
                        <tr>
                            <td class="p-3 font-medium">{{ ucfirst(str_replace('-', ' ', $role->name)) }}</td>
                            <td class="p-3">{{ $role->users_count }}</td>
                            <td class="p-3">
                                {{ in_array($role->name, ['admin', 'super-admin']) ? 'All' : $role->permissions_count }}
                            </td>
                            <td class="p-3 whitespace-nowrap">
                                @if (in_array($role->name, ['admin', 'super-admin']))
                                    <span class="text-xs text-gray-400">🔒 Locked</span>
                                @else
                                    <a href="{{ route('admin.roles.edit', $role) }}" class="text-indigo-600 hover:underline">Edit</a>
                                @endif

                                @unless (in_array($role->name, $protected))
                                    <form method="POST" action="{{ route('admin.roles.destroy', $role) }}"
                                          class="inline" onsubmit="return confirm('Delete this role?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:underline ml-2">Delete</button>
                                    </form>
                                @endunless
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>