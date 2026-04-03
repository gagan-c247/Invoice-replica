<?php

use App\Http\Middleware\CheckUserActive;
use App\Http\Middleware\NoCache;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
        then: function () {
            Route::prefix('api')
                ->group(function () {
                    require base_path('routes/admin/api/auth.php');
                });
            Route::middleware('web')
                ->group(function () {
                    require base_path('routes/admin/web/auth.php');
                });
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->append(NoCache::class);
        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
            'user.active' => CheckUserActive::class,
        ]);
    })
    ->withBindings([
        Illuminate\Contracts\Console\Kernel::class => App\Console\Kernel::class,
    ])
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
