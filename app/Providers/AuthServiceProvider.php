<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [];

    public function boot(): void
    {
        // HR Admin gate
        Gate::define('access-admin', function ($user) {
            return $user->isAdmin();
        });

        // Super admin gate
        Gate::define('super-admin', function ($user) {
            return $user->isSuperAdmin();
        });

        // Manage questions
        Gate::define('manage-questions', function ($user) {
            return in_array($user->role, ['super_admin', 'hr_admin', 'hr_staff']);
        });

        // Review results
        Gate::define('review-results', function ($user) {
            return in_array($user->role, ['super_admin', 'hr_admin']);
        });
    }
}
