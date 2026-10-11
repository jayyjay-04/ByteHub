<?php

use App\Http\Middleware\CheckAccountStatus;
use App\Http\Middleware\OfficerPositionMiddleware;
use App\Http\Middleware\PreventBackHistory;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

return Application::configure(
    basePath: dirname(__DIR__)
)
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withSchedule(function ($schedule) {

        $schedule
            ->command('memberships:expire')
            ->daily();

    })
    ->withMiddleware(function (Middleware $middleware) {

        $middleware->alias([

            'role' => RoleMiddleware::class,

            'officer.position' => OfficerPositionMiddleware::class,

            'account.status' => CheckAccountStatus::class,

            'prevent.back.history' => PreventBackHistory::class,

        ]);

    })
    ->withExceptions(function (Exceptions $exceptions): void {

        $exceptions->render(function (
            HttpExceptionInterface $exception,
            $request
        ) {

            if (
                in_array(
                    $exception->getStatusCode(),
                    [403, 404],
                    true
                )
            ) {

                if ($request->expectsJson()) {

                    return response()->json([
                        'message' => 'You do not have access to this feature.',
                    ], $exception->getStatusCode());

                }

                if (
                    $request
                        ->headers
                        ->has('referer')
                ) {

                    return redirect()
                        ->back()
                        ->with(
                            'error',
                            'You do not have access to this feature.'
                        );

                }

                return redirect()
                    ->route('login')
                    ->with(
                        'error',
                        'You do not have access to this feature.'
                    );

            }

            return null;

        });

    })
    ->create();
