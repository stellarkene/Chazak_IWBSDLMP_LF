<div>
    <label class="block text-sm text-gray-700">Role name</label>
    <input name="name" value="{{ old('name', $role->name ?? '') }}"
           class="border-gray-300 rounded w-full md:w-1/2"
           @readonly(isset($role) && in_array($role->name, $protected)) required>
    @if (isset($role) && in_array($role->name, $protected))
        <p class="text-xs text-gray-500 mt-1">Built-in role: the name can't be changed.</p>
    @endif
</div>

<div>
    <h3 class="text-sm font-semibold text-gray-700 mb-2">Permissions</h3>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @include('admin._permissions', ['groups' => $groups, 'checked' => $checked ?? []])
    </div>
</div>