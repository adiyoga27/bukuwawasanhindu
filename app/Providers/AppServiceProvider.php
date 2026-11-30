<?php

namespace App\Providers;

use App\Support\DigitalCart;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Carbon\Carbon::setLocale('id');

        // Data header: pembeli yang login & jumlah isi keranjang buku digital
        View::composer(['layouts.guest', 'layouts.account', 'contents.guest.*', 'contents.account.*', 'partials.site-header'], function ($view) {
            $view->with('currentCustomer', Auth::guard('customer')->user())
                ->with('digitalCartCount', DigitalCart::count());
        });

        // Nomor WhatsApp toko untuk tombol "Bantuan" di panel pembeli
        View::composer(['layouts.account', 'contents.account.*'], function ($view) {
            static $wa = null;
            if ($wa === null) {
                $wa = preg_replace('/\D/', '', (string) \App\Models\Website::first()?->phone);
                if (str_starts_with($wa, '0')) {
                    $wa = '62' . substr($wa, 1);
                }
            }
            $view->with('shopWa', $wa);
        });

        // Badge jumlah pesanan digital yang perlu diverifikasi di sidebar admin
        View::composer('layouts.admin', function ($view) {
            try {
                $view->with('pendingDigitalOrders', \App\Models\DigitalOrder::where('status', \App\Models\DigitalOrder::WAITING)->count());
            } catch (\Throwable $e) {
                $view->with('pendingDigitalOrders', 0);
            }
        });
    }
}
