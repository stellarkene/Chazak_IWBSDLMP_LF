<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100 text-gray-900">
@php
    // To add a menu item later, add a row here
    $links = [
        ['label' => 'Dashboard', 'icon' => '🏠', 'route' => 'dashboard', 'match' => 'dashboard', 'can' => 'dashboard.view'],
        ['label' => 'Orders',     'icon' => '📦', 'route' => 'manager.orders.index',     'match' => 'manager.orders.*',     'can' => 'orders.view'],
        ['label' => 'Deliveries', 'icon' => '🚚', 'route' => 'manager.deliveries.index', 'match' => 'manager.deliveries.*', 'can' => 'deliveries.view'],
        ['label' => 'Accounts',   'icon' => '👥', 'route' => 'admin.users.index',        'match' => 'admin.users.*',        'can' => 'users.manage'],
        ['label' => 'Roles',      'icon' => '🛡️', 'route' => 'admin.roles.index',        'match' => 'admin.roles.*',        'can' => 'roles.manage'],
        ['label' => 'Reports',   'icon' => '📊', 'route' => 'manager.reports.index', 'match' => 'manager.reports.*', 'can' => 'reports.view'],
        ['label' => 'Audit log', 'icon' => '🧾', 'route' => 'admin.audit.index',     'match' => 'admin.audit.*',     'can' => 'audit.view'],
    ];
    $user = auth()->user();
@endphp

<div x-data="{ open: false }" class="min-h-screen flex">

    {{-- Mobile overlay --}}
    <div x-show="open" x-transition.opacity @click="open = false" style="display: none"
         class="fixed inset-0 bg-black/50 z-30 lg:hidden"></div>

    {{-- Sidebar --}}
    <aside :class="open ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-40 w-64 bg-gray-900 text-gray-200 flex flex-col
                  transform transition-transform duration-200
                  lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen lg:shrink-0">

        <div class="h-16 flex items-center gap-2 px-5 border-b border-gray-800">
            <span class="text-xl">📍</span>
            <span class="font-bold text-white tracking-tight">{{ config('app.name') }}</span>
        </div>

        <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto">
            @foreach ($links as $l)
                @can($l['can'])
                    <a href="{{ route($l['route']) }}"
                       class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm font-medium transition
                              {{ request()->routeIs($l['match'])
                                  ? 'bg-indigo-600 text-white'
                                  : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}">
                        <span>{{ $l['icon'] }}</span>
                        {{ $l['label'] }}
                    </a>
                @endcan
            @endforeach
        </nav>

        <div class="border-t border-gray-800 p-4">
            <div class="text-sm font-medium text-white truncate">{{ $user->name }}</div>
            <div class="text-xs text-gray-400 truncate">
                {{ $user->getRoleNames()->map(fn ($r) => ucfirst($r))->implode(', ') ?: 'No role' }}
            </div>

            <div class="mt-3 flex items-center gap-4 text-sm">
                @if (Route::has('profile.edit'))
                    <a href="{{ route('profile.edit') }}" class="text-gray-300 hover:text-white">Profile</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-gray-300 hover:text-white">Log out</button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Main --}}
    <div class="flex-1 min-w-0 flex flex-col">
        <header class="h-16 bg-white border-b flex items-center gap-3 px-4 sm:px-6">
            <button @click="open = true" aria-label="Open menu"
                    class="lg:hidden p-2 -ml-2 rounded-lg text-gray-600 hover:bg-gray-100">☰</button>

            <div class="flex-1 min-w-0">{{ $header ?? '' }}</div>
        </header>

        <main class="flex-1">
            {{ $slot }}
        </main>
    </div>
</div>
</body>
</html>