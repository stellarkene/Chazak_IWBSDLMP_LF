<?php

namespace App\Providers;

use App\Support\Audit;
use Illuminate\Auth\Events\{Failed, Login, Logout};
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;


class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        

        // Super admin passes every permission check (Part 8). Harmless until that role exists.
        Gate::before(fn ($user, $ability) => $user->hasRole('super-admin') ? true : null);

        // Audit trail
        Event::listen(Login::class, fn (Login $e) =>
            Audit::log('login', $e->user, description: 'Signed in', by: $e->user));

        Event::listen(Logout::class, fn (Logout $e) => $e->user
            ? Audit::log('logout', $e->user, description: 'Signed out', by: $e->user)
            : null);

        Event::listen(Failed::class, fn (Failed $e) =>
            Audit::log('login_failed', $e->user, description: 'Failed sign-in for ' . ($e->credentials['email'] ?? 'unknown email')));
    }
}