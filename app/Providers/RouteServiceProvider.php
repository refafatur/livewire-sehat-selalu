<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    /**
     * The path to your application's "home" route.
     *
     * Typically, users are redirected here after authentication.
     *
     * @var string
     */
    public const HOME = '/';

    /**
     * Define your route model bindings, pattern filters, and other route configuration.
     */
    public function boot(): void
    {
        // Configure route model binding for Antrian
        Route::bind('antrian', function ($value) {
            // Try to find by nomor_antrian first, then fall back to id
            return \App\Models\Antrian::where('nomor_antrian', $value)
                ->orWhere('id', is_numeric($value) ? $value : null)
                ->firstOrFail();
        });

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        $this->routes(function () {
            Route::middleware('web')
                ->group(base_path('routes/web.php'));

            Route::group([
                'middleware' => ['api'],
                'namespace' => 'App\Http\Controllers\Api',
            ], function () {
                require base_path('routes/api.php');
            });
        });
    }
}