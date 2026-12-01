<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Access denied · {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50 min-h-screen flex items-center justify-center p-6">
@php
    $generic = [
        '',
        'This action is unauthorized.',
        'User does not have the right permissions.',
        'User does not have the right roles.',
        'User does not have any of the necessary access rights.',
        'User is not logged in.',
    ];
    $msg = $exception->getMessage();
@endphp

<div class="max-w-md w-full text-center">
    <div class="text-6xl">🔒</div>
    <h1 class="mt-4 text-2xl font-bold text-gray-900">Access denied</h1>

    <p class="mt-2 text-gray-600">
        {{ in_array($msg, $generic) ? "Your account doesn't have permission to open this page." : $msg }}
    </p>
    <p class="mt-1 text-sm text-gray-500">
        If you think this is a mistake, ask an administrator to update your role or permissions.
    </p>

    <div class="mt-6 flex justify-center gap-3">
        <button onclick="history.back()"
                class="px-4 py-2 rounded-lg border border-gray-300 bg-white text-sm text-gray-700 hover:bg-gray-100">
            Go back
        </button>

        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="px-4 py-2 rounded-lg bg-gray-900 text-sm text-white hover:bg-gray-700">
                    Switch account
                </button>
            </form>
        @else
            <a href="{{ route('login') }}"
               class="px-4 py-2 rounded-lg bg-gray-900 text-sm text-white hover:bg-gray-700">Sign in</a>
        @endauth
    </div>

    @auth
        <p class="mt-6 text-xs text-gray-400">Signed in as {{ auth()->user()->email }}</p>
    @endauth
</div>
</body>
</html>