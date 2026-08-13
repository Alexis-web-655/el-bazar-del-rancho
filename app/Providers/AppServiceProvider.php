<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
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
        RateLimiter::for('authentication', fn (Request $request) => [
            Limit::perMinute(3)
                ->by('auth:'.strtolower((string) $request->input('email')).'|'.$request->ip())
                ->response(fn (Request $request, array $headers) => back()->withErrors(['email' => 'Demasiados intentos. Espera un minuto antes de volver a ingresar.'])->withHeaders($headers)),
        ]);

        RateLimiter::for('registration', fn (Request $request) => [
            Limit::perMinute(3)->by('registration:'.$request->ip())
                ->response(fn (Request $request, array $headers) => back()->withErrors(['email' => 'Se alcanzó el límite de registros. Espera un minuto.'])->withHeaders($headers)),
            Limit::perHour(10)->by('registration-hour:'.$request->ip())
                ->response(fn (Request $request, array $headers) => back()->withErrors(['email' => 'Se alcanzó el límite de registros por hora.'])->withHeaders($headers)),
        ]);

        RateLimiter::for('product-publication', fn (Request $request) => [
            Limit::perMinute(3)->by('products-minute:'.$request->user()->id)
                ->response(fn (Request $request, array $headers) => back()->with('error', 'Publicaste varios productos muy rápido. Espera un minuto; tus datos permanecen en el formulario.')->withHeaders($headers)),
            Limit::perHour(30)->by('products-hour:'.$request->user()->id)
                ->response(fn (Request $request, array $headers) => back()->with('error', 'Alcanzaste el límite de 30 publicaciones por hora.')->withHeaders($headers)),
        ]);

        RateLimiter::for('marketplace-write', fn (Request $request) => [
            Limit::perMinute(20)->by('write:'.($request->user()?->id ?? $request->ip())),
        ]);

        RateLimiter::for('checkout', fn (Request $request) => [
            Limit::perMinute(3)->by('checkout:'.$request->user()->id)
                ->response(fn (Request $request, array $headers) => back()->with('error', 'Se detectaron varios intentos de compra. Espera un minuto.')->withHeaders($headers)),
            Limit::perHour(15)->by('checkout-hour:'.$request->user()->id)
                ->response(fn (Request $request, array $headers) => back()->with('error', 'Alcanzaste el límite temporal de pedidos.')->withHeaders($headers)),
        ]);
    }
}
