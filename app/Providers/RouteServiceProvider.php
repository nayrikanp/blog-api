<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public const HOME = '/';

    public function boot(): void
    {
        $this->configureRateLimiting();
        
        $this->routes(function () {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
                
            // بارگذاری routes ماژول‌ها
            $this->loadModuleRoutes();
        });
    }
    
    protected function loadModuleRoutes()
    {
        // بارگذاری routes ماژول‌های API
        $apiModules = ['Category', 'Post', 'Comment', 'Tag'];
        
        foreach ($apiModules as $module) {
            $apiRoutePath = base_path("Modules/{$module}/Routes/api.php");
            
            if (file_exists($apiRoutePath)) {
                Route::middleware('api')
                    ->prefix('api')
                    ->namespace("Modules\\{$module}\\Http\\Controllers")
                    ->group($apiRoutePath);
            }
        }
        
        // بارگذاری routes ماژول‌های Web (اگر needed)
        $webModules = ['Category', 'Post', 'Comment', 'Tag'];
        
        foreach ($webModules as $module) {
            $webRoutePath = base_path("Modules/{$module}/Routes/web.php");
            
            if (file_exists($webRoutePath)) {
                Route::middleware('web')
                    ->namespace("Modules\\{$module}\\Http\\Controllers")
                    ->group($webRoutePath);
            }
        }
    }

    protected function configureRateLimiting()
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}