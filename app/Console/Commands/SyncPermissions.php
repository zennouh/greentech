<?php

namespace App\Console\Commands;

use App\Http\Middleware\MyAuth;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;

class SyncPermissions extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'permission:sync';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        foreach (Route::getRoutes() as $route) {

            $name = $route->getName();

            if (!$name) {
                continue;
            }

            $middlewares = $route->gatherMiddleware();

            if (!in_array(MyAuth::class, $middlewares)) {
                continue;
            }

            Permission::firstOrCreate([
                'name' => $name,
                'guard_name' => 'web',
            ]);
        }

    }
}
