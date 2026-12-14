<?php

namespace App\Providers;

use App\View\Composers\ActiveOrdersComposer;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        View::composer(['components.ui.bottom-nav', 'components.order.status-bar'], ActiveOrdersComposer::class);
        View::composer('layouts.staff', fn ($view) => $view->with('staffUmkm', auth()->user()?->umkm));

        RateLimiter::for('order-store', fn (Request $request) => Limit::perMinute(10)
            ->by($request->ip())
            ->response(fn (Request $request, array $headers) => back()->withInput()->withErrors([
                'items' => "Terlalu banyak pesanan. Coba lagi dalam {$headers['Retry-After']} detik.",
            ])));

        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(5)
            ->by($request->ip())
            ->response(fn (Request $request, array $headers) => back()->withInput($request->only('email'))->withErrors([
                'email' => __('auth.throttle', ['seconds' => $headers['Retry-After']]),
            ])));
    }
}
