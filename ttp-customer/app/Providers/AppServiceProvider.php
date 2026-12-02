<?php

namespace App\Providers;

use App\Models\CartModel;
use Illuminate\Support\Facades\DB;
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
        View::composer('*', function ($view) {
            $cart = CartModel::with('items.product.discount')
                ->where('session_id', session()->getId())
                ->first();

            static $waContact = null;
            static $waLoaded = false;
            if (!$waLoaded) {
                $waLoaded = true;
                try {
                    $waContact = DB::table('whatsapp_contacts')
                        ->where('is_active', 1)
                        ->first();
                } catch (\Throwable $e) {
                    $waContact = null;
                }
            }

            $activeWaNumber = $waContact->phone ?? '628126034542';
            $activeWaDisplay = $waContact->display_phone ?? '+62 812 6034 542';

            $view->with([
                'cart' => $cart,
                'activeWaNumber' => $activeWaNumber,
                'activeWaDisplay' => $activeWaDisplay,
            ]);
        });
    }
}
