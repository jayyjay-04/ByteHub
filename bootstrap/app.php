<?php

use App\Http\Middleware\CheckAccountStatus;
use App\Http\Middleware\OfficerPositionMiddleware;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withSchedule(function ($schedule) {

        $schedule->command('memberships:expire')->daily();

    })
    ->withMiddleware(function (Middleware $middleware) {

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'officer.position' => OfficerPositionMiddleware::class,
            'account.status' => CheckAccountStatus::class,
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {

        //

    })
    ->create();
