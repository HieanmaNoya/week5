<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->registerPolicies();

        // Существующие Gates
        Gate::define('is-active', function (User $user) {
            return !$user->is_blocked;
        });

        Gate::define('is-admin', function (User $user) {
            return $user->role === 'admin' && !$user->is_blocked;
        });

        Gate::define('is-reader', function (User $user) {
            return $user->role === 'reader' && !$user->is_blocked;
        });

        Gate::define('can-login', function (?User $user) {
            if (!$user) return true;
            return !$user->is_blocked;
        });

        Gate::define('has-role', function (User $user, string $role) {
            return $user->role === $role && !$user->is_blocked;
        });
    }
}
