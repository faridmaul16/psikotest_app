<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Illuminate\Database\Schema\Builder;
use Illuminate\Support\Facades\View;
use App\Models\TestSession;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Gunakan Tailwind pagination
        Paginator::useTailwind();

        // Default string length untuk SQL Server
        Builder::defaultStringLength(191);

        // Share data global ke semua view admin
        View::composer('layouts.admin', function ($view) {
            $activeSessions = TestSession::where('status', 'ongoing')
                ->orWhere(function ($q) {
                    $q->where('status', 'published')
                      ->where('start_datetime', '<=', now())
                      ->where('end_datetime', '>=', now());
                })->count();

            $view->with('globalActiveSessions', $activeSessions);
        });
    }
}
