<?php

namespace App\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Spatie\Permission\Models\Permission;

class PermissionServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
            //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
         $routes = Route::getRoutes();

        foreach ($routes as $route) {
            $name = $route->getName();

            if (!$name) {
                continue;
            }

            Permission::firstOrCreate(
                ['name' => $name, 'guard_name' => 'web']
            );
        }
    }
}
