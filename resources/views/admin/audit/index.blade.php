<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Audit log</h2>
    </x-slot>

    @php
        $colors = [
            'created' => 'bg-green-100 text-green-700',
            'updated' => 'bg-blue-100 text-blue-700',
            'deleted' => 'bg-red-100 text-red-700',
            'login' => 'bg-gray-100 text-gray-700',
            'logout' => 'bg-gray-100 text-gray-700',
            'login_failed' => 'bg-orange-100 text-orange-700',
            'scanned' => 'bg-teal-100 text-teal-700',
            'signed' => 'bg-emerald-100 text-emerald-700',
            'roles_changed' => 'bg-purple-100 text-purple-700',
            'permissions_changed' => 'bg-purple-100 text-purple-700',
            'exported' => 'bg-yellow-100 text-yellow-800',
        ];
    @endphp

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

        <form method="GET" class="bg-white p-4 rounded shadow grid grid-cols-1 md:grid-cols-4 lg:grid-cols-7 gap-3 items-end">
            <input name="q" value="{{ request('q') }}" placeholder="Search label or details"
                   class="border-gray-300 rounded text-sm lg:col-span-2">

            <select name="action" class="border-gray-300 rounded text-sm">
                <option value="">All actions</option>
                @foreach ($actions as $a)
                    <option value="{{ $a }}" @selected(request('action') === $a)>{{ str_replace('_', ' ', $a) }}</option>
                @endforeach
            </select>

            <select name="subject_type" class="border-gray-300 rounded text-sm">
                <option value="">All records</option>
                @foreach ($types as $t)
                    <option value="{{ $t }}" @selected(request('subject_type') === $t)>{{ $t }}</option>
                @endforeach
            </select>

            <select name="user_id" class="border-gray-300 rounded text-sm">
                <option value="">All users</option>
                @foreach ($users as $u)
                    <option value="{{ $u->id }}" @selected((string) request('user_id') === (string) $u->id)>{{ $u->name }}</option>
                @endforeach
            </select>

            <input type="date" name="from" value="{{ request('from') }}" class="border-gray-300 rounded text-sm">
            <input type="date" name="to" value="{{ request('to') }}" class="border-gray-300 rounded text-sm">

            <div class="flex gap-2 md:col-span-4 lg:col-span-7">
                <button class="bg-gray-800 hover:bg-gray-700 text-white rounded px-4 py-2 text-sm">Filter</button>
                <a href="{{ route('admin.audit.index') }}" class="px-4 py-2 text-sm text-gray-600">Reset</a>
            </div>
        </form>

        <div class="bg-white rounded shadow overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-600">
                    <tr>
                        <th class="p-3">When</th>
                        <th class="p-3">User</th>
                        <th class="p-3">Action</th>
                        <th class="p-3">Record</th>
                        <th class="p-3">Details</th>
                        <th class="p-3">From</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse ($logs as $log)
                        <tr class="align-top hover:bg-gray-50">
                            <td class="p-3 whitespace-nowrap">{{ $log->created_at->format('M d, Y h:i:s A') }}</td>
                            <td class="p-3">{{ $log->user_name ?? 'System' }}</td>
                            <td class="p-3">
                                <span class="px-2 py-1 rounded text-xs whitespace-nowrap {{ $colors[$log->action] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ str_replace('_', ' ', $log->action) }}
                                </span>
                            </td>
                            <td class="p-3">
                                @if ($log->subject_type)
                                    <span class="text-gray-500">{{ $log->subject_type }}</span><br>
                                    {{ $log->subject_label }}
                                @else
                                    —
                                @endif
                            </td>
                            <td class="p-3">
                                @if ($log->description)
                                    <div>{{ $log->description }}</div>
                                @endif

                                @if ($log->old_values || $log->new_values)
                                    <div x-data="{ open: false }">
                                        <button type="button" @click="open = !open" class="text-indigo-600 text-xs hover:underline"
                                                x-text="open ? 'Hide changes' : 'View changes'"></button>
                                        <div x-show="open" style="display: none" class="mt-2 space-y-1 text-xs">
                                            @foreach ($log->changes() as $c)
                                                <div>
                                                    <span class="font-mono text-gray-500">{{ $c['field'] }}</span>:
                                                    @if ($c['old'] !== null)
                                                        <span class="text-red-600 line-through">{{ $c['old'] }}</span>
                                                    @endif
                                                    @if ($c['new'] !== null)
                                                        <span class="text-green-700">{{ $c['new'] }}</span>
                                                    @endif
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </td>
                            <td class="p-3 whitespace-nowrap text-gray-500">
                                {{ $log->source }}<br>{{ $log->ip_address }}
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-6 text-center text-gray-500">No entries match.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $logs->links() }}
    </div>
</x-app-layout>