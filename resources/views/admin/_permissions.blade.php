@php
    $checked  = $checked ?? [];
    $disabled = $disabled ?? false;
@endphp

@foreach ($groups as $group => $names)
    <div>
        <h4 class="text-sm font-semibold text-gray-700 capitalize mb-1">{{ $group }}</h4>
        <div class="space-y-1">
            @foreach ($names as $perm)
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="permissions[]" value="{{ $perm }}"
                           class="rounded border-gray-300"
                           @checked(in_array($perm, old('permissions', $checked)))
                           @disabled($disabled)>
                    <span>{{ $perm }}</span>
                </label>
            @endforeach
        </div>
    </div>
@endforeach