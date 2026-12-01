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
<body class="font-sans antialiased text-gray-900">
    <div class="min-h-screen grid lg:grid-cols-2">

        {{-- Brand panel --}}
        <div class="hidden lg:flex flex-col justify-between p-12 text-white
                    bg-gradient-to-br from-indigo-600 to-indigo-900">
            <div class="flex items-center gap-2 text-xl font-bold">
                <span>📍</span> {{ config('app.name') }}
            </div>

            <div>
                <h2 class="text-4xl font-bold leading-tight">Every parcel,<br>tracked to the door.</h2>
                <ul class="mt-6 space-y-2 text-indigo-100">
                    <li>📦 Create orders with a scannable QR</li>
                    <li>🚚 Riders confirm deliveries on their phone</li>
                    <li>✍️ Signatures sent straight to the manager</li>
                </ul>
            </div>

            <p class="text-sm text-indigo-200">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
        </div>

        {{-- Form panel --}}
        <div class="flex items-center justify-center p-6 bg-gray-50">
            <div class="w-full max-w-md">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>
</html>