@php
    $isSelf  = $isSelf ?? false;
    $isSuper = $isSuper ?? false;
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
        <label class="block text-sm text-gray-700">Name</label>
        <input name="name" value="{{ old('name', $user->name ?? '') }}"
               class="border-gray-300 rounded w-full" required>
    </div>
    <div>
        <label class="block text-sm text-gray-700">Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}"
               class="border-gray-300 rounded w-full" required>
    </div>
    <div>
        <label class="block text-sm text-gray-700">
            {{ isset($user) ? 'New password (leave blank to keep)' : 'Password' }}
        </label>
        <input type="password" name="password" class="border-gray-300 rounded w-full"
               {{ isset($user) ? '' : 'required' }}>
    </div>
</div>

@if ($isSuper)
    <p class="text-sm text-gray-500">🔒 Super admin: full access. Roles and permissions can't be changed.</p>
@else
    @if ($isSelf)
        <p class="text-sm text-gray-500">You can't change your own roles or permissions.</p>
    @endif

    <div>
        <h3 class="text-sm font-semibold text-gray-700 mb-2">Roles</h3>
        <div class="flex flex-wrap gap-x-6 gap-y-2">
            @foreach ($roles as $role)
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="roles[]" value="{{ $role }}" class="rounded border-gray-300"
                           @checked(in_array($role, old('roles', $userRoles ?? [])))
                           @disabled($isSelf)>
                    {{ ucfirst($role) }}
                </label>
            @endforeach
        </div>
    </div>

    <div>
        <h3 class="text-sm font-semibold text-gray-700 mb-1">Extra permissions for this account only</h3>
        <p class="text-xs text-gray-500 mb-2">
            Added on top of the roles above. Other accounts with the same role are not affected.
        </p>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @include('admin._permissions', [
                'groups'   => $groups,
                'checked'  => $checked ?? [],
                'disabled' => $isSelf,
            ])
        </div>
    </div>
@endif