<?php

namespace App\Providers;

use App\Models\Order;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        View::composer('partials.sidebar', function ($view) {
            try {
                $pendingOrdersCount = Order::where('status', 'Pending')->count();
            } catch (\Throwable $e) {
                $pendingOrdersCount = 0;
            }

            $view->with('pendingOrdersCount', $pendingOrdersCount);
        });
    }
}
