<x-guest-layout>
    <div class="bg-white p-8 rounded-2xl shadow-lg">
        <h1 class="text-2xl font-bold">Welcome back</h1>
        <p class="text-sm text-gray-500 mt-1">Sign in to manage orders and deliveries.</p>

        <x-auth-session-status class="mt-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4"
              x-data="{ show: false, busy: false }" @submit="busy = true">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       autocomplete="username"
                       class="mt-1 block w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500">
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                <div class="relative mt-1">
                    <input id="password" :type="show ? 'text' : 'password'" name="password" required
                           autocomplete="current-password"
                           class="block w-full rounded-lg border-gray-300 pr-16 focus:border-indigo-500 focus:ring-indigo-500">
                    <button type="button" @click="show = !show"
                            class="absolute inset-y-0 right-0 px-4 text-sm text-gray-500 hover:text-gray-700"
                            x-text="show ? 'Hide' : 'Show'"></button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-600">
                <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600">
                Keep me signed in
            </label>

            <button :disabled="busy"
                    class="w-full rounded-lg bg-indigo-600 hover:bg-indigo-700 disabled:opacity-60
                           text-white font-medium py-2.5 transition">
                <span x-text="busy ? 'Signing in...' : 'Sign in'">Sign in</span>
            </button>
        </form>
    </div>
</x-guest-layout>