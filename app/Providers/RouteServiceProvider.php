<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;

class RouteServiceProvider extends ServiceProvider{
    /**
     * Caminho padrão após login/autenticação.
     */
    public const HOME = '/home';

    /**
     * Bootstrap any application services.
     */
    public function boot(): void{
        $this->configureRateLimiting();

        $this->mapWebRoutes();
    }

    /**
     * Organiza o carregamento das rotas do sistema.
     */
    protected function mapWebRoutes(): void{
        Route::middleware('web')->group(function () {
            // Principal
            require base_path('routes/admin/app.php');
            require base_path('routes/admin/indexRoutes.php');
        });
    }

    /**
     * Define limites de requisições (rate limiting) para rotas API.
     */
    protected function configureRateLimiting(): void{
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
